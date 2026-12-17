<?php

// Version: 20261109

if (!defined("WHMCS"))
		die("This file cannot be accessed directly");

use WHMCS\Domain\Registrar\Domain;
use WHMCS\Domain\TopLevel\ImportItem;
use WHMCS\Results\ResultsList;
use WHMCS\Carbon;
use WHMCS\Database\Capsule;

require_once __DIR__ . '/lib/ApiClient.php';
require_once __DIR__ . '/lib/HuregStatusCache.php';
require_once __DIR__ . '/lib/HuDomain.php';
use WHMCS\Module\Registrar\Awh\ApiClient;
use WHMCS\Module\Registrar\Awh\HuDomain;
use WHMCS\Module\Registrar\Awh\HuregStatusCache;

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
            'Description' => 'Absolute path, writable by the web server and outside the public web root: the contracts hold the registrants\' ID numbers',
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
        'conditionalEmailTemplate' => [
            'FriendlyName' => 'Email template for conditionally registered .hu domains',
            'Type' => 'text',
            'Size' => '60',
            'Default' => 'HUREG - Feltételesen bejegyzett állapot',
            'Description' => 'Name of the Domain email template sent when a .hu registration turns Active; not sent if no such template exists',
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

	if ( HuDomain::isTld($params['tld']) ) {
		$menu[App::get_lang("domaingeteppcode")] = 'epp';
    	$menu[Lang::trans('awh_registry_notification')] = 'notifications';
	}

    return $menu;

}

function awh_AdminCustomButtonArray($params) {

	$buttons = [];

	if ( !isset($params['tld']) || HuDomain::isTld($params['tld']) ) {
		$buttons['Regenerate .hu contract'] = 'regeneratecontract';
	}

	return $buttons;

}

/**
 * Path of the contract PDF of a domain, or null when no folder is set.
 */
function awh_contractFile(array $params): ?string {
	$contractDir = rtrim(trim($params['contractPath'] ?? ''), '/');
	if ( $contractDir === '' ) {
		return null;
	}
	return $contractDir . '/' . awh_getDomainName($params) . '.pdf';
}

/**
 * Add the registrant and the additional domain fields to the parameters of a
 * custom button call.
 *
 * WHMCS passes them to RegisterDomain and TransferDomain, but not to the
 * functions of custom buttons, so they are loaded the same way: the fields
 * from tbldomainsadditionalfields, the registrant from the contact of the
 * domain's order or, without one, from the client. Values WHMCS did pass are
 * kept.
 */
function awh_withRegistrantParams(array $params): array {
	$domainId = (int) ($params['domainid'] ?? 0);
	if ( $domainId <= 0 ) {
		return $params;
	}

	if ( empty($params['additionalfields']) ) {
		$params['additionalfields'] = [];
		foreach (Capsule::table('tbldomainsadditionalfields')->where('domainid', $domainId)->get(['name', 'value']) as $field) {
			$params['additionalfields'][$field->name] = $field->value;
		}
	}

	if ( empty($params['email']) ) {
		$domain = Capsule::table('tbldomains')->where('id', $domainId)->first(['userid', 'orderid']);
		// getClientsDetails() falls back to the logged-in client for an empty user ID
		if ( !$domain || (int) $domain->userid <= 0 ) {
			return $params;
		}

		if ( !function_exists('getClientsDetails') ) {
			require_once ROOTDIR . '/includes/clientfunctions.php';
		}
		$contactId = (int) Capsule::table('tblorders')->where('id', $domain->orderid)->value('contactid');
		$details = getClientsDetails((int) $domain->userid, $contactId);

		if ( is_array($details) && $details ) {
			$original = (array) ($params['original'] ?? []);
			foreach ($details as $key => $value) {
				if ( !isset($params[$key]) || $params[$key] === '' ) {
					$params[$key] = $value;
				}
				if ( !isset($original[$key]) || $original[$key] === '' ) {
					$original[$key] = $value;
				}
			}
			$params['original'] = $original;
		}
	}

	return $params;
}

/**
 * Admin button: generate the .hu contract again and send it to the client.
 */
function awh_regeneratecontract($params) {
	if ( !HuDomain::isTld($params['tld']) ) {
		return ['error' => 'Contracts exist only for .hu domains'];
	}

	$params = awh_withRegistrantParams($params);

	if ( $missing = awh_checkHuRegistrant($params) ) {
		return ['error' => $missing[0]];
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
		$value = HuDomain::flag($result, $keys);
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
	if ( !HuDomain::isTld($params['tld']) ) {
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

	$contractFile = awh_contractFile($params);
	if ( $contractFile === null ) {
		$fields['.hu contract'] = 'The contract folder is not set in the module settings';
	} else {
		$fields['.hu contract'] = file_exists($contractFile)
			? 'Generated on ' . date('Y-m-d H:i', filemtime($contractFile))
			: 'Not generated';
	}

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

		$api->put('/domains/' . rawurlencode($domain) . '/nameservers', $nsData);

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
		$result = $api->get('/domains/' . rawurlencode($domain) . '/nameservers');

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

/**
 * Check the registrant data a .hu domain requires: a valid legal type
 * (Individual, Sole Trader or Company) and the data that type needs.
 *
 * @return array|null [error for the admin, language key of the reason for the
 *                    client], or null when nothing is missing
 */
function awh_checkHuRegistrant(array $params): ?array {
	$ownerType = $params['additionalfields']['owernerType'] ?? '';

	if ( $ownerType === "Individual" ) {
		if ( empty($params['additionalfields']['idNumber']) ) {
			return ["Missing ID number", 'awh_transfer_missing_idnumber'];
		}
	} elseif ( $ownerType === "Sole Trader" || $ownerType === "Company" ) {
		if ( empty($params["companyname"]) ) {
			return ["Missing company name", 'awh_transfer_missing_company'];
		} elseif ( empty($params['additionalfields']['VATNumber']) ) {
			return ["Missing VAT number", 'awh_transfer_missing_vat'];
		}
	} else {
		return ['The legal type of the registrant is not set in the additional domain fields', 'awh_transfer_missing_legaltype'];
	}

	return null;
}

/**
 * Check the registrant data the SK-NIC module of the API needs for .sk: the
 * legal form, and the company ID of a company or the birth date of an
 * individual.
 *
 * @return string|null The error, or null when nothing is missing
 */
function awh_checkSkRegistrant(array $params): ?string {
	if ( strtolower((string) ($params['tld'] ?? '')) !== 'sk' ) {
		return null;
	}

	$fields = $params['additionalfields'] ?? [];
	$legalForm = $fields['legalForm'] ?? '';

	if ( $legalForm === 'Company' ) {
		if ( trim((string) ($params['companyname'] ?? '')) === '' ) {
			return 'Missing company name';
		}
		if ( trim((string) ($fields['corpIdent'] ?? '')) === '' ) {
			return 'Missing company ID';
		}
	} elseif ( $legalForm === 'Individual' ) {
		if ( trim((string) ($fields['birthDate'] ?? '')) === '' ) {
			return 'Missing birth date';
		}
	} else {
		return 'The legal form of the registrant is not set in the additional domain fields';
	}

	return null;
}

/**
 * The registrant's phone number in the +CC.NUMBER form WHMCS stores.
 */
function awh_whmcsPhoneNumber(array $params): string {
	$formatted = preg_replace('/[^0-9+.]/', '', (string) ($params['phonenumberformatted'] ?? ''));
	if ( preg_match('/^\+\d+\.\d+$/', $formatted) ) {
		return $formatted;
	}

	$cc = preg_replace('/[^0-9]/', '', (string) ($params['phonecc'] ?? ''));
	$number = preg_replace('/[^0-9]/', '', (string) ($params['phonenumber'] ?? ''));
	if ( $cc !== '' && $number !== '' ) {
		// Like WHMCS: drop the leading zeros, except for Italy
		return '+' . $cc . '.' . ($cc === '39' ? $number : ltrim($number, '0'));
	}

	return (string) ($params['phonenumber'] ?? '');
}

/**
 * Create or update the registrant contact at the API.
 *
 * @return int The contact ID for the order
 * @throws \Exception on HTTP or API error
 */
function awh_saveRegistrantContact(ApiClient $api, array $params): int {
	// Reuse a contact only when it is the same holder. Matching on the email
	// alone would rewrite the holder of other domains whose registrants share
	// an email address (e.g. a reseller's own), as their orders point to the
	// same contact. The API ignores an empty filter, so the company is
	// compared here as well.
	$contactData = $api->get('/contacts', [
		'email' => $params['email'],
		'firstname' => $params['firstname'],
		'lastname' => $params['lastname'],
		'companyname' => $params['companyname'],
	]);

	$existingId = null;
	foreach ($contactData['contacts']['contact'] ?? [] as $contact) {
		if ( (string) ($contact['companyname'] ?? '') === (string) $params['companyname'] ) {
			$existingId = $contact['id'];
			break;
		}
	}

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

	// WHMCS stores phone numbers as +CC.NUMBER and splits them at the dot.
	// Without the dot it takes the whole value for a national number and
	// puts the calling code in front again (+36.36204987140).
	$contactFields['phonenumber'] = awh_whmcsPhoneNumber($params);

	if ($existingId) {
		// Same holder: keep the address and phone number up to date
		$contactResult = $api->patch('/contacts/' . $existingId, $contactFields);
	} else {
		$contactResult = $api->post('/contacts', $contactFields);
	}

	return (int) $contactResult['contactid'];
}

/**
 * Place a register or transfer order for the domain.
 *
 * @param array $extra Additional order fields, e.g. the EPP code of a transfer
 * @throws \Exception on HTTP or API error
 */
function awh_placeDomainOrder(ApiClient $api, array $params, string $type, array $extra = []): void {
	$orderBody = [
		'domain' => [awh_getDomainName($params)],
		'domaintype' => [$type],
		'regperiod' => [$params['regperiod']],
		'domainfields' => [base64_encode(serialize($params['additionalfields']))],
		'nameserver1' => $params['ns1'],
		'nameserver2' => $params['ns2'],
		'contactid' => awh_saveRegistrantContact($api, $params),
	] + $extra;
	foreach ([3, 4, 5] as $n) {
		if ( !empty($params['ns' . $n]) ) {
			$orderBody['nameserver' . $n] = $params['ns' . $n];
		}
	}

	$api->post('/orders', $orderBody);
}

/**
 * The extra domain fields this module defines (additionaldomainfields.inc.php),
 * keyed by TLD with the leading dot.
 */
function awh_ownDomainFields(): array {
	static $fields = null;

	if ( $fields === null ) {
		// The file builds its labels from $_LANG; a missing string must not
		// break loading the field list
		$_LANG = $GLOBALS['_LANG'] ?? [];
		$additionaldomainfields = [];
		set_error_handler(function () { return true; }, E_WARNING | E_NOTICE);
		try {
			include __DIR__ . '/additionaldomainfields.inc.php';
		} finally {
			restore_error_handler();
		}
		$fields = $additionaldomainfields;
	}

	return $fields;
}

/**
 * Remove the built-in WHMCS fields of the TLDs this module defines its own
 * fields for. WHMCS adds the module's fields to its own ones, which ask for
 * data the AWH side does not use and are often required (e.g. the .ca and
 * .it agreements). Fields the module defines under the same name are kept:
 * WHMCS merges the module's definition into them.
 */
function awh_AdditionalDomainFields($params) {
	$tld = '.' . strtolower(ltrim((string) ($params['tld'] ?? ''), '.'));
	$own = awh_ownDomainFields()[$tld] ?? null;
	if ( $own === null ) {
		return [];
	}

	$ownNames = array_column($own, 'Name');
	$remove = [];
	foreach ($params['fields'] ?? [] as $field) {
		if ( isset($field['Name']) && !in_array($field['Name'], $ownNames, true) ) {
			$remove[] = ['Name' => $field['Name'], 'Remove' => true];
		}
	}

	return ['fields' => $remove];
}

function awh_RegisterDomain($params) {
	$api = ApiClient::fromParams($params);

	if ( HuDomain::isTld($params['tld']) && ($missing = awh_checkHuRegistrant($params)) ) {
		return ['error' => $missing[0]];
	}
	if ( $missing = awh_checkSkRegistrant($params) ) {
		return ['error' => $missing];
	}

	try {
		awh_placeDomainOrder($api, $params, 'register');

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

	if ( $missing = awh_checkSkRegistrant($params) ) {
		return ['error' => $missing];
	}

	if ( HuDomain::isTld($params['tld']) ) {

		if ( $missing = awh_checkHuRegistrant($params) ) {
			sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => awh_clientLang($params, $missing[1])));
			return ['error' => $missing[0]];
		}

		try {
			$result = $api->get('/domains/' . rawurlencode($domain) . '/hureg/check');

			$domain_deprecated = HuDomain::flag($result, ['getDomainExtIsDeprecated']);
			$domain_transferlock = HuDomain::flag($result, ['getDomainExtIsTransferLocked']);
			$domain_registrylock = HuDomain::flag($result, ['getDomainExtIsRegistryLocked']);

			if ( $domain_deprecated ) {
				$contractFile = awh_contractFile($params);
				if ( $contractFile === null || !file_exists($contractFile) ) {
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
			} elseif ( empty($params['eppcode']) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => awh_clientLang($params, 'awh_transfer_missing_epp')));
				return array( "error" => "Missing EPP code (T2)" );
			}
		} catch (\Throwable $e) {
			logModuleCall('awh', 'TransferDomain', [], $e->getMessage(), null, []);
			return ['error' => 'An error occurred. Please try again or contact support.'];
		}

	}

	try {
		awh_placeDomainOrder($api, $params, 'transfer', ['eppcode' => [$params['transfersecret']]]);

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

		// The upstream WHMCS cancels a failed transfer; without reporting it,
		// the domain would stay in Pending Transfer here
		if ( in_array($result['domains'][0]['status'] ?? '', ['Cancelled', 'Fraud'], true) ) {
			return [
				'failed' => true,
				'reason' => awh_clientLang($params, 'awh_transfer_cancelled'),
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
					awh_notifyConditionalRegistration($params);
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

/**
 * Email the client when a .hu registration turns Active: the domain is then
 * conditionally registered ("feltételes használatba adás") for 8 days.
 *
 * Called by awh_Sync when the API reports the domain Active. Both the built-in
 * Domain Status Synchronisation and hooks/cron.php change the status only
 * after Sync returned, so a domain still in Pending Registration here is about
 * to turn Active, and the email goes out once.
 */
function awh_notifyConditionalRegistration(array $params): void {
	try {
		if ( !HuDomain::isTld($params['tld']) || empty($params['domainid']) ) {
			return;
		}

		// With "notify only" WHMCS never changes the status, so every sync
		// would send the email again
		if ( \WHMCS\Config\Setting::getValue('DomainSyncNotifyOnly') ) {
			return;
		}

		$status = Capsule::table('tbldomains')->where('id', $params['domainid'])->value('status');
		if ( $status !== 'Pending Registration' ) {
			return;
		}

		$template = trim($params['conditionalEmailTemplate'] ?? '') ?: 'HUREG - Feltételesen bejegyzett állapot';
		$templateExists = Capsule::table('tblemailtemplates')
			->where('type', 'domain')
			->where('name', $template)
			->where('language', '')
			->exists();
		if ( !$templateExists ) {
			return;
		}

		$result = localAPI('SendEmail', [
			'id' => $params['domainid'],
			'messagename' => $template,
		]);
		if ( ($result['result'] ?? '') !== 'success' ) {
			logActivity('awh: Failed to send "' . $template . '" for ' . awh_getDomainName($params) . ': ' . ($result['message'] ?? 'unknown error'));
		}
	} catch (\Throwable $e) {
		logActivity('awh: Failed to send the conditional registration email for ' . awh_getDomainName($params) . ': ' . $e->getMessage());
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
		$result = $api->get('/domains/' . rawurlencode($domain) . '/whois');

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

		// The contact types and field names come from the posted form, and
		// addChild() writes element names as they are, so a crafted name
		// could break the XML. Real ones are words with spaces.
		$elementName = function ($name): ?string {
			$name = str_replace(" ", "_", (string) $name);
			return preg_match('/^[A-Za-z_][A-Za-z0-9_.-]*$/', $name) ? $name : null;
		};
		$skipped = [];

		foreach ($params['original']['contactdetails'] as $contactType => $details) {
			$typeName = $elementName($contactType);
			if ( $typeName === null || !is_array($details) ) {
				$skipped[] = (string) $contactType;
				continue;
			}
			$contact = $xml->addChild($typeName);
			foreach ($details as $key => $value) {
				$keyName = $elementName($key);
				if ( $keyName === null ) {
					$skipped[] = $contactType . '/' . $key;
					continue;
				}
				$contact->addChild($keyName, htmlspecialchars($value, ENT_XML1, 'UTF-8'));
			}
		}

		if ( $skipped ) {
			logModuleCall('awh', 'SaveContactDetails', ['skipped' => $skipped], 'Skipped contact fields with invalid names', null, []);
		}

		$base64xml = base64_encode($xml->asXML());
		$api->put('/domains/' . rawurlencode($domain) . '/whois', ['contacts_xml' => $base64xml]);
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

	// Without a folder the PDF would be written to the filesystem root
	$savePath = awh_contractFile($params);
	if ($savePath === null) {
		logActivity('awh_huregcontract: The contract folder is not set in the module settings');
		return false;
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

	// Write the contract in the client's language. $_LANG is swapped only
	// for this and restored afterwards, so the rest of the request (e.g. the
	// admin page after Regenerate .hu contract) keeps the active language.
	$savedLang = $_LANG;
	$language = strtolower($params['language'] ?? '');
	$langfilepath = ROOTDIR . "/lang/" . $language . ".php";
	$langfileoverridespath = ROOTDIR . "/lang/overrides/" . $language . ".php";
	try {
		if (preg_match('/^[a-z0-9_-]+$/', $language) && file_exists($langfilepath)) {
			$_LANG = array();
			include $langfilepath;
			if (file_exists($langfileoverridespath)) {
				include $langfileoverridespath;
			}
		}

		// Build HTML contract from template
		include __DIR__ . "/huregcontract.tpl";
		$title = $domainname . ' - ' . $whmcs->get_lang('awh_contract');
	} finally {
		$_LANG = $savedLang;
	}

	// Generate PDF using TCPDF (bundled with WHMCS)
	$pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8');
	$pdf->SetCreator('AWH Registrar Module');
	$pdf->SetTitle($title);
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
		$currency = $apiresults['currency']['code'];

		// Whole units for HUF, as before; other currencies keep their cents
		$decimals = $currency === 'HUF' ? 0 : 2;
		$price = function (?array $prices, int $years) use ($decimals) {
			$value = $prices[$years] ?? ($prices ? reset($prices) : 0);
			return number_format((float) $value, $decimals, '.', '');
		};

		foreach ($apiresults['pricing'] as $key => $extension) {

			if ( $key === "hu" || empty($extension['register']) ) {
				continue;
			}

			// The years offered, e.g. 1 to 10; not every TLD starts at 1
			$years = array_map('intval', array_keys($extension['register']));
			$minYears = min($years);

			$item = (new ImportItem)
				->setExtension($key)
				->setMinYears($minYears)
				->setMaxYears(max($years))
				->setRegisterPrice($price($extension['register'], $minYears))
				->setRenewPrice($price($extension['renew'] ?? null, $minYears))
				->setTransferPrice($price($extension['transfer'] ?? null, 1))
				->setRedemptionFeeDays($extension['redemption_period_days'])
				->setCurrency($currency);

			$results[] = $item;
		}

		return $results;
	} catch (\Throwable $e) {
		logModuleCall('awh', 'GetTldPricing', [], $e->getMessage(), null, []);
		return ['error' => $e->getMessage()];
	}
}

function awh_GetEPPCode($params){
	$domain = awh_getDomainName($params);
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->post('/domains/' . rawurlencode($domain) . '/epp');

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
		$result = $api->get('/domains/' . rawurlencode($domainname) . '/info');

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
		$result = $api->get('/domains/' . rawurlencode($domainname) . '/hureg/notifications');

		// Only what the template uses: WHMCS merges these into the page's
		// Smarty variables, so other API keys could override e.g. $template
		$templateVars = [
			'notifications' => (array) ($result['notifications'] ?? []),
			'domainId' => $params['domainid'],
		];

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

		if ( HuDomain::flag($result, ['getDomainExtIsDeprecated']) ) {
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

		$task = filter_input(INPUT_POST, 'task');

		// WHMCS does not check the CSRF token for custom module pages
		if ($task) {
			check_token();
		}

		switch ($task) {
			case 'getcode':

				$domains = new \WHMCS\Domains;
				$domains->getDomainsDatabyID($params['domainid']);

				$success = $domains->moduleCall("GetEPPCode");
				HuregStatusCache::forget($domainname);

				// On failure, show the page with the error instead of redirecting,
				// which would lose it; nothing changed, so a reload is harmless
				if (!$success) {
					$templateVars["error"] = $domains->getLastError();
					break;
				}

				App::fqRedirect($moduleUrl);

				break;
			case 'cancel':

				$api->post('/domains/' . rawurlencode($domainname) . '/hureg/cancel-epp');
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
