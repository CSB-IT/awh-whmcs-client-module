<?php

/**
 * Shared start-up for the command line scripts: refuses web requests, reads
 * the options and loads WHMCS. Sets $options for the including script.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

$options = getopt('', ['domain:', 'whmcs-root:', 'quiet', 'help']);

if (isset($options['help'])) {
    echo 'Usage: php ' . basename($_SERVER['argv'][0]) . " [--domain=example.hu] [--whmcs-root=/path/to/whmcs] [--quiet]\n";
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
