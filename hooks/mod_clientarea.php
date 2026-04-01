<?php

use WHMCS\Module\Registrar\awh\Module;
use WHMCS\Application\Support\Facades\Lang;
use WHMCS\Module\Registrar;
use WHMCS\Database\Capsule;

const CONTACT_EXT_TYPES = ['LEGAL_PERSON', 'NATURAL_PERSON', 'UNKNOWN'];
const CONTACT_EXT_IDENTIFIER_TYPES = ['ID_CARD', 'PASSPORT_NUMBER', 'DRIVING_LICENSE', 'BIRTHDAY', 'RESIDENCE_PERMIT', 'TAX_IDENTIFIER', 'COMPANY_NUMBER', 'OTHER', 'UNKNOWN'];

add_hook('ClientAreaFooterOutput', 1, function ($vars) {

    if ( $vars['clientareaaction'] == "domaincontacts" && $vars['filename'] == "clientarea" && $vars['templatefile'] == "clientareadomaincontactinfo" ) {

        $whmcsDomain = Capsule::table('tbldomains')->find($vars['domainid']);

        if ($whmcsDomain->registrar == 'awh') {
// TODO: Check if .hu
            $registrar = new Registrar;
            $registrar->load('awh');

            $identityOptions = [];
            foreach (CONTACT_EXT_IDENTIFIER_TYPES as $identifierType) {
                $s = 'ContactIdentifierType.' . $identifierType;
                $identityOptions[$identifierType] = Lang::trans($s);
            }

            return processSingleTemplate($registrar->findTemplate('domaincontactspage.tpl'), [
                'identityOptions' => $identityOptions,
                'postData' => $_POST,
            ]);

        }

    }

});