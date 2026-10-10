<?php

/**
 * Clear the .hu registry status cache from the command line.
 *
 * Removes the cached status of every domain, or of one domain, from the
 * WHMCS transient data table. The cache fills again on the next page view or
 * the next run of populate-hu-cache.php.
 *
 * Usage:
 *   php clear-hu-cache.php [--domain=example.hu] [--whmcs-root=/path/to/whmcs] [--quiet]
 */

require __DIR__ . '/bootstrap.php';

use WHMCS\Module\Registrar\Awh\HuregStatusCache;

try {
    $removed = HuregStatusCache::clear($options['domain'] ?? null);
} catch (\Throwable $e) {
    fwrite(STDERR, 'FAILED  ' . $e->getMessage() . "\n");
    exit(1);
}

if (!isset($options['quiet'])) {
    echo $removed . " cached .hu status entries removed\n";
}

exit(0);
