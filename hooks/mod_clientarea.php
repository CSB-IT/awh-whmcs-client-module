<?php

require_once __DIR__ . '/../lib/ApiClient.php';
require_once __DIR__ . '/../lib/HuregStatusCache.php';
require_once __DIR__ . '/../lib/HuDomain.php';
use WHMCS\Module\Registrar\Awh\ApiClient;
use WHMCS\Module\Registrar\Awh\ApiConnectionException;
use WHMCS\Module\Registrar\Awh\HuDomain;
use WHMCS\Module\Registrar\Awh\HuregStatusCache;

use WHMCS\Application\Support\Facades\Lang;
use WHMCS\Module\Registrar;
use WHMCS\Database\Capsule;
use WHMCS\Utility\Status;

const CONTACT_EXT_TYPES = ['LEGAL_PERSON', 'NATURAL_PERSON', 'UNKNOWN'];
const CONTACT_EXT_IDENTIFIER_TYPES = ['ID_CARD', 'PASSPORT_NUMBER', 'DRIVING_LICENSE', 'BIRTHDAY', 'RESIDENCE_PERMIT', 'TAX_IDENTIFIER', 'COMPANY_NUMBER', 'OTHER', 'UNKNOWN'];

add_hook('ClientAreaFooterOutput', 1, function ($vars) {

    if ( $vars['clientareaaction'] == "domaincontacts" && $vars['filename'] == "clientarea" && $vars['templatefile'] == "clientareadomaincontactinfo" ) {

        $whmcsDomain = Capsule::table('tbldomains')->find($vars['domainid']);

        // The extended contact fields only exist for .hu domains
        if ($whmcsDomain->registrar == 'awh' && HuDomain::isDomain($whmcsDomain->domain)) {
            $registrar = new Registrar;
            $registrar->load('awh');

            $identityOptions = [];
            foreach (CONTACT_EXT_IDENTIFIER_TYPES as $identifierType) {
                $s = 'ContactIdentifierType.' . $identifierType;
                $identityOptions[$identifierType] = Lang::trans($s);
            }

            return processSingleTemplate($registrar->findTemplate('domaincontactspage.tpl'), [
                'identityOptions' => $identityOptions,
            ]);

        }

    }

});

/**
 * Domain listában a státusz flagek között jelöljük, ha hiányos a domain
 */
add_hook('ClientAreaPageDomains', 1, function ($vars) {

    $api = null;
    $cacheTtl = 0;

    // The awh domains of the page in one query, keyed by ID
    $awhDomains = Capsule::table('tbldomains')
        ->whereIn('id', array_column($vars['domains'], 'id'))
        ->where('registrar', 'awh')
        ->pluck('domain', 'id')
        ->all();

    foreach ($vars['domains'] as $index => $domain) {

        if (in_array($domain['status'], [Status::ACTIVE, Status::PENDING_REGISTRATION, Status::PENDING_TRANSFER])) {

            $domainName = $awhDomains[$domain['id']] ?? null;

            if ($domainName !== null) {

                // Only check hureg status for .hu domains
                if (!HuDomain::isDomain($domainName)) {
                    continue;
                }

                try {
                    // Lazy-init: create API client once for all domains
                    if ($api === null) {
                        $registrar = new Registrar;
                        $registrar->load('awh');
                        $settings = $registrar->getSettings();
                        $api = new ApiClient($settings['ApiToken'], ($settings['TestMode'] ?? '') === 'on');
                        $cacheTtl = HuregStatusCache::ttlFromSettings($settings);
                    }

                    $result = HuregStatusCache::get($api, $domainName, $cacheTtl);

                    if ( HuDomain::flag($result, ['getDomainExtIsRequestedIncomplete', 'getDomainExtIsPendingTransferIncomplete']) ) {
                        $vars['domains'][$index]['statusClass'] .= ' incomplete';
                    } else if ( HuDomain::flag($result, ['getDomainExtIsDeprecated']) ) {
                        $vars['domains'][$index]['statusClass'] .= ' deprecated';
                    }
                } catch (ApiConnectionException $e) {
                    // Failures are not cached: without this, each domain would
                    // wait for its own timeout on every page view
                    logActivity('awh hook: ' . $e->getMessage());
                    break;
                } catch (\Throwable $e) {
                    logActivity('awh hook: ' . $e->getMessage());
                }
            }

        }
    }

    return $vars;

});

/** 
 * Deprecated domain esetében figyelmeztető szöveg
 */
add_hook('ClientAreaDomainDetailsOutput', 99, function ($vars) {

    $whmcsDomain = $vars['domain'];
    if ($whmcsDomain->registrar == 'awh' && HuDomain::isDomain($whmcsDomain->domain)) {

        try {
            $registrar = new Registrar;
            $registrar->load('awh');
            $settings = $registrar->getSettings();

            $api = new ApiClient($settings['ApiToken'], ($settings['TestMode'] ?? '') === 'on');
            $result = HuregStatusCache::get($api, $whmcsDomain->domain, HuregStatusCache::ttlFromSettings($settings));

            if ( HuDomain::flag($result, ['getDomainExtIsDeprecated']) ) {
                $msg = Lang::trans('awh_document_desc');
                return processSingleTemplate($registrar->findTemplate('alert.tpl'), [
                    'level' => 'warning',
                    'message' => $msg,
                ]);
            }
        } catch (\Throwable $e) {
            logActivity('awh hook: ' . $e->getMessage());
        }

    }

});
