<?php

// Version: 20260828

if (!defined("WHMCS"))
		die("This file cannot be accessed directly");

use WHMCS\Domain\Registrar\Domain;
use WHMCS\Domain\TopLevel\ImportItem;
use WHMCS\Results\ResultsList;
use WHMCS\Carbon;

require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

require_once __DIR__ . '/lib/ApiClient.php';
use WHMCS\Module\Registrar\Awh\ApiClient;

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

	if ( $params['tld'] == "hu" ) {
		$menu[App::get_lang("domaingeteppcode")] = 'epp';
    	$menu[Lang::trans('awh_registry_notification')] = 'notifications';
	}

    return $menu;

}

function awh_SaveNameservers($params) {
	$domain = $params['original']['sld'] . '.' . $params['tld'];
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
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_GetNameservers($params) {
	$domain = $params['original']['sld'] . '.' . $params['tld'];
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
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_RegisterDomain($params) {
	$domain = $params['original']['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

	if ( $params['tld'] == "hu" || $params['tld'] == "co.hu" || $params['tld'] == "org.hu" ) {

		if ( $params['additionalfields']['owernerType'] == "Individual" ) {

			if ( empty($params['additionalfields']['idNumber']) ) {
				return array( "error" => "Missing ID number" );
			}

		} elseif ( $params['additionalfields']['owernerType'] == "Sole Trader" || $params['additionalfields']['owernerType'] == "Company" ) {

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
			'phonenumber' => $params['phonenumber'],
			'companyname' => $params['companyname'],
		];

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

		return [];
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_TransferDomain($params) {
	$domain = $params['original']['sld'] . '.' . $params['tld'];
	$domainname = $domain;
	$api = ApiClient::fromParams($params);

	if ( $params['tld'] == "hu" || $params['tld'] == "co.hu" ) {

		if ( $params['additionalfields']['owernerType'] == "Individual" ) {

			if ( empty($params['additionalfields']['idNumber']) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => "Hiányzó személyi igazolvány szám."));
				return array( "error" => "Missing ID number" );
			}

		} elseif ( $params['additionalfields']['owernerType'] == "Sole Trader" || $params['additionalfields']['owernerType'] == "Company" ) {

			if ( empty($params["companyname"]) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => "Hiányzó cégnév"));
				return array( "error" => "Missing company name" );
			} elseif ( empty($params['additionalfields']['VATNumber']) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => "Hiányzó adószám"));
				return array( "error" => "Missing VAT number" );
			}
		}

		try {
			$result = $api->get('/domains/' . $domain . '/hureg/check');

			$domain_deprecated = $result['getDomainExtIsDeprecated'];
			$domain_transferlock = $result['getDomainExtIsTransferLocked'];
			$domain_registrylock = $result['getDomainExtIsRegistryLocked'];

			if ( $domain_deprecated ) {
				if ( !file_exists($params['contractPath'] . $domainname . '.pdf')  ) {
					awh_huregcontract($params);
				}
			} elseif ( $domain_transferlock ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => "Zárolt domain név"));
				return array( "error" => "Transfer locked domain (T1)" );
			} elseif ( $domain_registrylock ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => "Zárolt domain név"));
				return array( "error" => "Registry locked domain (T3)" );
			} elseif ( !$domain_deprecated && empty($params['eppcode']) ) {
				sendMessage("Domain Transfer Failed", $params['domainid'], array("domain_transfer_failure_reason" => "Faktoros domain név, hiányzó EPP / Auth kód"));
				return array( "error" => "Missing EPP code (T2)" );
			}
		} catch (\Exception $e) {
			return ['error' => $e->getMessage()];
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

		if ($params['country'] == 'HU') {
			$contactFields['phonenumber'] = '36' . substr(preg_replace('/[^0-9]/', '', $params['phonenumber']), -9);
		} else {
			$contactFields['phonenumber'] = preg_replace('/[^0-9]/', '', $params['phonenumberformatted']);
		}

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

		return [];
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_TransferSync($params) {
	$domain = $params['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->get('/domains', ['domain' => $domain]);

		if (!empty($result['domains']['domain'][0]['status'])
			&& $result['domains']['domain'][0]['status'] == 'Active'
			&& !empty($result['domains']['domain'][0]['expirydate'])
			&& $result['domains']['domain'][0]['expirydate'] != '0000-00-00'
		) {
			return [
				'completed' => true,
				'expirydate' => $result['domains']['domain'][0]['expirydate'],
			];
		}

		return [];
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_Sync($params) {
	$domain = $params['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->get('/domains', ['domain' => $domain]);

		if ( $result['domains']['domain'][0]['expirydate'] && $result['domains']['domain'][0]['expirydate'] != '0000-00-00') {
			$returndata = array();

			switch ($result['domains']['domain'][0]['status']) {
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
					$returndata['expirydate'] = $result['domains']['domain'][0]['expirydate'];
					break;
			}

			return $returndata;
		}

		return array( "error" => "No expiry date returned" );
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_RenewDomain($params) {
	$domain = $params['original']['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

	try {
		$api->post('/orders', [
			'domainrenewals' => [$domain => $params['regperiod']],
		]);

		return [];
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_GetContactDetails($params) {
	$domain = $params['original']['sld'] . '.' . $params['tld'];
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
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_SaveContactDetails($params) {
	$domain = $params['original']['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

	try {
		$xml = new SimpleXMLElement("<contactdetails/>");

		foreach ($params['original']['contactdetails'] as $contactType => $details) {
			$contact = $xml->addChild(str_replace(" ", "_", $contactType));
			foreach ($details as $key => $value) {
				$contact->addChild(str_replace(" ", "_", $key), $value);
			}
		}

		$base64xml = base64_encode(html_entity_decode($xml->asXML(), ENT_NOQUOTES, 'UTF-8'));
		$api->put('/domains/' . $domain . '/whois', ['contacts_xml' => $base64xml]);

		return [];
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_huregcontract($params) {

	global $whmcs;
	global $_LANG;
	global $CONFIG;
	// $whmcs->loadLanguage($params['language']);
	$langfilepath = ROOTDIR . "/lang/" . $params['language'] . ".php";
	$langfileoverridespath = ROOTDIR . "/lang/overrides/" . $params['language'] . ".php";
	if (file_exists($langfilepath)) {
		$_LANG = array();
		include $langfilepath;
		if (file_exists($langfileoverridespath)) {
			include $langfileoverridespath;
		}
	}

	$domainname = $params['original']['sld'] . "." . $params['tld'];

	if ( $params['additionalfields']['owernerType'] == "Individual" ) {
		$owner['name'] = $params["original"]["lastname"] . ' ' . $params["original"]["firstname"];
		$owner['idnumber'] = $params['additionalfields']['idNumber'];
	} elseif ( $params['additionalfields']['owernerType'] == "Company" ) {
		$company = 1;
		$owner['name'] = $params["companyname"];
		$owner['idnumber'] = $params['additionalfields']['VATNumber'];
	} elseif ( $params['additionalfields']['owernerType'] == "Sole Trader" ) {
		$owner['name'] = $params["companyname"];
		$owner['idnumber'] = $params['additionalfields']['VATNumber'];
	}

	$owner['address'] = $params["country"] . ' ' . $params["postcode"] . ' ' . $params["original"]["city"] . ', ' . $params["original"]["address1"] . ' ' . $params["original"]["address2"];
	$owner['phone'] = $params["phonenumberformatted"];
	$owner['email'] = $params["email"];
	$owner['city'] = $params["original"]["city"];

	$admin['name'] = $owner['name'];
	$admin['address'] = $owner['address'];
	$admin['phone'] = $owner['phone'];
	$admin['email'] = $owner['email'];

	include "huregcontract.tpl";

	$tmp = sys_get_temp_dir();
	$dompdf = new Dompdf([
		'logOutputFile' => '',
		// authorize DomPdf to download fonts and other Internet assets
		'isRemoteEnabled' => true,
		// all directories must exist and not end with /
		'fontDir' => $tmp,
		'fontCache' => $tmp,
		'tempDir' => $tmp,
		'chroot' => $tmp,
	]);
	$options = $dompdf->getOptions();
	$options->setDefaultFont('DejaVu Sans');
	$dompdf->setOptions($options);
	$dompdf->loadHtml($conntract);

	// (Optional) Setup the paper size and orientation
	$dompdf->setPaper('A4');

	// Render the HTML as PDF
	$dompdf->render();
	$content = $dompdf->output();


	$postData = array(
	    'deptid' => '1',
	    'admin' => '1',
	    'subject' => $domainname . " szerződése",
	    'message' => "## Tisztelt " . $params["lastname"] . ' ' . $params["firstname"] . "!

A sikeres domain név regisztrációhoz még szükséges, hogy a jelen emailhez mellékelt domain regisztrációs szerződést részünkre emailben visszajutassa.

Amennyiben a tulajdonos cég, úgy kérjük egy aláírási címpéldányt is juttassanak el részünkre és a küldött dokumentumot cégszerű aláírással lássák el.

Szerződését hitelesítheti elektronikusan is eIDAS-nak megfelelő digitális aláírással.",
	    'clientid' => $params['userid'],
	    'domainid' => $params['domainid'],
	    'priority' => 'Medium',
	    'markdown' => true,
	    'attachments' => base64_encode(json_encode([['name' => $domainname . '.pdf', 'data' => base64_encode($content) ]])),
	);

	$ticketresults = localAPI('OpenTicket', $postData);

	$postData2 = array(
		'ticketid' => $ticketresults['id'],
		'status' => 'Answered',
	);
	localAPI('UpdateTicket', $postData2);

	file_put_contents($params['contractPath'] . $domainname . '.pdf', $content);

	$mailData = array(
	    'id' => $params['domainid'],
	    'messagename' => '.hu doksi',
	    'customtype' => 'domain',
	    'customvars' => base64_encode( serialize(
	    array(
	    	"ticket_tid"=> $ticketresults['tid'],
	    	"ticket_c"=> $ticketresults['c'],
	    	)
	    ) ),
	);
	localAPI('SendEmail', $mailData);

}

function awh_GetTldPricing(array $params) {
	$api = ApiClient::fromParams($params);

	try {
		$apiresults = $api->get('/tlds');

		$results = new ResultsList;

		foreach ($apiresults['pricing'] as $key => $extension) {

			if ( $key != "hu" ) {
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
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_GetEPPCode($params){
	$domain = $params['original']['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->post('/domains/' . $domain . '/epp');

		if ( ($result['eppcode'] ?? '') == '' ) {
			return ['success' => 'success'];
		} else {
			return ['eppcode' => $result['eppcode']];
		}
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_GetDomainInformation(array $params) {
	$domainname = $params['original']['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

	try {
		$result = $api->get('/domains/' . $domainname . '/hureg/info');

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
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_notifications($params) {

	checkContactPermission("managedomains");

	$domainname = $params['original']['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

    $request = \WHMCS\Http\Message\ServerRequest::fromGlobals();

	$moduleUrl = 'clientarea.php?action=domaindetails&id=' . $params['domainid'] . '&modop=custom&a=notifications' . generate_token('link');

	try {
		$result = $api->get('/domains/' . $domainname . '/hureg/notifications');

		$templateVars = $result['vars'];
		$templateVars['domainId'] = $params['domainid'];
		$templateVars['success'] = $_REQUEST['success'] ?? null;

		return array(
			'templatefile' => 'notifications',
			'breadcrumb' => array(
				$moduleUrl => 'Nyilvántartói értesítések',
			),
			'requirelogin' => true,
			'vars' => $templateVars
		);
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

function awh_epp($params) {

	checkContactPermission("managedomains");

	$domainname = $params['original']['sld'] . '.' . $params['tld'];
	$api = ApiClient::fromParams($params);

	$moduleUrl = 'clientarea.php?action=domaindetails&id=' . $params['domainid'] . '&modop=custom&a=epp' . generate_token('link');

	try {
		$result = $api->get('/domains/' . $domainname . '/hureg/full-info');

		$templateVars = [
			'cancel_success' => $_REQUEST['cancel_success'] ?? null,
		];

		if ( $result['getDomainExtIsDeprecated'] == 'true') {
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
				if (!$success) {
					$templateVars["error"] = $domains->getLastError();
				} else {
					$templateVars["eppcode"] = htmlspecialchars($domains->getModuleReturn("eppcode"));
				}

				App::fqRedirect($moduleUrl);

				break;
			case 'cancel':

				$api->post('/domains/' . $domainname . '/hureg/cancel-epp');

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
	} catch (\Exception $e) {
		return ['error' => $e->getMessage()];
	}
}

?>
