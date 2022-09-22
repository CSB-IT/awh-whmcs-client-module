<?php
if (!defined("WHMCS"))
	die("This file cannot be accessed directly");

$additionaldomainfields[".hu"][] = array(
    "Name" => "owernerType",
    "LangVar" => "awh_legaltype",
    "Type" => "dropdown",
    "Options" => "Individual|{$_LANG['awh_legaltype_dropdown']['Individual']},Sole Trader|{$_LANG['awh_legaltype_dropdown']['Sole Trader']},Company|{$_LANG['awh_legaltype_dropdown']['Company']}",
    "Default" => "",
);
$additionaldomainfields['.hu'][] = [
    'Name' => 'VATNumber',
    "LangVar" => "awh_vatnumber",
    'Type' => 'text',
    'Size' => '30',
    'Default' => '',
    'Required' => [
        'owernerType' => [
            'Sole Trader',
            'Company',
        ],
    ],
];
$additionaldomainfields['.hu'][] = [
    'Name' => 'idNumber',
    "LangVar" => "awh_idnumber",
    'Type' => 'text',
    'Size' => '30',
    'Default' => '',
    'Required' => [
        'owernerType' => [
            "Individual",
        ],
    ],
];

$additionaldomainfields[".hu"][] = array(
    "Name" => "Agree to ISZT Terms",
    "LangVar" => "awh_iszt_terms",
    "Type" => "tickbox",
    "Description" => $_LANG['awh_iszt_terms_desc1'] . "<br />" . $_LANG['awh_iszt_terms_desc2'],
    "Required" => true,
);

$additionaldomainfields[".2000.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".agrar.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".bolt.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".co.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".edu.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".erotika.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".film.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".forum.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".gov.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".info.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".ingatlan.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".jogasz.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".konyvelo.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".lakas.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".media.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".org.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".priv.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".shop.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".suli.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".video.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".casino.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".city.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".erotica.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".games.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".hotel.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".news.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".reklam.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".sport.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".tm.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".tozsde.hu"] = $additionaldomainfields[".hu"];
$additionaldomainfields[".utazas.hu"] = $additionaldomainfields[".hu"];

// .AGENCY
// .AT
// .CENTER
// .CLOUD
// .COM

// .DE
$additionaldomainfields[".de"][] = array(
	"Name" => "Address Confirmation",
	"LangVar" => "detldaddressconfirm",
	"Type" => "tickbox",
	"Description" => "Please tick to confirm you have a valid German address",
);
$additionaldomainfields[".de"][] = array(
    "Name" => "Agree to DE Terms",
    "LangVar" => "deTLDTermsAgree",
    "Type" => "tickbox",
    "Description" => $_LANG['domains']['deTermsDescription1'] . "<br />" . $_LANG['domains']['deTermsDescription2'],
    "Required" => true,
);

// .EU
$additionaldomainfields[".eu"][] = array(
	"Name" => "noname",
	"LangVar" => "awh_rules",
	"Type" => "display",
	"Default" => $_LANG['awh_eu_info']
);

$additionaldomainfields[".eu"][] = array(
	"Name" => "noname2",
	"LangVar" => "awh_agreement",
	"Type" => "tickbox",
	"Required" => true,
	"Description"=> $_LANG['awh_agreement_rules']
);

// .INFO
// .IS
// .SHOP

// .FR
$additionaldomainfields[".fr"][] = array(
	"Name" => "noname",
	"LangVar" => "awh_rules",
	"Type" => "display",
	"Default" => $_LANG['awh_fr_info']
);

$additionaldomainfields[".fr"][] = array(
	"Name" => "noname2",
	"LangVar" => "awh_agreement",
	"Type" => "tickbox",
	"Required" => true,
	"Description"=> $_LANG['awh_agreement_rules']
);

$additionaldomainfields[".re"] = $additionaldomainfields[".fr"];
$additionaldomainfields[".pm"] = $additionaldomainfields[".fr"];
$additionaldomainfields[".tf"] = $additionaldomainfields[".fr"];
$additionaldomainfields[".wf"] = $additionaldomainfields[".fr"];
$additionaldomainfields[".yt"] = $additionaldomainfields[".fr"];

// .RO

$additionaldomainfields[".ro"][] = array(
	"Name" => "noname",
	"LangVar" => "awh_info",
	"Type" => "display",
	"Default" => $_LANG['awh_ro_info']
);

$additionaldomainfields[".ro"][] = array(
	"Name" => "companyNumber",
	"LangVar" => "awh_companynumber",
	"Type" => "text",
	"Size" => "30",
	"Default" => "",
	"Required" => false,
	"Description" => "(J40/11029/1999)"
);
$additionaldomainfields[".ro"][] = array(
	"Name" => "vatNumber",
	"LangVar" => "awh_vatnumber",
	"Type" => "text",
	"Size" => "30",
	"Default" => "",
	"Required" => false
);

$additionaldomainfields[".ro"][] = array(
	"Name" => "idNumber",
	"LangVar" => "awh_idnumber",
	"Type" => "text",
	"Size" => "30",
	"Default" => "",
	"Required" => false,
);

$additionaldomainfields['.arts.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.co.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.com.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.firm.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.info.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.nom.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.nt.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.org.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.rec.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.ro.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.store.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.tm.ro'] = $additionaldomainfields['.ro'];
$additionaldomainfields['.www.ro'] = $additionaldomainfields['.ro'];

// .UK
$additionaldomainfields[".uk"][] = array(
	"Name" => "noname",
	"LangVar" => "awh_info",
	"Type" => "display",
	"Default" => $_LANG['awh_uk_info']
);

$additionaldomainfields[".uk"][] = array(
	"Name" => "noname2",
	"LangVar" => "awh_rules",
	"Type" => "display",
	"Default" => $_LANG['awh_uk_rights']
);

$additionaldomainfields[".uk"][] = array(
	"Name" => "UK_CATEGORY",
	"LangVar" => "awh_uk_type",
	"Type" => "dropdown",
	"Options" => ",{$_LANG['awh_uk_type_dropdown']['LTD']} (LTD),{$_LANG['awh_uk_type_dropdown']['PLC']} (PLC),{$_LANG['awh_uk_type_dropdown']['PTNR']} (PTNR),{$_LANG['awh_uk_type_dropdown']['STRA']} (STRA),{$_LANG['awh_uk_type_dropdown']['LLP']} (LLP),{$_LANG['awh_uk_type_dropdown']['IP']} (IP),{$_LANG['awh_uk_type_dropdown']['SCH']} (SCH),{$_LANG['awh_uk_type_dropdown']['RCHAR']} (RCHAR),{$_LANG['awh_uk_type_dropdown']['GOV']} (GOV),{$_LANG['awh_uk_type_dropdown']['CRC']} (CRC),{$_LANG['awh_uk_type_dropdown']['STAT']} (STAT),{$_LANG['awh_uk_type_dropdown']['OTHER']} (OTHER)",
	"Default" => "",
	"Required" => false
);

$additionaldomainfields[".uk"][] = array(
	"Name" => "companyNumber",
	"LangVar" => "awh_companynumber",
	"Type" => "text",
	"Size" => "20",
	"Default" => "",
	"Required" => false
);

// .CO.UK

$additionaldomainfields[".co.uk"][] = array(
	"Name" => "noname",
	"LangVar" => "awh_info",
	"Type" => "display",
	"Default" => $_LANG['awh_uk_info']
);

$additionaldomainfields[".co.uk"][] = array(
	"Name" => "UK_CATEGORY",
	"LangVar" => "awh_uk_type",
	"Type" => "dropdown",
	"Options" => ",{$_LANG['awh_uk_type_dropdown']['LTD']} (LTD),{$_LANG['awh_uk_type_dropdown']['PLC']} (PLC),{$_LANG['awh_uk_type_dropdown']['PTNR']} (PTNR),{$_LANG['awh_uk_type_dropdown']['STRA']} (STRA),{$_LANG['awh_uk_type_dropdown']['LLP']} (LLP),{$_LANG['awh_uk_type_dropdown']['IP']} (IP),{$_LANG['awh_uk_type_dropdown']['SCH']} (SCH),{$_LANG['awh_uk_type_dropdown']['RCHAR']} (RCHAR),{$_LANG['awh_uk_type_dropdown']['GOV']} (GOV),{$_LANG['awh_uk_type_dropdown']['CRC']} (CRC),{$_LANG['awh_uk_type_dropdown']['STAT']} (STAT),{$_LANG['awh_uk_type_dropdown']['OTHER']} (OTHER)",
	"Default" => "",
	"Required" => false
);

$additionaldomainfields[".co.uk"][] = array(
	"Name" => "companyNumber",
	"LangVar" => "awh_companynumber",
	"Type" => "text",
	"Size" => "20",
	"Default" => "",
	"Required" => false
);

$additionaldomainfields[".net.uk"] = $additionaldomainfields[".co.uk"];
$additionaldomainfields[".org.uk"] = $additionaldomainfields[".co.uk"];
$additionaldomainfields[".me.uk"] = $additionaldomainfields[".co.uk"];
$additionaldomainfields[".plc.uk"] = $additionaldomainfields[".co.uk"];
$additionaldomainfields[".ltd.uk"] = $additionaldomainfields[".co.uk"];

// .SK
$additionaldomainfields[".sk"][] = array(
	"Name" => "noname",
	"LangVar" => "awh_rules",
	"Type" => "display",
	"Default" => $_LANG['awh_sk_info']
);

$additionaldomainfields[".sk"][] = array(
	"Name" => "companyNumber",
	"LangVar" => "awh_companynumber",
	"Type" => "text",
	"Size" => "20",
	"Default" => "",
	"Required" => false
);

$additionaldomainfields[".sk"][] = array(
	"Name" => "noname2",
	"LangVar" => "awh_agreement",
	"Type" => "tickbox",
	"Required" => true,
	"Description"=> $_LANG['awh_agreement_rules']
);


?>
