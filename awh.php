<?php

// Version: 20250408

if (!defined("WHMCS"))
		die("This file cannot be accessed directly");

use WHMCS\Domain\Registrar\Domain;
use WHMCS\Domain\TopLevel\ImportItem;
use WHMCS\Results\ResultsList;
use WHMCS\Carbon;

require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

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
        'Username' => [
            'FriendlyName' => 'aWh username',
            'Type' => 'text',
            'Size' => '20',
        ],
        'Password' => [
            'FriendlyName' => 'aWh Password',
            'Type' => 'password',
            'Size' => '25',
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

function awh_GetDNS($params) {
	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields["action"] = "dnsGetZone";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$result = awh_SendCommand($postfields);

	if ( $result['status'] == "error" ) {
		return array( "error" => $result['description'] );
	}

	$hostrecords = array();

	foreach ($result['dns'] as $zoneRec) {
		if ( in_array( $zoneRec['type'], array( "A", "AAAA", "MX", "CNAME", "TXT" ) ) ) {
			$hostrecords[] = array( "recid" => $zoneRec['id'], "hostname" => htmlentities( $zoneRec['name'] ), "type" => $zoneRec['type'], "address" => htmlentities( $zoneRec['content'] ), "priority" => $zoneRec['prio'] );
		}
	}

	return $hostrecords;

}

function awh_SaveDNS($params) {
	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields["action"] = "dnsGetZone";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$existingrecords = awh_SendCommand($postfields);
	if ( $existingrecords['status'] == "error" ) {
		return array( "error" => $result['description'] );
	}

	$i = 0;

	while ($i <= count( $existingrecords['dns'] )) {
		$postfields = array();
		$postfields['responsetype'] = "json";
		$postfields['username'] = $params['Username'];
		$postfields['password'] = $params['Password'];
		$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
		$postfields["ttl"] = "3600";
		$postfields["prio"] = '0';

		if ( ( $params['dnsrecords'][$i]['hostname'] && $params['dnsrecords'][$i]['address'] ) && !$params['dnsrecords'][$i]['recid'] ) {
				$postfields["action"] = "dnsAddRecord";
				$postfields['content'] = base64_encode($params['dnsrecords'][$i]['address']);
				$postfields['type'] = $params['dnsrecords'][$i]['type'];
				$postfields['name'] = $params['dnsrecords'][$i]['hostname'];
				if ( $params['dnsrecords'][$i]['priority'] != "N/A" ) {
					$postfields["prio"] = $params['dnsrecords'][$i]['priority'];
				}
				$result = awh_SendCommand($postfields);
				if ( $result['status'] == "error" ) {
					return array( "error" => $result['description'] );
				}

		} elseif ( ( $params['dnsrecords'][$i]['hostname'] && $params['dnsrecords'][$i]['address'] ) && $params['dnsrecords'][$i]['recid'] ) {

				$postfields['name'] = $params['dnsrecords'][$i]['hostname'];
				$postfields['content'] = base64_encode($params['dnsrecords'][$i]['address']);
				$postfields['type'] = $params['dnsrecords'][$i]['type'];
				if ( $params['dnsrecords'][$i]['priority'] != "N/A" ) {
					$postfields["prio"] = $params['dnsrecords'][$i]['priority'];
					$postfields["oldprio"] = $existingrecords['dns'][$params['dnsrecords'][$i]['recid']]['prio'];
				} else {
					$postfields["prio"] = '0';
					$postfields["oldprio"] = $existingrecords['dns'][$params['dnsrecords'][$i]['recid']]['prio'];
				}
				$postfields['oldcontent'] = base64_encode($existingrecords['dns'][$params['dnsrecords'][$i]['recid']]['content']);
				$postfields['oldtype'] = $existingrecords['dns'][$params['dnsrecords'][$i]['recid']]['type'];
				$postfields['oldname'] = $existingrecords['dns'][$params['dnsrecords'][$i]['recid']]['name'];
				$postfields["action"] = "dnsEditRecord";
			if ( ( $postfields['name'] != $postfields['oldname'] ) || ( $postfields['content'] != $postfields['oldcontent'] ) || ( $postfields['type'] != $postfields['oldtype'] ) || ( $postfields["prio"] != $postfields["oldprio"] ) ) {
				$result = awh_SendCommand($postfields);
				if ( $result['status'] == "error" ) {
					return array( "error" => $result['description'] );
				}
			}

		} elseif ( ( !$params['dnsrecords'][$i]['hostname'] || !$params['dnsrecords'][$i]['address'] ) && $params['dnsrecords'][$i]['recid'] ) {
			$postfields['name'] = $existingrecords['dns'][$params['dnsrecords'][$i]['recid']]['name'];
			$postfields['content'] = base64_encode($existingrecords['dns'][$params['dnsrecords'][$i]['recid']]['content']);
			$postfields['type'] = $existingrecords['dns'][$params['dnsrecords'][$i]['recid']]['type'];
			$postfields["action"] = "dnsDeleteRecord";
			$result = awh_SendCommand($postfields);
			if ( $result['status'] == "error" ) {
				return array( "error" => $result['description'] );
			}
		}

		++$i;
	}
}

function awh_SaveNameservers($params) {
	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields["action"] = "domainupdatenameservers";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$postfields['ns1'] = $params['ns1'];
	$postfields['ns2'] = $params['ns2'];
	if ($params['ns3']) {
		$postfields['ns3'] = $params['ns3'];
	}
	if ($params['ns4']) {
		$postfields['ns4'] = $params['ns4'];
	}
	if ($params['ns5']) {
		$postfields['ns5'] = $params['ns5'];
	}

	$result = awh_SendCommand($postfields);

	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	}

	return $values;
}

function awh_GetNameservers($params) {
	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "domaingetnameservers";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$result = awh_SendCommand($postfields);

	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	}

	$values["ns1"] = $result["ns1"];
	$values["ns2"] = $result["ns2"];
	$values["ns3"] = $result["ns3"];
	$values["ns4"] = $result["ns4"];
	$values["ns5"] = $result["ns5"];

	$values['error'] = $error;
	return $values;

}

function awh_RegisterDomain($params) {

	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	if ( $params['tld'] == "hu" || $params['tld'] == "co.hu" ) {

		if ( $params['additionalfields']['owernerType'] == "Individual" ) {

			if ( empty($params['additionalfields']['idNumber']) ) {
				sendMessage("Domain Registration Failed", $params['domainid'], array("domain_registration_failure_reason" => "Hiányzó személyi igazolvány szám."));
				return array( "error" => "Missing ID number" );
			}

		} elseif ( $params['additionalfields']['owernerType'] == "Sole Trader" || $params['additionalfields']['owernerType'] == "Company" ) {

			if ( empty($params["companyname"]) ) {
				sendMessage("Domain Registration Failed", $params['domainid'], array("domain_registration_failure_reason" => "Hiányzó cégnév"));
				return array( "error" => "Missing company name" );
			} elseif ( empty($params['additionalfields']['VATNumber']) ) {
				sendMessage("Domain Registration Failed", $params['domainid'], array("domain_registration_failure_reason" => "Hiányzó adószám"));
				return array( "error" => "Missing VAT number" );
			}
		}

	}

	$postfields = array();
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['responsetype'] = "json";
	$postfields['action'] = "getcontacts";
	$postfields['email'] = $params["email"];

	$ContactCheck = awh_SendCommand($postfields);
	if ( $ContactCheck['result'] == "success" && $ContactCheck['totalresults'] == "1" ) {
		$postfields['action'] = "updatecontact";
		$postfields["contactid"] = $ContactCheck['contacts']['contact'][0]['id'];
	} elseif ( $ContactCheck['result'] == "success" && $ContactCheck['totalresults'] == "0" ) {
		$postfields['action'] = "addcontact";
	}

	$postfields['firstname'] = $params["firstname"];
	$postfields['lastname'] = $params["lastname"];
	$postfields['email'] = $params["email"];
	$postfields['address1'] = $params["address1"];
	$postfields['address2'] = $params["address2"];
	$postfields['city'] = $params["city"];
	$postfields['state'] = $params["state"];
	$postfields['postcode'] = $params["postcode"];
	$postfields['country'] = $params["country"];
	$postfields['phonenumber'] = $params["phonenumber"];
	$postfields['companyname'] = $params["companyname"];

	$ContactResult = awh_SendCommand($postfields);
	if ( $ContactResult['result'] == "error" ) {
		return array( "error" => $ContactResult['message'] );
	}

	$ownerID = $ContactResult['contactid'];

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "addorder";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$postfields["domaintype"] = "register";
	$postfields["regperiod"] = $params['regperiod'];
	$postfields['domainfields'] = base64_encode(serialize($params['additionalfields']));
	$postfields['nameserver1'] = $params['ns1'];
	$postfields['nameserver2'] = $params['ns2'];
	if ($params['ns3']) {
		$postfields['nameserver3'] = $params['ns3'];
	}
	if ($params['ns4']) {
		$postfields['nameserver4'] = $params['ns4'];
	}
	$postfields['contactid'] = $ownerID;

	$result = awh_SendCommand($postfields);
	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	} elseif ( !isset($result['result']) ) {
		return array( "error" => $result );
	}

	return $values;
}

function awh_TransferDomain($params) {

	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	if ( $params['tld'] == "hu" || $params['tld'] == "co.hu" ) {

		if ( $params['additionalfields']['owernerType'] == "Individual" ) {

			if ( empty($params['additionalfields']['idNumber']) ) {
				sendMessage("Domain Registration Failed", $params['domainid'], array("domain_registration_failure_reason" => "Hiányzó személyi igazolvány szám."));
				return array( "error" => "Missing ID number" );
			}

		} elseif ( $params['additionalfields']['owernerType'] == "Sole Trader" || $params['additionalfields']['owernerType'] == "Company" ) {

			if ( empty($params["companyname"]) ) {
				sendMessage("Domain Registration Failed", $params['domainid'], array("domain_registration_failure_reason" => "Hiányzó cégnév"));
				return array( "error" => "Missing company name" );
			} elseif ( empty($params['additionalfields']['VATNumber']) ) {
				sendMessage("Domain Registration Failed", $params['domainid'], array("domain_registration_failure_reason" => "Hiányzó adószám"));
				return array( "error" => "Missing VAT number" );
			}
		}
		
		if ( !empty($postfields['eppcode']) || $postfields['eppcode'] == '-' ) {
			awh_huregcontract($params);
			return array(
				'error' => "Átregisztrációhoz EPP / Auth kód megadása szükséges",
			);
		}

	}

	$postfields = array();
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['responsetype'] = "json";
	$postfields['action'] = "getcontacts";
	$postfields['email'] = $params["email"];

	$ContactCheck = awh_SendCommand($postfields);
	if ( $ContactCheck['result'] == "success" && $ContactCheck['totalresults'] == "1" ) {
		$postfields['action'] = "updatecontact";
		$postfields['contactid'] = $ContactCheck['contacts']['contact'][0]['id'];
	} elseif ( $ContactCheck['result'] == "success" && $ContactCheck['totalresults'] == "0" ) {
		$postfields['action'] = "addcontact";
	}

	$postfields['firstname'] = $params["firstname"];
	$postfields['lastname'] = $params["lastname"];
	$postfields['email'] = $params["email"];
	$postfields['address1'] = $params["address1"];
	$postfields['address2'] = $params["address2"];
	$postfields['city'] = $params["city"];
	$postfields['state'] = $params["state"];
	$postfields['postcode'] = $params["postcode"];
	$postfields['country'] = $params["country"];
	if ($params["country"] == "HU"){
		$postfields['phonenumber'] = "36" . substr(preg_replace("/[^0-9]/","",$params["phonenumber"]), -9);
	} else {
		$postfields['phonenumber'] = preg_replace("/[^0-9]/","",$params["phonenumberformatted"]);
	}
	$postfields['companyname'] = $params["companyname"];

	$ContactResult = awh_SendCommand($postfields);
	if ( $ContactResult['result'] == "error" ) {
		return array( "error" => $ContactResult['message'] );
	}

	$ownerID = $ContactResult['contactid'];

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "addorder";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$postfields["domaintype"] = "transfer";
	$postfields["regperiod"] = $params['regperiod'];
	$postfields['eppcode'] = $params['transfersecret'];
	$postfields['domainfields'] = base64_encode(serialize($params['additionalfields']));
	$postfields['nameserver1'] = $params['ns1'];
	$postfields['nameserver2'] = $params['ns2'];
	if ($params['ns3']) {
		$postfields['nameserver3'] = $params['ns3'];
	}
	if ($params['ns4']) {
		$postfields['nameserver4'] = $params['ns4'];
	}
	$postfields['contactid'] = $ownerID;

	$result = awh_SendCommand($postfields);
	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	}

	return $values;
}

function awh_TransferSync($params) {
	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "getclientsdomains";
	$postfields['domain'] = $params['sld'] . "." . $params['tld'];
	$result = awh_SendCommand($postfields);

	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	}

	if (!empty($result["domains"]["domain"][0]["status"]) && $result["domains"]["domain"][0]["status"] == 'Active' && !empty($result["domains"]["domain"][0]["expirydate"]) && $result["domains"]["domain"][0]["expirydate"] != '0000-00-00'
	) {

		return [
			'completed' => true,
			'expirydate' => $result["domains"]["domain"][0]["expirydate"],
		];
	}

	return [];

}

function awh_Sync($params) {
	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "getclientsdomains";
	$postfields['domain'] = $params['sld'] . "." . $params['tld'];
	$result = awh_SendCommand($postfields);

	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	}

	if ( $result["domains"]["domain"][0]["expirydate"] && $result["domains"]["domain"][0]["expirydate"] != '0000-00-00') {
		$returndata = array();

		switch ($result["domains"]["domain"][0]["status"]) {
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
				$returndata['expirydate'] = $result["domains"]["domain"][0]["expirydate"];
				break;
		}

		return $returndata;
	}

	return array( "error" => "No expiry date returned" );

}

function awh_RenewDomain($params) {
	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "addorder";
	$postfields['domainrenewals[' . $params['original']['sld'] . "." . $params['tld'] . ']'] = $params['regperiod'];
	$result = awh_SendCommand($postfields);

	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	}

}

function awh_GetContactDetails($params) {
	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields["action"] = "domaingetwhoisinfo";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$result = awh_SendCommand($postfields);

	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	}

	$values["Registrant"]["Company Name"] = $result["Registrant"]["Company_Name"];
	$values["Registrant"]["Full Name"] = $result["Registrant"]["Full_Name"];
	$values["Registrant"]["Address 1"] = $result["Registrant"]["Address_1"];
	$values["Registrant"]["Address 2"] = $result["Registrant"]["Address_2"];
	$values["Registrant"]["Postcode"] = $result["Registrant"]["Postcode"];
	$values["Registrant"]["City"] = $result["Registrant"]["City"];
	$values["Registrant"]["Country"] =  $result["Registrant"]["Country"];
	$values["Registrant"]["Email Address"] = $result["Registrant"]["Email"];
	if ( $result["Registrant"]["Phone"] ) {
		$values["Registrant"]["Phone"] = $result["Registrant"]["Phone"];
	} else {
		$values["Registrant"]["Phone"] = "+" . $result["Registrant"]["Phone_Prefix"] . "." . $result["Registrant"]["Phone_Number"];
	}

	if ( $values["Admin"] ) {
		$values["Admin"]["Company Name"] = $result["Admin"]["Company_Name"];
		$values["Admin"]["Full Name"] = $result["Admin"]["Full_Name"];
		$values["Admin"]["Address 1"] = $result["Admin"]["Address_1"];
		$values["Admin"]["Address 2"] = $result["Admin"]["Address_2"];
		$values["Admin"]["Postcode"] = $result["Admin"]["Postcode"];
		$values["Admin"]["City"] = $result["Admin"]["City"];
		$values["Admin"]["Country"] =  $result["Admin"]["Country"];
		$values["Admin"]["Email Address"] = $result["Admin"]["Email"];
		if ( $result["Admin"]["Phone"] ) {
			$values["Admin"]["Phone"] = $result["Admin"]["Phone"];
		} else {
			$values["Admin"]["Phone"] = "+" . $result["Admin"]["Phone_Prefix"] . "." . $result["Admin"]["Phone_Number"];
		}
	}

	if ( $values["Technical"] ) {
		$values["Technical"]["Company Name"] = $result["Technical"]["Company_Name"];
		$values["Technical"]["Full Name"] = $result["Technical"]["Full_Name"];
		$values["Technical"]["Address 1"] = $result["Technical"]["Address_1"];
		$values["Technical"]["Address 2"] = $result["Technical"]["Address_2"];
		$values["Technical"]["Postcode"] = $result["Technical"]["Postcode"];
		$values["Technical"]["City"] = $result["Technical"]["City"];
		$values["Technical"]["Country"] =  $result["Technical"]["Country"];
		$values["Technical"]["Email Address"] = $result["Technical"]["Email"];
		if ( $result["Technical"]["Phone"] ) {
			$values["Technical"]["Phone"] = $result["Technical"]["Phone"];
		} else {
			$values["Technical"]["Phone"] = "+" . $result["Technical"]["Phone_Prefix"] . "." . $result["Technical"]["Phone_Number"];
		}
	}

	if ( $values["Billing"] ) {
		$values["Billing"]["Company Name"] = $result["Billing"]["Company_Name"];
		$values["Billing"]["Full Name"] = $result["Billing"]["Full_Name"];
		$values["Billing"]["Address 1"] = $result["Billing"]["Address_1"];
		$values["Billing"]["Address 2"] = $result["Billing"]["Address_2"];
		$values["Billing"]["Postcode"] = $result["Billing"]["Postcode"];
		$values["Billing"]["City"] = $result["Billing"]["City"];
		$values["Billing"]["Country"] =  $result["Billing"]["Country"];
		$values["Billing"]["Email Address"] = $result["Billing"]["Email"];
		if ( $result["Billing"]["Phone"] ) {
			$values["Billing"]["Phone"] = $result["Billing"]["Phone"];
		} else {
			$values["Billing"]["Phone"] = "+" . $result["Billing"]["Phone_Prefix"] . "." . $result["Billing"]["Phone_Number"];
		}
	}
	return $values;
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

function awh_getDefaultRegistrar() {
	// Load the domain from database

	$data=array();

	$sql = "select extension from tbldomainpricing where autoreg='awh'";
	$queryresult = mysql_query ($sql);
	while ($row = mysql_fetch_array($queryresult))
		$data[]=$row['extension'];

	return $data;
}

function awh_isDefaultRegistrar($tld) {
	// Load the domain from database

	$sql = "select * from tbldomainpricing where extension='.".$tld."'";
	$queryresult = mysql_query ($sql);
	$data = mysql_fetch_array($queryresult);

	if($data["autoreg"]=="awh")
		return true;
	else
		return false;
}

function awh_SendCommand($postfields, $method = "POST", $nodecode = false) {

	if ($params['TestMode']) {
		$url = "https://dev-portal.awh.hu/api/api.php";
	}
	else {
		$url = "https://portal.awh.hu/api/api.php";
	}

	$ch = curl_init();

	if ($method == "GET") {
		$url .= "?";
		foreach ($postfields as $field => $data) {
			$url .= "" . $field . "=" . rawurlencode( $data ) . "&";
		}

		$url = substr( $url, 0, 0 - 1 );
		$postfields['url'] = $url;
	}
	else {
		$postfield = "";
		foreach ($postfields as $field => $data) {
			$postfield .= "" . $field . "=" . $data . "&";
		}

		$postfield = substr( $postfield, 0, 0 - 1 );
		curl_setopt( $ch, CURLOPT_POST, 1 );
		curl_setopt( $ch, CURLOPT_POSTFIELDS, $postfield );
	}
	curl_setopt( $ch, CURLOPT_URL, $url );
	curl_setopt( $ch, CURLOPT_TIMEOUT, 100 );
	curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, 0 );
	curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 0 );
	curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
	$data = curl_exec( $ch );

	if (curl_errno( $ch )) {
		$ip = awh_GetIP();
		$ip2 = (isset( $_SERVER['SERVER_ADDR'] ) ? $_SERVER['SERVER_ADDR'] : $_SERVER['LOCAL_ADDR']);
		$result['response']['status'] = "ERROR";
		$result['response']['message'] = "CURL Error: " . curl_errno( $ch ) . " - " . curl_error( $ch ) . ( " (IP: " . $ip . " & " . $ip2 . ")" );
	}
	else {
		if ( $nodecode ) {
			$result = $data;
		}
		else {
			$result = json_decode( $data, true );
		}
	}

	curl_close( $ch );
	logModuleCall( "awh", "" . $postfields["action"], $postfields, $data, $result, array( $params['Username'], $params['Password'] ) );
	return $result;
}

function awh_GetIP() {
	$ch = curl_init();
	curl_setopt( $ch, CURLOPT_URL, "http://www.whmcs.com/getip/" );
	curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
	$contents = curl_exec( $ch );
	curl_close( $ch );
	return $contents;
}

function awh_GetTldPricing(array $params) {

	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "gettlds";
	$apiresults = awh_SendCommand($postfields);
	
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
}

function awh_GetEPPCode($params){

	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "domainrequestepp";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$result = awh_SendCommand($postfields);

	if ( $result['result'] == "error" ) {
		return array( "error" => $result['message'] );
	}

	if ( $result["eppcode"] == '') {
		return ['success' => 'success'];
	} else {
		return ['eppcode' =>  $result["eppcode"] ];
	}

	$values['error'] = $error;
	return $values;

}

function registrarmodule_GetRegistrarLock($params){

	if (!$params['Username']) {
		return array( "error" => "Missing username. Please navigate to Setup > Domain Registrars to configure." );
	}

	if (!$params['Password']) {
		return array( "error" => "Missing password. Please navigate to Setup > Domain Registrars to configure." );
	}

	$postfields = array();
	$postfields['responsetype'] = "json";
	$postfields['username'] = $params['Username'];
	$postfields['password'] = $params['Password'];
	$postfields['action'] = "domaingetlockingstatus";
	$postfields['domain'] = $params['original']['sld'] . "." . $params['tld'];
	$result = awh_SendCommand($postfields);

	if ( $result['lockstatus'] == 'locked') {
		return 'locked';
	} else {
		return 'unlocked';
	}

}

?>
