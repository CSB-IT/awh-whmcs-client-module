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

$additionaldomainfields['.hu'][] = [
	'Name' => 'factoryType',
	'LangVar' => 'awh_ftype',
	'Type' => 'dropdown',
	'Options' => "1f|{$_LANG['awh_1f']}",
	'Default' => "1f",
];

$additionaldomainfields[".hu"][] = array(
    "Name" => "Agree to ISZT Terms",
    "LangVar" => "awh_iszt_terms",
    "Type" => "tickbox",
    "Description" => $_LANG['awh_iszt_terms_desc1'],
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

// The other TLDs. Generated on the AWH side: the order passes these fields
// on unchanged, so do not edit their names, values or conditions by hand.

// .AL
$additionaldomainfields['.al'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_al_infos'],
];
$additionaldomainfields['.al'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_al_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_al_registrant_ind'] . ',ORG_AL|' . $_LANG['awh_tld_al_registrant_org_al'] . ',ORG_EU|' . $_LANG['awh_tld_al_registrant_org_eu'] . ',ORG_OTHER|' . $_LANG['awh_tld_al_registrant_org_other'],
	'Required' => true,
];
$additionaldomainfields['.al'][] = [
	'Name' => 'AL_COMPANY_NMBR',
	'LangVar' => 'awh_tld_al_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_al_companynumber_description'],
	'Required' => ['registrant' => ['ORG_EU', 'ORG_OTHER']],
];
$additionaldomainfields['.al'][] = [
	'Name' => 'AL_VAT_NMBR',
	'LangVar' => 'awh_tld_al_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_al_vatnumber_description'],
	'Required' => ['registrant' => ['ORG_AL', 'ORG_EU']],
];
$additionaldomainfields['.al'][] = [
	'Name' => 'AL_ID_CARD_NMBR',
	'LangVar' => 'awh_tld_al_idcardnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_al_id_description'],
];
$additionaldomainfields['.al'][] = [
	'Name' => 'AL_PASSPORT_NMBR',
	'LangVar' => 'awh_tld_al_passportnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_al_id_description'],
];

// .AU
$additionaldomainfields['.au'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_au_rules'],
];
$additionaldomainfields['.au'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_au_infos'],
];
$additionaldomainfields['.au'][] = [
	'Name' => 'AU_ELIGIBILITY_TYPE|DOM',
	'LangVar' => 'awh_tld_au_el_type',
	'Type' => 'dropdown',
	'Options' => 'Individual|' . $_LANG['awh_tld_au_el_type_dropdown_ind'] . ',Company|' . $_LANG['awh_tld_au_el_type_dropdown_co'] . ',Registered Business|' . $_LANG['awh_tld_au_el_type_dropdown_rb'] . ',Sole Trader|' . $_LANG['awh_tld_au_el_type_dropdown_st'] . ',Trademark Owner|' . $_LANG['awh_tld_au_el_type_dropdown_tm'],
	'Required' => true,
];
$additionaldomainfields['.au'][] = [
	'Name' => 'AU_REGISTRANT_ID_TYPE|DOM',
	'LangVar' => 'awh_tld_au_id_type',
	'Type' => 'dropdown',
	'Options' => 'PIN|' . $_LANG['awh_tld_au_id_type_dropdown_ind'] . ',ACN|' . $_LANG['awh_tld_au_id_type_dropdown_acn'] . ',ABN|' . $_LANG['awh_tld_au_id_type_dropdown_abn'] . ',Trademark|' . $_LANG['awh_tld_au_id_type_dropdown_tm'],
	'Required' => true,
];
$additionaldomainfields['.au'][] = [
	'Name' => 'AU_REGISTRANT_ID_NUMBER|DOM',
	'LangVar' => 'awh_tld_au_id',
	'Type' => 'text',
	'Size' => '30',
];
$additionaldomainfields['.au'][] = [
	'Name' => 'AU_TRADEMARK_NAME|DOM',
	'LangVar' => 'awh_tld_au_tm_name',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_au_tm_name_desc'],
];

// .AX
$additionaldomainfields['.ax'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ax_infos'],
];
$additionaldomainfields['.ax'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_al_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_ax_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_ax_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.ax'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_ax_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ax_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.ax'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_ax_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ax_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .BERLIN
$additionaldomainfields['.berlin'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_germany_berlin_rules'],
];
$additionaldomainfields['.berlin'][] = [
	'Name' => 'agreement',
	'LangVar' => 'awh_tld_agreement',
	'Type' => 'tickbox',
	'Description' => $_LANG['awh_tld_agreement_rules'],
	'Required' => true,
];

// .BG
$additionaldomainfields['.bg'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_bg_rules'],
];
$additionaldomainfields['.bg'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_bg_infos'],
];
$additionaldomainfields['.bg'][] = [
	'Name' => 'companyName',
	'LangVar' => 'awh_tld_bg_companyname',
	'Type' => 'text',
	'Size' => '30',
	'Required' => true,
];
$additionaldomainfields['.bg'][] = [
	'Name' => 'vatNumber',
	'LangVar' => 'awh_tld_bg_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Required' => true,
];
$additionaldomainfields['.bg'][] = [
	'Name' => 'BG_LEGAL_REP_FIRSTNAME',
	'LangVar' => 'awh_tld_bg_firstname',
	'Type' => 'text',
	'Size' => '30',
	'Required' => true,
];
$additionaldomainfields['.bg'][] = [
	'Name' => 'BG_LEGAL_REP_LASTNAME',
	'LangVar' => 'awh_tld_bg_lastname',
	'Type' => 'text',
	'Size' => '30',
	'Required' => true,
];

// .BY
$additionaldomainfields['.by'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_by_infos'],
];
$additionaldomainfields['.by'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_by_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_by_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_by_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.by'][] = [
	'Name' => 'BY_PASSPORT_NMBR',
	'LangVar' => 'awh_tld_by_passportnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_by_passportnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.by'][] = [
	'Name' => 'BY_PASSPORT_ORG',
	'LangVar' => 'awh_tld_by_passportissuer',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_by_passportissuer_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.by'][] = [
	'Name' => 'BY_PASSPORT_DATE',
	'LangVar' => 'awh_tld_by_passportdate',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_by_passportdate_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.by'][] = [
	'Name' => 'BY_PASSPORT_PERSONAL_NMBR',
	'LangVar' => 'awh_tld_by_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_by_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.by'][] = [
	'Name' => 'BY_STATE_EIN',
	'LangVar' => 'awh_tld_by_state_ein',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_by_state_ein_desc'],
];

// .CA
$additionaldomainfields['.ca'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ca_rules'],
];
$additionaldomainfields['.ca'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ca_infos'],
];
$additionaldomainfields['.ca'][] = [
	'Name' => 'CA_LEGAL_TYPE',
	'LangVar' => 'awh_tld_ca_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'CCO|' . $_LANG['awh_tld_ca_registrant_CCO'] . ',CCT|' . $_LANG['awh_tld_ca_registrant_CCT'] . ',RES|' . $_LANG['awh_tld_ca_registrant_RES'] . ',GOV|' . $_LANG['awh_tld_ca_registrant_GOV'] . ',EDU|' . $_LANG['awh_tld_ca_registrant_EDU'] . ',ASS|' . $_LANG['awh_tld_ca_registrant_ASS'] . ',HOP|' . $_LANG['awh_tld_ca_registrant_HOP'] . ',PRT|' . $_LANG['awh_tld_ca_registrant_PRT'] . ',TDM|' . $_LANG['awh_tld_ca_registrant_TDM'] . ',TRD|' . $_LANG['awh_tld_ca_registrant_TRD'] . ',PLT|' . $_LANG['awh_tld_ca_registrant_PLT'] . ',LAM|' . $_LANG['awh_tld_ca_registrant_LAM'] . ',LGR|' . $_LANG['awh_tld_ca_registrant_LGR'] . ',ABO|' . $_LANG['awh_tld_ca_registrant_ABO'] . ',OMK|' . $_LANG['awh_tld_ca_registrant_OMK'] . ',TRS|' . $_LANG['awh_tld_ca_registrant_TRS'],
	'Required' => true,
];

// .CL
$additionaldomainfields['.cl'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_cl_infos'],
];
$additionaldomainfields['.cl'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_cl_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_cl_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_cl_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.cl'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_cl_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_cl_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.cl'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_cl_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_cl_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .CY
$additionaldomainfields['.cy'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_cy_infos'],
];
$additionaldomainfields['.cy'][] = [
	'Name' => 'notices',
	'LangVar' => 'awh_tld_caution',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_cy_notices'],
];
$additionaldomainfields['.cy'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_cy_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_cy_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_cy_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.cy'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_cy_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_cy_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.cy'][] = [
	'Name' => 'birthDate',
	'LangVar' => 'awh_tld_cy_birthdate',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_cy_birthdate_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.cy'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_cy_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_cy_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .DK
$additionaldomainfields['.dk'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_dk_infos'],
];
$additionaldomainfields['.dk'][] = [
	'Name' => 'DK_REGISTRAR_MODE|DOM',
	'LangVar' => 'awh_tld_agreement',
	'Type' => 'tickbox',
	'Description' => $_LANG['awh_tld_agreement_rules3'],
	'Required' => true,
];

// .EE
$additionaldomainfields['.ee'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ee_infos'],
];
$additionaldomainfields['.ee'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_ee_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_ee_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_ee_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.ee'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_ee_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ee_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.ee'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_ee_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ee_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .ES
$additionaldomainfields['.es'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_es_infos'],
];
$additionaldomainfields['.es'][] = [
	'Name' => 'ES_TIPO',
	'LangVar' => 'awh_tld_es_registrant_type',
	'Type' => 'dropdown',
	'Options' => '0|' . $_LANG['awh_tld_es_registrant_foreign'] . ',1|' . $_LANG['awh_tld_es_registrant_es'] . ',3|' . $_LANG['awh_tld_es_registrant_ind_es'],
	'Required' => true,
];
$additionaldomainfields['.es'][] = [
	'Name' => 'ES_OTHER',
	'LangVar' => 'awh_tld_es_for',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_es_for_desc'],
	'Required' => ['ES_TIPO' => ['0']],
];
$additionaldomainfields['.es'][] = [
	'Name' => 'ES_NIF',
	'LangVar' => 'awh_tld_es_nif',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_es_nif_desc'],
	'Required' => ['ES_TIPO' => ['1']],
];
$additionaldomainfields['.es'][] = [
	'Name' => 'ES_NIE',
	'LangVar' => 'awh_tld_es_nie',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_es_nie_desc'],
	'Required' => ['ES_TIPO' => ['3']],
];

// .EU
$additionaldomainfields['.eu'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_eu_rules'],
];
$additionaldomainfields['.eu'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_eu_infos'],
];
$additionaldomainfields['.eu'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_eu_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'RESIDENT|' . $_LANG['awh_tld_eu_registrant_resident'] . ',CITIZEN|' . $_LANG['awh_tld_eu_registrant_citizen'],
	'Required' => true,
];
$additionaldomainfields['.eu'][] = [
	'Name' => 'EU_CITIZENSHIP',
	'LangVar' => 'awh_tld_eu_citizenship',
	'Type' => 'dropdown',
	'Options' => ',' . 'AT|' . $_LANG['awh_tld_eu_country_AT'] . ',BE|' . $_LANG['awh_tld_eu_country_BE'] . ',BG|' . $_LANG['awh_tld_eu_country_BG'] . ',CY|' . $_LANG['awh_tld_eu_country_CY'] . ',CZ|' . $_LANG['awh_tld_eu_country_CZ'] . ',DE|' . $_LANG['awh_tld_eu_country_DE'] . ',DK|' . $_LANG['awh_tld_eu_country_DK'] . ',EE|' . $_LANG['awh_tld_eu_country_EE'] . ',ES|' . $_LANG['awh_tld_eu_country_ES'] . ',FI|' . $_LANG['awh_tld_eu_country_FI'] . ',FR|' . $_LANG['awh_tld_eu_country_FR'] . ',GR|' . $_LANG['awh_tld_eu_country_GR'] . ',HR|' . $_LANG['awh_tld_eu_country_HR'] . ',HU|' . $_LANG['awh_tld_eu_country_HU'] . ',IE|' . $_LANG['awh_tld_eu_country_IE'] . ',IT|' . $_LANG['awh_tld_eu_country_IT'] . ',LT|' . $_LANG['awh_tld_eu_country_LT'] . ',LU|' . $_LANG['awh_tld_eu_country_LU'] . ',LV|' . $_LANG['awh_tld_eu_country_LV'] . ',MT|' . $_LANG['awh_tld_eu_country_MT'] . ',NL|' . $_LANG['awh_tld_eu_country_NL'] . ',PL|' . $_LANG['awh_tld_eu_country_PL'] . ',PT|' . $_LANG['awh_tld_eu_country_PT'] . ',RO|' . $_LANG['awh_tld_eu_country_RO'] . ',SE|' . $_LANG['awh_tld_eu_country_SE'] . ',SI|' . $_LANG['awh_tld_eu_country_SI'] . ',SK|' . $_LANG['awh_tld_eu_country_SK'],
	'Description' => $_LANG['awh_tld_eu_citizenship_desc'],
	'Required' => ['registrant' => ['CITIZEN']],
];

// .FI
$additionaldomainfields['.fi'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_fi_infos'],
];
$additionaldomainfields['.fi'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_fi_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'ORG|' . $_LANG['awh_tld_fi_registrant_org'] . ',IND_FI|' . $_LANG['awh_tld_fi_registrant_ind_fi'] . ',IND|' . $_LANG['awh_tld_fi_registrant_ind'],
	'Required' => true,
];
$additionaldomainfields['.fi'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_fi_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_fi_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];
$additionaldomainfields['.fi'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_fi_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_fi_idnumber_desc'],
	'Required' => ['registrant' => ['IND_FI']],
];
$additionaldomainfields['.fi'][] = [
	'Name' => 'birthDate',
	'LangVar' => 'awh_tld_fi_birthdate',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_fi_birthdate_desc'],
	'Required' => ['registrant' => ['IND']],
];

// .FR, .PM, .RE, .TF, .WF, .YT
$additionaldomainfields['.fr'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_fr_rules'],
];
$additionaldomainfields['.fr'][] = [
	'Name' => 'agreement',
	'LangVar' => 'awh_tld_agreement',
	'Type' => 'tickbox',
	'Description' => $_LANG['awh_tld_agreement_rules'],
	'Required' => true,
];
$additionaldomainfields['.pm'] = $additionaldomainfields['.fr'];
$additionaldomainfields['.re'] = $additionaldomainfields['.fr'];
$additionaldomainfields['.tf'] = $additionaldomainfields['.fr'];
$additionaldomainfields['.wf'] = $additionaldomainfields['.fr'];
$additionaldomainfields['.yt'] = $additionaldomainfields['.fr'];

// .IE
$additionaldomainfields['.ie'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ie_rules'],
];
$additionaldomainfields['.ie'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ie_infos'],
];
$additionaldomainfields['.ie'][] = [
	'Name' => 'vatNumber',
	'LangVar' => 'awh_tld_ie_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ie_vatnumber_desc'],
];
$additionaldomainfields['.ie'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_ie_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ie_companynumber_desc'],
];
$additionaldomainfields['.ie'][] = [
	'Name' => 'tmName',
	'LangVar' => 'awh_tld_ie_tmname',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ie_tm_desc'],
];
$additionaldomainfields['.ie'][] = [
	'Name' => 'tmNumber',
	'LangVar' => 'awh_tld_ie_tmnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ie_tm_desc'],
];

// .IS
$additionaldomainfields['.is'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_is_infos'],
];
$additionaldomainfields['.is'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_is_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_is_companynumber_desc'],
];
$additionaldomainfields['.is'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_is_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_is_idnumber_desc'],
];

// .IT
$additionaldomainfields['.it'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_it_rules'],
];
$additionaldomainfields['.it'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_it_infos'],
];
$additionaldomainfields['.it'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_it_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'ORG|' . $_LANG['awh_tld_it_registrant_org'] . ',IND|' . $_LANG['awh_tld_it_registrant_ind'],
	'Required' => true,
];
$additionaldomainfields['.it'][] = [
	'Name' => 'vatNumber',
	'LangVar' => 'awh_tld_it_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_it_vatnumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];
$additionaldomainfields['.it'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_it_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_it_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];

// .JP
$additionaldomainfields['.jp'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_jp_rules'],
];
$additionaldomainfields['.jp'][] = [
	'Name' => 'agreement',
	'LangVar' => 'awh_tld_agreement',
	'Type' => 'tickbox',
	'Description' => $_LANG['awh_tld_agreement_rules'],
	'Required' => true,
];

// .LT
$additionaldomainfields['.lt'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_lt_infos'],
];
$additionaldomainfields['.lt'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_lt_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_lt_companynumber_desc'],
];

// .LV
$additionaldomainfields['.lv'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_lv_infos'],
];
$additionaldomainfields['.lv'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_lv_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_lv_companynumber_desc'],
];
$additionaldomainfields['.lv'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_lv_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_lv_idnumber_desc'],
];

// .MA
$additionaldomainfields['.ma'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ma_rules'],
];
$additionaldomainfields['.ma'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ma_infos'],
];
$additionaldomainfields['.ma'][] = [
	'Name' => 'agreement',
	'LangVar' => 'awh_tld_agreement',
	'Type' => 'tickbox',
	'Description' => $_LANG['awh_tld_agreement_rules'],
	'Required' => true,
];
$additionaldomainfields['.ma'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_ma_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_ma_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_ma_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.ma'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_ma_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ma_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.ma'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_ma_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ma_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .MC
$additionaldomainfields['.mc'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_mc_rules'],
];
$additionaldomainfields['.mc'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_mc_infos'],
];
$additionaldomainfields['.mc'][] = [
	'Name' => 'notices',
	'LangVar' => 'awh_tld_caution',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_mc_caution'],
];
$additionaldomainfields['.mc'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_mc_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_mc_registrant_org'] . ',ORG|' . $_LANG['awh_tld_mc_registrant_tm'],
	'Required' => true,
];
$additionaldomainfields['.mc'][] = [
	'Name' => 'companyName',
	'LangVar' => 'awh_tld_mc_companyname',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_mc_org_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.mc'][] = [
	'Name' => 'MC_RCI_NUMBER',
	'LangVar' => 'awh_tld_mc_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_mc_org_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.mc'][] = [
	'Name' => 'MC_TRADEMARK_NAME|DOM',
	'LangVar' => 'awh_tld_mc_tmname',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_mc_tm_desc'],
	'Required' => ['registrant' => ['ORG']],
];
$additionaldomainfields['.mc'][] = [
	'Name' => 'MC_TRADEMARK_NUMBER|DOM',
	'LangVar' => 'awh_tld_mc_tmnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_mc_tm_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .MD
$additionaldomainfields['.md'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_md_infos'],
];
$additionaldomainfields['.md'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_md_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_md_registrant_ind'] . ',ORG_MD|' . $_LANG['awh_tld_md_registrant_org_md'] . ',ORG_EU|' . $_LANG['awh_tld_md_registrant_org_eu'] . ',ORG_FOR|' . $_LANG['awh_tld_md_registrant_org_for'],
	'Required' => true,
];
$additionaldomainfields['.md'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_md_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_md_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.md'][] = [
	'Name' => 'MD_TAX_CODE',
	'LangVar' => 'awh_tld_md_tax_code',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_md_tax_code_desc'],
	'Required' => ['registrant' => ['ORG_MD']],
];
$additionaldomainfields['.md'][] = [
	'Name' => 'MD_BANK_CODE',
	'LangVar' => 'awh_tld_md_bank_code',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_md_bank_code_desc'],
	'Required' => ['registrant' => ['ORG_MD']],
];
$additionaldomainfields['.md'][] = [
	'Name' => 'MD_BANK_NAME',
	'LangVar' => 'awh_tld_md_bank_name',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_md_bank_name_desc'],
	'Required' => ['registrant' => ['ORG_MD']],
];
$additionaldomainfields['.md'][] = [
	'Name' => 'MD_IBAN_CODE',
	'LangVar' => 'awh_tld_md_iban_code',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_md_iban_code_desc'],
	'Required' => ['registrant' => ['ORG_MD']],
];
$additionaldomainfields['.md'][] = [
	'Name' => 'MD_VAT_PAYER',
	'LangVar' => 'awh_tld_md_vatpayer',
	'Type' => 'dropdown',
	'Options' => ',' . 'YES|' . $_LANG['awh_tld_md_vatpayer_yes'] . ',NO|' . $_LANG['awh_tld_md_vatpayer_no'],
	'Description' => $_LANG['awh_tld_md_vatpayer_desc'],
	'Required' => ['registrant' => ['ORG_MD']],
];
$additionaldomainfields['.md'][] = [
	'Name' => 'vatNumber',
	'LangVar' => 'awh_tld_md_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_md_vatnumber_desc'],
	'Required' => ['registrant' => ['ORG_EU'], 'MD_VAT_PAYER' => ['YES']],
];
$additionaldomainfields['.md'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_md_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_md_companynumber_desc'],
	'Required' => ['registrant' => ['ORG_FOR']],
];

// .MK
$additionaldomainfields['.mk'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_mk_infos'],
];
$additionaldomainfields['.mk'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_mk_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_mk_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_mk_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.mk'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_mk_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_mk_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.mk'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_mk_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_mk_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .NO
$additionaldomainfields['.no'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_no_rules'],
];
$additionaldomainfields['.no'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_no_infos'],
];
$additionaldomainfields['.no'][] = [
	'Name' => 'notices',
	'LangVar' => 'awh_tld_caution',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_no_notices'],
];
$additionaldomainfields['.no'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_no_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'ORG|' . $_LANG['awh_tld_no_registrant_org'] . ',IND|' . $_LANG['awh_tld_no_registrant_ind'],
	'Required' => true,
];
$additionaldomainfields['.no'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_no_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_no_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];
$additionaldomainfields['.no'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_no_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_no_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];

// .NRW
$additionaldomainfields['.nrw'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_germany_nrw_rules'],
];
$additionaldomainfields['.nrw'][] = [
	'Name' => 'agreement',
	'LangVar' => 'awh_tld_agreement',
	'Type' => 'tickbox',
	'Description' => $_LANG['awh_tld_agreement_rules'],
	'Required' => true,
];

// .NU
$additionaldomainfields['.nu'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_nu_infos'],
];
$additionaldomainfields['.nu'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_nu_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_nu_registrant_ind'] . ',ORG_EU|' . $_LANG['awh_tld_nu_registrant_org_eu'] . ',ORG|' . $_LANG['awh_tld_nu_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.nu'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_nu_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_nu_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.nu'][] = [
	'Name' => 'vatNumber',
	'LangVar' => 'awh_tld_nu_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_nu_vatnumber_desc'],
	'Required' => ['registrant' => ['ORG_EU']],
];
$additionaldomainfields['.nu'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_nu_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_nu_companynumber_desc'],
	'Required' => ['registrant' => ['ORG_EU', 'ORG']],
];

// .PE
$additionaldomainfields['.pe'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_pe_infos'],
];
$additionaldomainfields['.pe'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_pe_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_pe_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_pe_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.pe'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_pe_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_pe_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.pe'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_pe_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_pe_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .PT
$additionaldomainfields['.pt'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_pt_infos'],
];
$additionaldomainfields['.pt'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_pt_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_pt_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_pt_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.pt'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_pt_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_pt_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.pt'][] = [
	'Name' => 'vatNumber',
	'LangVar' => 'awh_tld_pt_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_pt_companynumber_desc'],
];
$additionaldomainfields['.pt'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_pt_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_pt_companynumber_desc'],
];

// .RO
$additionaldomainfields['.ro'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ro_infos'],
];
$additionaldomainfields['.ro'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_ro_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ro_companynumber_desc'],
];
$additionaldomainfields['.ro'][] = [
	'Name' => 'companyName',
	'LangVar' => 'awh_tld_companyname',
	'Type' => 'text',
	'Size' => '30',
];
$additionaldomainfields['.ro'][] = [
	'Name' => 'vatNumber',
	'LangVar' => 'awh_tld_ro_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ro_vatnumber_desc'],
];
$additionaldomainfields['.ro'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_ro_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ro_idnumber_desc'],
];

// .RS
$additionaldomainfields['.rs'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_rs_infos'],
];
$additionaldomainfields['.rs'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_rs_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_rs_companynumber_desc'],
];

// .RU
$additionaldomainfields['.ru'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ru_infos'],
];
$additionaldomainfields['.ru'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_ru_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_ru_registrant_ind'] . ',ORG_RU|' . $_LANG['awh_tld_ru_registrant_org_ru'] . ',ORG_OTHER|' . $_LANG['awh_tld_ru_registrant_org_other'],
	'Required' => true,
];
$additionaldomainfields['.ru'][] = [
	'Name' => 'RU_TIN',
	'LangVar' => 'awh_tld_ru_tin',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ru_tin_desc'],
	'Required' => ['registrant' => ['ORG_RU']],
];
$additionaldomainfields['.ru'][] = [
	'Name' => 'RU_KPP',
	'LangVar' => 'awh_tld_ru_kpp',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ru_kpp_desc'],
	'Required' => ['registrant' => ['ORG_RU']],
];
$additionaldomainfields['.ru'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_ru_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ru_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.ru'][] = [
	'Name' => 'birthDate',
	'LangVar' => 'awh_tld_ru_birthdate',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_ru_birthdate_desc'],
	'Required' => ['registrant' => ['IND']],
];

// .SE
$additionaldomainfields['.se'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_se_infos'],
];
$additionaldomainfields['.se'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_se_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_se_registrant_ind'] . ',ORG_EU|' . $_LANG['awh_tld_se_registrant_org_eu'] . ',ORG|' . $_LANG['awh_tld_se_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.se'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_se_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_se_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.se'][] = [
	'Name' => 'vatNumber',
	'LangVar' => 'awh_tld_se_vatnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_se_vatnumber_desc'],
	'Required' => ['registrant' => ['ORG_EU']],
];
$additionaldomainfields['.se'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_se_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_se_companynumber_desc'],
	'Required' => ['registrant' => ['ORG_EU', 'ORG']],
];

// .TN
$additionaldomainfields['.tn'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_tn_rules'],
];
$additionaldomainfields['.tn'][] = [
	'Name' => 'agreement',
	'LangVar' => 'awh_tld_agreement',
	'Type' => 'tickbox',
	'Description' => $_LANG['awh_tld_agreement_rules'],
	'Required' => true,
];

// .TR
$additionaldomainfields['.tr'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_tr_infos'],
];
$additionaldomainfields['.tr'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_tr_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_tr_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_tr_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.tr'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_tr_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_tr_idnumber_desc'],
	'Required' => ['registrant' => ['IND']],
];
$additionaldomainfields['.tr'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_tr_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_tr_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .TW
$additionaldomainfields['.tw'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_tw_infos'],
];
$additionaldomainfields['.tw'][] = [
	'Name' => 'registrant',
	'LangVar' => 'awh_tld_tw_registrant_type',
	'Type' => 'dropdown',
	'Options' => 'IND|' . $_LANG['awh_tld_tw_registrant_ind'] . ',ORG|' . $_LANG['awh_tld_tw_registrant_org'],
	'Required' => true,
];
$additionaldomainfields['.tw'][] = [
	'Name' => 'idNumber',
	'LangVar' => 'awh_tld_tw_idnumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_tw_idnumber_desc'],
	'Required' => true,
];
$additionaldomainfields['.tw'][] = [
	'Name' => 'birthDate',
	'LangVar' => 'awh_tld_tw_birthdate',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_tw_birthdate_desc'],
];
$additionaldomainfields['.tw'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_tw_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_tw_companynumber_desc'],
	'Required' => ['registrant' => ['ORG']],
];

// .UA
$additionaldomainfields['.ua'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_ua_rules'],
];
$additionaldomainfields['.ua'][] = [
	'Name' => 'UA_TRADEMARK_NAME|DOM',
	'LangVar' => 'awh_tld_ua_tmname',
	'Type' => 'text',
	'Size' => '30',
	'Required' => true,
];
$additionaldomainfields['.ua'][] = [
	'Name' => 'UA_TRADEMARK_NUMBER|DOM',
	'LangVar' => 'awh_tld_ua_tmnumber',
	'Type' => 'text',
	'Size' => '30',
	'Required' => true,
];

// .UK, .CO.UK
$additionaldomainfields['.uk'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_uk_infos'],
];
$additionaldomainfields['.uk'][] = [
	'Name' => 'UK_CATEGORY',
	'LangVar' => 'awh_tld_uk_type',
	'Type' => 'dropdown',
	'Options' => ',' . 'LTD|' . $_LANG['awh_tld_uk_type_LTD'] . ',PLC|' . $_LANG['awh_tld_uk_type_PLC'] . ',PTNR|' . $_LANG['awh_tld_uk_type_PTNR'] . ',STRA|' . $_LANG['awh_tld_uk_type_STRA'] . ',LLP|' . $_LANG['awh_tld_uk_type_LLP'] . ',IP|' . $_LANG['awh_tld_uk_type_IP'] . ',SCH|' . $_LANG['awh_tld_uk_type_SCH'] . ',RCHAR|' . $_LANG['awh_tld_uk_type_RCHAR'] . ',GOV|' . $_LANG['awh_tld_uk_type_GOV'] . ',CRC|' . $_LANG['awh_tld_uk_type_CRC'] . ',STAT|' . $_LANG['awh_tld_uk_type_STAT'] . ',OTHER|' . $_LANG['awh_tld_uk_type_OTHER'],
	'Description' => $_LANG['awh_tld_uk_type_desc'],
];
$additionaldomainfields['.uk'][] = [
	'Name' => 'companyNumber',
	'LangVar' => 'awh_tld_uk_companynumber',
	'Type' => 'text',
	'Size' => '30',
	'Description' => $_LANG['awh_tld_uk_type_desc'],
];
$additionaldomainfields['.co.uk'] = $additionaldomainfields['.uk'];

// .US
$additionaldomainfields['.us'][] = [
	'Name' => 'rules',
	'LangVar' => 'awh_tld_rules',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_us_rules'],
];
$additionaldomainfields['.us'][] = [
	'Name' => 'infos',
	'LangVar' => 'awh_tld_infos',
	'Type' => 'display',
	'Default' => $_LANG['awh_tld_us_infos'],
];
$additionaldomainfields['.us'][] = [
	'Name' => 'US_APP_PURPOSE|DOM',
	'LangVar' => 'awh_tld_us_purpose',
	'Type' => 'dropdown',
	'Options' => 'P1|' . $_LANG['awh_tld_us_purpose_P1'] . ',P2|' . $_LANG['awh_tld_us_purpose_P2'] . ',P3|' . $_LANG['awh_tld_us_purpose_P3'] . ',P4|' . $_LANG['awh_tld_us_purpose_P4'] . ',P5|' . $_LANG['awh_tld_us_purpose_P5'],
	'Description' => $_LANG['awh_tld_us_purpose_desc'],
	'Required' => true,
];
$additionaldomainfields['.us'][] = [
	'Name' => 'US_CATEGORY',
	'LangVar' => 'awh_tld_us_category',
	'Type' => 'dropdown',
	'Options' => 'C11|' . $_LANG['awh_tld_us_category_C11'] . ',C12|' . $_LANG['awh_tld_us_category_C12'] . ',C21|' . $_LANG['awh_tld_us_category_C21'] . ',C31|' . $_LANG['awh_tld_us_category_C31'] . ',C32|' . $_LANG['awh_tld_us_category_C32'],
	'Description' => $_LANG['awh_tld_us_category_desc'],
	'Required' => true,
];

// .SK
$additionaldomainfields[".sk"][] = array(
	"Name" => "noname",
	"LangVar" => "awh_rules",
	"Type" => "display",
	"Default" => $_LANG['awh_sk_info']
);

$additionaldomainfields[".sk"][] = array(
	"Name" => "legalForm",
	"LangVar" => "awh_sk_legalform",
	"Type" => "dropdown",
	"Options" => "Individual|{$_LANG['awh_sk_legalform_dropdown']['Individual']},Company|{$_LANG['awh_sk_legalform_dropdown']['Company']}",
	"Default" => "Individual",
	"Required" => true
);

$additionaldomainfields[".sk"][] = array(
	"Name" => "corpIdent",
	"LangVar" => "awh_sk_corpident",
	"Type" => "text",
	"Size" => "32",
	"Default" => "",
	"Description" => $_LANG['awh_sk_corpident_desc'],
	"Required" => array("legalForm" => array("Company"))
);

$additionaldomainfields[".sk"][] = array(
	"Name" => "birthDate",
	"LangVar" => "awh_sk_birthdate",
	"Type" => "text",
	"Size" => "10",
	"Default" => "",
	"Description" => $_LANG['awh_sk_birthdate_desc'],
	"Required" => array("legalForm" => array("Individual"))
);

$additionaldomainfields[".sk"][] = array(
	"Name" => "noname2",
	"LangVar" => "awh_agreement",
	"Type" => "tickbox",
	"Required" => true,
	"Description"=> $_LANG['awh_agreement_rules']
);
