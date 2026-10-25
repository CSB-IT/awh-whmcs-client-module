<?php

// Version: 20260828

if (!defined("WHMCS"))
		die("This file cannot be accessed directly");

use WHMCS\Domain\Registrar\Domain;
use WHMCS\Domain\TopLevel\ImportItem;
use WHMCS\Results\ResultsList;
use WHMCS\Carbon;

require_once __DIR__ . '/lib/ApiClient.php';
require_once __DIR__ . '/lib/HuregStatusCache.php';
use WHMCS\Module\Registrar\Awh\ApiClient;
use WHMCS\Module\Registrar\Awh\HuregStatusCache;

/**
 * Check if a TLD is a Hungarian (.hu) domain variant.
 */
function awh_isHuTld(string $tld): bool {
    static $huTlds = [
        'hu',
        '2000.hu', 'agrar.hu', 'bolt.hu', 'casino.hu', 'city.hu',
        'co.hu', 'edu.hu', 'erotica.hu', 'erotika.hu', 'film.hu',
        'forum.hu', 'games.hu', 'gov.hu', 'hotel.hu', 'info.hu',
        'ingatlan.hu', 'jogasz.hu', 'konyvelo.hu', 'lakas.hu',
        'media.hu', 'news.hu', 'org.hu', 'priv.hu', 'reklam.hu',
        'shop.hu', 'sport.hu', 'suli.hu', 'tm.hu', 'tozsde.hu',
        'utazas.hu', 'video.hu',
    ];
    return in_array($tld, $huTlds, true);
}

/**
 * Build the full domain name from WHMCS params.
 * Uses 'original' key when available (preserves unmodified SLD).
 */
function awh_getDomainName(array $params): string {
    $sld = $params['original']['sld'] ?? $params['sld'];
    return $sld . '.' . $params['tld'];
}

/**
 * Translate a module string into the client's language.
 * Registrar functions also run from the admin area and from cron, where the
 * active language is not the client's, so Lang::trans() can't be used for
 * text that is sent to the client.
 */
function awh_clientLang(array $params, string $key, array $replace = []): string {
	static $strings = [];

	$language = strtolower($params['language'] ?? '');
	if ( !preg_match('/^[a-z0-9_-]+$/', $language) ) {
		$language = strtolower((string) \WHMCS\Config\Setting::getValue('Language'));
	}
	if ( !preg_match('/^[a-z0-9_-]+$/', $language) ) {
		$language = 'english';
	}

	if ( !isset($strings[$language]) ) {
		$_LANG = [];
		$langFiles = [
			__DIR__ . '/lang/english.inc.php',
			__DIR__ . '/lang/' . $language . '.inc.php',
			ROOTDIR . '/lang/overrides/' . $language . '.php',
		];
		foreach ($langFiles as $langFile) {
			if ( file_exists($langFile) ) {
				include $langFile;
			}
		}
		$strings[$language] = $_LANG;
	}

	return strtr($strings[$language][$key] ?? $key, $replace);
}

function awh_getConfigArray() {
	$configarray = array(
        'FriendlyName' => [
            'Type' => 'System',
            'Value' => 'aWh Registrar Module for WHMCS',
        ],
		'Description' => [
			'Type' => 'System',
			'Value' => 'aWh Domain client module',
		],
        'ApiToken' => [
            'FriendlyName' => 'API Token',
            'Type' => 'password',
            'Size' => '60',
            'Description' => 'Bearer token for the AWH REST API',
        ],
        'contractPath' => [
            'FriendlyName' => 'Folder for generated .hu contracts',
            'Type' => 'text',
            'Size' => '100',
        ],
        'contractDeptId' => [
            'FriendlyName' => 'Support department ID for .hu contracts',
            'Type' => 'text',
            'Size' => '10',
            'Default' => '1',
            'Description' => 'The ticket carrying the contract is opened in this department',
        ],
        'contractEmailTemplate' => [
            'FriendlyName' => 'Email template for .hu contracts',
            'Type' => 'text',
            'Size' => '60',
            'Default' => '.hu doksi',
            'Description' => 'Name of the Domain email template sent with the contract ticket',
        ],
        'huStatusCacheMinutes' => [
            'FriendlyName' => 'Cache lifetime of the .hu status (minutes)',
            'Type' => 'text',
            'Size' => '10',
            'Default' => '480',
            'Description' => 'How long the client area reuses the .hu registry status of a domain, 0 turns the cache off',
        ],
        'TestMode' => [
            'FriendlyName' => 'Test Mode',
            'Type' => 'yesno',
            'Description' => 'Tick to enable',
        ],
	);
	return $configarray;
}

function awh_ClientAreaCustomButtonArray($params) {

    $menu = [];

	if ( awh_isHuTld($params['tld']) ) {
		$menu[App::get_lang("domaingeteppcode")] = 'epp';
    	$menu[Lang::trans('awh_registry_notification')] = 'notifications';
	}

    return $menu;

}

function awh_AdminCustomButtonArray($params) {

	$buttons = [];

	if ( !isset($params['tld']) || awh_isHuTld($params['tld']) ) {
		$buttons['Regenerate .hu contract'] = 'regeneratecontract';
	}

	return $buttons;

}

/**
 * Admin button: generate the .hu contract again and send it to the client.
 */
function awh_regeneratecontract($params) {
	if ( !awh_isHuTld($params['tld']) ) {
		return ['error' => 'Contracts exist only for .hu domains'];
	}
	if ( empty($params['additionalfields']['owernerType']) ) {
		return ['error' => 'The legal type of the registrant is not set in the additional domain fields'];
	}

	try {
		if ( !awh_huregcontract($params) ) {
			return ['error' => 'Failed to generate domain contract, see the activity log'];
		}

		return ['message' => 'The contract was regenerated and sent to the client in a new support ticket'];
	} catch (\Throwable $e) {
		logModuleCall('awh', 'regeneratecontract', [], $e->getMessage(), null, []);
		return ['error' => 'Failed to generate domain contract: ' . $e->getMessage()];
	}
}

/**
 * Read a .hu registry flag from a hureg API result.
 * The API returns flags either as booleans or as 'true' / 'false' strings.
 *
 * @return bool|null null when the result has none of the given keys
 */
function awh_huFlag(array $result, array $keys): ?bool {
	$found = false;
	foreach ($keys as $key) {
		if ( array_key_exists($key, $result) ) {
			$found = true;
			if ( filter_var($result[$key], FILTER_VALIDATE_BOOLEAN) ) {
				return true;
			}
		}
	}
	return $found ? false : null;
}

/**
 * Render the .hu registry flags as labels for the admin domain page.
 */
function awh_huStatusHtml(array $result): string {
	$flags = [
		'Incomplete' => ['getDomainExtIsRequestedIncomplete', 'getDomainExtIsPendingTransferIncomplete'],
		'Deprecated (document-based)' => ['getDomainExtIsDeprecated'],
		'Transfer locked' => ['getDomainExtIsTransferLocked'],
		'Registry locked' => ['getDomainExtIsRegistryLocked'],
	];

	$active = [];
	$unknown = [];
	foreach ($flags as $label => $keys) {
		$value = awh_huFlag($result, $keys);
		if ( $value === true ) {
			$active[] = '<span class="label label-warning">' . $label . '</span>';
		} elseif ( $value === null ) {
			$unknown[] = $label;
		}
	}

	$html = implode(' ', $active);
	if ( !$active && count($unknown) < count($flags) ) {
		$html = '<span class="label label-success">No flags set</span>';
	}
	if ( $unknown ) {
		$html .= ' <span class="text-muted">Not reported by the API: ' . implode(', ', $unknown) . '</span>';
	}

	return trim($html);
}

function awh_AdminDomainsTabFields($params) {
	if ( !awh_isHuTld($params['tld']) ) {
		return [];
	}

	// WHMCS calls this function with the domain data only (domainid, sld,
	// tld, ...), without the module settings the other functions get
	if ( !isset($params['ApiToken']) ) {
		$registrar = new \WHMCS\Module\Registrar;
		$registrar->load('awh');
		$params += $registrar->getSettings();
	}

	$domain = awh_getDomainName($params);
	$fields = [];

	try {
		// Always live for admins; this also refreshes the cached copy
		$result = HuregStatusCache::refresh(ApiClient::fromParams($params), $domain, HuregStatusCache::ttlFromSettings($params));

		$fields['.hu registry status'] = awh_huStatusHtml($result);
		$fields['.hu EPP code status'] = htmlspecialchars($result['getDomainAuthInfoStatus'] ?? '') ?: 'No EPP code requested';
	} catch (\Throwable $e) {
		$fields['.hu registry status'] = 'Could not be retrieved: ' . htmlspecialchars($e->getMessage());
	}

	$contractFile = rtrim($params['contractPath'] ?? '', '/') . '/' . $domain . '.pdf';
	$fields['.hu contract'] = file_exists($contractFile)
		? 'Generated on ' . date('Y-m-d H:i', filemtime($contractFile))
		: 'Not generated';

	return $fields;
}

function awh_SaveNameservers($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$nsData = ['ns1' => $params['ns1'], 'ns2' => $params['ns2']];
		if ($params['ns3']) {
			$nsData['ns3'] = $params['ns3'];
		}
		if ($params['ns4']) {
			$nsData['ns4'] = $params['ns4'];
		}
		if ($params['ns5']) {
			$nsData['ns5'] = $params['ns5'];
		}

		$api->put('/domains/' . $domain . '/nameservers', $nsData);

		return [];
	} catch (\Throwable $e) {
		logModuleCall('awh', 'SaveNameservers', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_GetNameservers($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->get('/domains/' . $domain . '/nameservers');

		return [
			'ns1' => $result['ns1'] ?? '',
			'ns2' => $result['ns2'] ?? '',
			'ns3' => $result['ns3'] ?? '',
			'ns4' => $result['ns4'] ?? '',
			'ns5' => $result['ns5'] ?? '',
		];
	} catch (\Throwable $e) {
		logModuleCall('awh', 'GetNameservers', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_RegisterDomain($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	if ( awh_isHuTld($params['tld']) ) {

		if ( $params['additionalfields']['owernerType'] === "Individual" ) {

			if ( empty($params['additionalfields']['idNumber']) ) {
				return array( "error" => "Missing ID number" );
			}

		} elseif ( $params['additionalfields']['owernerType'] === "Sole Trader" || $params['additionalfields']['owernerType'] === "Company" ) {

			if ( empty($params["companyname"]) ) {
				return array( "error" => "Missing company name" );
			} elseif ( empty($params['additionalfields']['VATNumber']) ) {
				return array( "error" => "Missing VAT number" );
			}
		}

	}

	try {
		// Check if contact already exists
		$contactData = $api->get('/contacts', ['email' => $params['email']]);

		$contactFields = [
			'firstname' => $params['firstname'],
			'lastname' => $params['lastname'],
			'email' => $params['email'],
			'address1' => $params['address1'],
			'address2' => $params['address2'],
			'city' => $params['city'],
			'state' => $params['state'],
			'postcode' => $params['postcode'],
			'country' => $params['country'],
			'companyname' => $params['companyname'],
		];

		// WHMCS stores phone numbers in international format (+36.301234567)
		$contactFields['phonenumber'] = preg_replace('/(?!^\+)[^0-9]/', '', $params['phonenumberformatted'] ?? $params['phonenumber']);

		if ($contactData['totalresults'] == 1) {
			$existingId = $contactData['contacts']['contact'][0]['id'];
			$contactResult = $api->patch('/contacts/' . $existingId, $contactFields);
			$ownerID = $contactResult['contactid'];
		} else {
			$contactResult = $api->post('/contacts', $contactFields);
			$ownerID = $contactResult['contactid'];
		}

		// Place the order
		$orderBody = [
			'domain' => [$domain],
			'domaintype' => ['register'],
			'regperiod' => [$params['regperiod']],
			'domainfields' => [base64_encode(serialize($params['additionalfields']))],
			'nameserver1' => $params['ns1'],
			'nameserver2' => $params['ns2'],
			'contactid' => $ownerID,
		];
		if ($params['ns3']) {
			$orderBody['nameserver3'] = $params['ns3'];
		}
		if ($params['ns4']) {
			$orderBody['nameserver4'] = $params['ns4'];
		}

		$api->post('/orders', $orderBody);

		return [
			'success' => true,
			'pending' => true,
		];
	} catch (\Throwable $e) {
		logModuleCall('awh', 'RegisterDomain', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_TransferDomain($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	if ( awh_isHuTld($params['tld']) ) {

		if ( $params['additionalfields']['owernerType'] === "Individual" ) {

			if ( empty($params['additionalfields']['idNumber']) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => awh_clientLang($params, 'awh_transfer_missing_idnumber')));
				return array( "error" => "Missing ID number" );
			}

		} elseif ( $params['additionalfields']['owernerType'] === "Sole Trader" || $params['additionalfields']['owernerType'] === "Company" ) {

			if ( empty($params["companyname"]) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => awh_clientLang($params, 'awh_transfer_missing_company')));
				return array( "error" => "Missing company name" );
			} elseif ( empty($params['additionalfields']['VATNumber']) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => awh_clientLang($params, 'awh_transfer_missing_vat')));
				return array( "error" => "Missing VAT number" );
			}
		}

		try {
			$result = $api->get('/domains/' . $domain . '/hureg/check');

			$domain_deprecated = $result['getDomainExtIsDeprecated'];
			$domain_transferlock = $result['getDomainExtIsTransferLocked'];
			$domain_registrylock = $result['getDomainExtIsRegistryLocked'];

			if ( $domain_deprecated ) {
				$contractDir = rtrim($params['contractPath'], '/');
				if ( !file_exists($contractDir . '/' . $domain . '.pdf')  ) {
					if (!awh_huregcontract($params)) {
						return ['error' => 'Failed to generate domain contract'];
					}
				}
			} elseif ( $domain_transferlock ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => awh_clientLang($params, 'awh_transfer_locked')));
				return array( "error" => "Transfer locked domain (T1)" );
			} elseif ( $domain_registrylock ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => awh_clientLang($params, 'awh_transfer_locked')));
				return array( "error" => "Registry locked domain (T3)" );
			} elseif ( !$domain_deprecated && empty($params['eppcode']) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => awh_clientLang($params, 'awh_transfer_missing_epp')));
				return array( "error" => "Missing EPP code (T2)" );
			}
		} catch (\Throwable $e) {
			logModuleCall('awh', 'TransferDomain', [], $e->getMessage(), null, []);
			return ['error' => 'An error occurred. Please try again or contact support.'];
		}

	}

	try {
		// Check if contact already exists
		$contactData = $api->get('/contacts', ['email' => $params['email']]);

		$contactFields = [
			'firstname' => $params['firstname'],
			'lastname' => $params['lastname'],
			'email' => $params['email'],
			'address1' => $params['address1'],
			'address2' => $params['address2'],
			'city' => $params['city'],
			'state' => $params['state'],
			'postcode' => $params['postcode'],
			'country' => $params['country'],
			'companyname' => $params['companyname'],
		];

		// WHMCS stores phone numbers in international format (+36.301234567)
		$contactFields['phonenumber'] = preg_replace('/(?!^\+)[^0-9]/', '', $params['phonenumberformatted'] ?? $params['phonenumber']);

		if ($contactData['totalresults'] == 1) {
			$existingId = $contactData['contacts']['contact'][0]['id'];
			$contactResult = $api->patch('/contacts/' . $existingId, $contactFields);
			$ownerID = $contactResult['contactid'];
		} else {
			$contactResult = $api->post('/contacts', $contactFields);
			$ownerID = $contactResult['contactid'];
		}

		// Place the order
		$orderBody = [
			'domain' => [$domain],
			'domaintype' => ['transfer'],
			'regperiod' => [$params['regperiod']],
			'eppcode' => [$params['transfersecret']],
			'domainfields' => [base64_encode(serialize($params['additionalfields']))],
			'nameserver1' => $params['ns1'],
			'nameserver2' => $params['ns2'],
			'contactid' => $ownerID,
		];
		if ($params['ns3']) {
			$orderBody['nameserver3'] = $params['ns3'];
		}
		if ($params['ns4']) {
			$orderBody['nameserver4'] = $params['ns4'];
		}

		$api->post('/orders', $orderBody);

		return [
			'success' => true,
		];
	} catch (\Throwable $e) {
		logModuleCall('awh', 'TransferDomain', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_TransferSync($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->get('/domains', ['domain' => $domain]);

		if (!empty($result['domains'][0]['status'])
			&& $result['domains'][0]['status'] === 'Active'
			&& !empty($result['domains'][0]['expirydate'])
			&& $result['domains'][0]['expirydate'] !== '0000-00-00'
		) {
			return [
				'completed' => true,
				'expirydate' => $result['domains'][0]['expirydate'],
			];
		}

		return [];
	} catch (\Throwable $e) {
		logModuleCall('awh', 'TransferSync', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_Sync($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->get('/domains', ['domain' => $domain]);

		if ( $result['domains'][0]['expirydate'] && $result['domains'][0]['expirydate'] !== '0000-00-00') {
			$returndata = array();

			switch ($result['domains'][0]['status']) {
				case 'Transferred Away':
					$returndata['transferredAway'] = true;
					break;
				case 'Cancelled':
					$returndata['cancelled'] = true;
					break;
				case 'Expired':
				case 'Redemption':
				case 'Grace':
					$returndata['expired'] = true;
					break;
				case 'Active':
					$returndata['active'] = true;
					$returndata['expirydate'] = $result['domains'][0]['expirydate'];
					break;
			}

			return $returndata;
		}

		return array( "error" => "No expiry date returned" );
	} catch (\Throwable $e) {
		logModuleCall('awh', 'Sync', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_RenewDomain($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$api->post('/orders', [
			'domainrenewals' => [$domain => $params['regperiod']],
		]);

		return [];
	} catch (\Throwable $e) {
		logModuleCall('awh', 'RenewDomain', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_GetContactDetails($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->get('/domains/' . $domain . '/whois');

		$contacts = [];
		foreach ( $result as $contactType => $contactData ) {
			$contacts[$contactType] = array();
			foreach ( $contactData as $type => $value ) {
				$contacts[$contactType][str_replace("_", " ", $type)] = $value;
			}
		}

		return $contacts;
	} catch (\Throwable $e) {
		logModuleCall('awh', 'GetContactDetails', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_SaveContactDetails($params) {
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		// With the encoding declared, asXML() keeps accented letters as UTF-8
		// instead of writing them as character references
		$xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><contactdetails/>');

		foreach ($params['original']['contactdetails'] as $contactType => $details) {
			$contact = $xml->addChild(str_replace(" ", "_", $contactType));
			foreach ($details as $key => $value) {
				$contact->addChild(str_replace(" ", "_", $key), htmlspecialchars($value, ENT_XML1, 'UTF-8'));
			}
		}

		$base64xml = base64_encode($xml->asXML());
		$api->put('/domains/' . $domain . '/whois', ['contacts_xml' => $base64xml]);
		HuregStatusCache::forget($domain);

		return [];
	} catch (\Throwable $e) {
		logModuleCall('awh', 'SaveContactDetails', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_huregcontract($params): bool {

	global $whmcs;
	global $_LANG;

	$langfilepath = ROOTDIR . "/lang/" . $params['language'] . ".php";
	$langfileoverridespath = ROOTDIR . "/lang/overrides/" . $params['language'] . ".php";
	if (file_exists($langfilepath)) {
		$_LANG = array();
		include $langfilepath;
		if (file_exists($langfileoverridespath)) {
			include $langfileoverridespath;
		}
	}

	$domainname = awh_getDomainName($params);

	$owner = [];
	$isIndividual = false;

	if ( $params['additionalfields']['owernerType'] === "Individual" ) {
		$isIndividual = true;
		$owner['name'] = $params["original"]["lastname"] . ' ' . $params["original"]["firstname"];
		$owner['idnumber'] = $params['additionalfields']['idNumber'];
	} elseif ( $params['additionalfields']['owernerType'] === "Company" ) {
		$owner['name'] = $params["companyname"];
		$owner['idnumber'] = $params['additionalfields']['VATNumber'];
	} elseif ( $params['additionalfields']['owernerType'] === "Sole Trader" ) {
		$isIndividual = true;
		$owner['name'] = $params["companyname"];
		$owner['idnumber'] = $params['additionalfields']['VATNumber'];
	}

	$owner['address'] = $params["country"] . ' ' . $params["postcode"] . ' ' . $params["original"]["city"] . ', ' . $params["original"]["address1"] . ' ' . $params["original"]["address2"];
	$owner['phone'] = $params["phonenumberformatted"];
	$owner['email'] = $params["email"];
	$owner['city'] = $params["original"]["city"];

	// Build HTML contract from template
	include __DIR__ . "/huregcontract.tpl";

	// Generate PDF using TCPDF (bundled with WHMCS)
	$pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8');
	$pdf->SetCreator('AWH Registrar Module');
	$pdf->SetTitle($domainname . ' - ' . $whmcs->get_lang('awh_contract'));
	$pdf->SetMargins(14, 10, 14);
	$pdf->SetAutoPageBreak(true, 10);
	$pdf->SetFont('dejavusans', '', 10);
	$pdf->setPrintHeader(false);
	$pdf->setPrintFooter(false);
	$pdf->AddPage();
	$pdf->writeHTML($contract, true, false, true, false, '');
	$content = $pdf->Output('', 'S');

	if (empty($content)) {
		logActivity('awh_huregcontract: PDF generation failed for ' . $domainname);
		return false;
	}

	// Save PDF to disk
	$contractDir = rtrim($params['contractPath'], '/');
	$savePath = $contractDir . '/' . $domainname . '.pdf';
	if (!file_put_contents($savePath, $content)) {
		logActivity('awh_huregcontract: Failed to save PDF to ' . $savePath);
		return false;
	}

	// Open support ticket with contract PDF attached
	$ticketresults = localAPI('OpenTicket', [
		'deptid' => trim($params['contractDeptId'] ?? '') ?: '1',
		'admin' => '1',
		'subject' => awh_clientLang($params, 'awh_contract_ticket_subject', [':domain' => $domainname]),
		'message' => awh_clientLang($params, 'awh_contract_ticket_message', [
			':firstname' => $params['firstname'],
			':lastname' => $params['lastname'],
		]),
		'clientid' => $params['userid'],
		'domainid' => $params['domainid'],
		'priority' => 'Medium',
		'markdown' => true,
		'attachments' => base64_encode(json_encode([['name' => $domainname . '.pdf', 'data' => base64_encode($content)]])),
	]);

	if (($ticketresults['result'] ?? '') !== 'success') {
		logActivity('awh_huregcontract: Failed to open ticket for ' . $domainname . ': ' . ($ticketresults['message'] ?? 'unknown error'));
		return false;
	}

	// Mark ticket as Answered
	localAPI('UpdateTicket', [
		'ticketid' => $ticketresults['id'],
		'status' => 'Answered',
	]);

	// Send notification email with ticket reference
	localAPI('SendEmail', [
		'id' => $params['domainid'],
		'messagename' => trim($params['contractEmailTemplate'] ?? '') ?: '.hu doksi',
		'customtype' => 'domain',
		'customvars' => base64_encode(serialize([
			'ticket_tid' => $ticketresults['tid'],
			'ticket_c' => $ticketresults['c'],
		])),
	]);

	return true;
}

function awh_GetTldPricing(array $params) {
	$api = ApiClient::fromParams($params);

	try {
		$apiresults = $api->get('/tlds');

		$results = new ResultsList;

		foreach ($apiresults['pricing'] as $key => $extension) {

			if ( $key !== "hu" ) {
				$item = (new ImportItem)
					->setExtension($key)
					->setMinYears('1')
					->setMaxYears(count($extension['register']))
					->setRegisterPrice(number_format($extension['register']['1'], 0, '', ''))
					->setRenewPrice(number_format($extension['renew']['1'], 0, '', ''))
					->setTransferPrice(number_format($extension['transfer']['1'], 0, '', ''))
					->setRedemptionFeeDays($extension['redemption_period_days'])
					->setCurrency($apiresults['currency']['code']);

				$results[] = $item;
			}
		}

		return $results;
	} catch (\Throwable $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_GetEPPCode($params){
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->post('/domains/' . $domain . '/epp');

		if ( ($result['eppcode'] ?? '') === '' ) {
			return ['success' => 'success'];
		} else {
			return ['eppcode' => $result['eppcode']];
		}
	} catch (\Throwable $e) {
		logModuleCall('awh', 'GetEPPCode', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_GetDomainInformation(array $params) {
	$domainname = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->get('/domains/' . $domainname . '/info');

		return (new Domain)
			->setDomain($domainname)
			->setNameservers($result['Nameservers'])
			->setExpiryDate(Carbon::createFromFormat('Y-m-d', $result['ExpiryDate']))
			->setRegistrantEmailAddress($result['RegistrantEmailAddress'])
			->setIsIrtpEnabled(true)
			->setIrtpTransferLock($result['IrtpTransferLock'])
			->setDomainContactChangePending($result['DomainContactChangePending'])
			->setIrtpVerificationTriggerFields(
				[
					'Registrant' => [
						'Name',
						'Company Name',
						'Email Address',
						'Identifier'
					],
				]
			);
	} catch (\Throwable $e) {
		logModuleCall('awh', 'GetDomainInformation', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_notifications($params) {

	checkContactPermission("managedomains");

	$domainname = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	$moduleUrl = 'clientarea.php?action=domaindetails&id=' . $params['domainid'] . '&modop=custom&a=notifications' . generate_token('link');

	try {
		$result = $api->get('/domains/' . $domainname . '/hureg/notifications');

		$templateVars = $result;
		$templateVars['domainId'] = $params['domainid'];
		$templateVars['success'] = !empty($_REQUEST['success']);

		return array(
			'templatefile' => 'notifications',
			'breadcrumb' => array(
				$moduleUrl => Lang::trans('awh_registry_notification'),
			),
			'requirelogin' => true,
			'vars' => $templateVars
		);
	} catch (\Throwable $e) {
		logModuleCall('awh', 'notifications', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

function awh_epp($params) {

	checkContactPermission("managedomains");

	$domainname = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	$moduleUrl = 'clientarea.php?action=domaindetails&id=' . $params['domainid'] . '&modop=custom&a=epp' . generate_token('link');

	try {
		// The EPP code status must be live; this also refreshes the cached copy
		$result = HuregStatusCache::refresh($api, $domainname, HuregStatusCache::ttlFromSettings($params));

		$templateVars = [
			'cancel_success' => !empty($_REQUEST['cancel_success']),
		];

		if ( $result['getDomainExtIsDeprecated'] === 'true') {
			$templateVars["error"] = Lang::trans('awh_epp_document');
		} else if ( $result['getDomainAuthInfoStatus'] ) {

			$templateVars['status'] = $result['getDomainAuthInfoStatus'];

			switch ($templateVars['status']) {
				case 'ACTIVE':
					$templateVars["eppcode"] = Lang::trans('awh_epp_sent');
					break;
				case 'DRAFT':
					$templateVars["eppcode"] = 'SENT_TO_REGISTRANT';
					break;
				default:
					break;
			}
		}

		switch (filter_input(INPUT_POST, 'task')) {
			case 'getcode':

				$domains = new \WHMCS\Domains;
				$domainData = $domains->getDomainsDatabyID($params['domainid']);

				$templateVars["domainid"] = $domainData["id"];
				$templateVars["domain"] = $domainData["domain"];
				$success = $domains->moduleCall("GetEPPCode");
				HuregStatusCache::forget($domainname);
				if (!$success) {
					$templateVars["error"] = $domains->getLastError();
				} else {
					$templateVars["eppcode"] = htmlspecialchars($domains->getModuleReturn("eppcode"));
				}

				App::fqRedirect($moduleUrl);

				break;
			case 'cancel':

				$api->post('/domains/' . $domainname . '/hureg/cancel-epp');
				HuregStatusCache::forget($domainname);

				App::fqRedirect($moduleUrl . "&cancel_success=1");
				break;
		}

		return array(
			'templatefile' => 'epp',
			'breadcrumb' => array(
				$moduleUrl => App::get_lang("domaingeteppcode"),
			),
			'requirelogin' => true,
			'vars' => $templateVars
		);
	} catch (\Throwable $e) {
		logModuleCall('awh', 'epp', [], $e->getMessage(), null, []);
		return ['error' => 'An error occurred. Please try again or contact support.'];
	}
}

?>
