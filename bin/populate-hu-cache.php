<?php

/**
 * Populate the .hu registry status cache from the command line.
 *
 * Fetches the live status of every .hu domain registered through this module
 * and stores it in the cache, so the client area does not have to call the
 * API on page views. Run it by hand or from cron, more often than the cache
 * lifetime set in the module settings.
 *
 * Usage:
 *   php populate-hu-cache.php [--domain=example.hu] [--whmcs-root=/path/to/whmcs] [--quiet]
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

$options = getopt('', ['domain:', 'whmcs-root:', 'quiet', 'help']);

if (isset($options['help'])) {
    echo "Usage: php populate-hu-cache.php [--domain=example.hu] [--whmcs-root=/path/to/whmcs] [--quiet]\n";
    exit(0);
}

// The module lives in <whmcs>/modules/registrars/awh/
$whmcsRoot = rtrim($options['whmcs-root'] ?? dirname(__DIR__, 4), '/');
if (!is_file($whmcsRoot . '/init.php')) {
    fwrite(STDERR, "WHMCS init.php not found in $whmcsRoot, use --whmcs-root=/path/to/whmcs\n");
    exit(2);
}

require_once $whmcsRoot . '/init.php';
require_once dirname(__DIR__) . '/lib/ApiClient.php';
require_once dirname(__DIR__) . '/lib/HuregStatusCache.php';

use WHMCS\Database\Capsule;
use WHMCS\Module\Registrar;
use WHMCS\Module\Registrar\Awh\ApiClient;
use WHMCS\Module\Registrar\Awh\HuregStatusCache;
use WHMCS\Utility\Status;

$quiet = isset($options['quiet']);

$registrar = new Registrar;
if (!$registrar->load('awh')) {
    fwrite(STDERR, "The awh registrar module could not be loaded\n");
    exit(2);
}
$settings = $registrar->getSettings();

$ttl = HuregStatusCache::ttlFromSettings($settings);
if ($ttl === 0) {
    fwrite(STDERR, "The .hu status cache is disabled in the module settings (lifetime 0)\n");
    exit(2);
}

$api = new ApiClient($settings['ApiToken'], ($settings['TestMode'] ?? '') === 'on');

$query = Capsule::table('tbldomains')
    ->where('registrar', 'awh')
    ->whereIn('status', [Status::ACTIVE, Status::PENDING_REGISTRATION, Status::PENDING_TRANSFER])
    ->orderBy('domain');

if (isset($options['domain'])) {
    $query->where('domain', strtolower($options['domain']));
} else {
    $query->where('domain', 'like', '%.hu');
}

$domains = $query->pluck('domain');

$failed = 0;
foreach ($domains as $domain) {
    try {
        HuregStatusCache::refresh($api, $domain, $ttl);
        if (!$quiet) {
            echo "OK      $domain\n";
        }
    } catch (\Throwable $e) {
        $failed++;
        fwrite(STDERR, "FAILED  $domain: " . $e->getMessage() . "\n");
    }
}

if (!$quiet) {
    echo count($domains) - $failed . ' cached, ' . $failed . ' failed, lifetime ' . ($ttl / 60) . " minutes\n";
}

exit($failed > 0 ? 1 : 0);
