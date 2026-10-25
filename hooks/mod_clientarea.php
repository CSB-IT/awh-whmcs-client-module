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

/**
 * Check if a full domain name is under .hu (including its second-level zones).
 */
function awh_hookIsHuDomain(string $domain): bool {
    $tld = substr($domain, strpos($domain, '.') + 1);
    return $tld === 'hu' || str_ends_with($tld, '.hu');
}

add_hook('ClientAreaFooterOutput', 1, function ($vars) {

    if ( $vars['clientareaaction'] == "domaincontacts" && $vars['filename'] == "clientarea" && $vars['templatefile'] == "clientareadomaincontactinfo" ) {

        $whmcsDomain = Capsule::table('tbldomains')->find($vars['domainid']);

        // The extended contact fields only exist for .hu domains
        if ($whmcsDomain->registrar == 'awh' && awh_hookIsHuDomain($whmcsDomain->domain)) {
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

    foreach ($vars['domains'] as $index => $domain) {

        if (in_array($domain['status'], [Status::ACTIVE, Status::PENDING_REGISTRATION, Status::PENDING_TRANSFER])) {

            $whmcsDomain = Capsule::table('tbldomains')->find($domain['id']);

            if ($whmcsDomain->registrar === 'awh') {

                // Only check hureg status for .hu domains
                if (!awh_hookIsHuDomain($whmcsDomain->domain)) {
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

                    $result = HuregStatusCache::get($api, $whmcsDomain->domain, $cacheTtl);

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
    if ($whmcsDomain->registrar == 'awh' && awh_hookIsHuDomain($whmcsDomain->domain)) {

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
