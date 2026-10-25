<?php

namespace WHMCS\Module\Registrar\Awh;

/**
 * Cache for the .hu registry status of a domain (/domains/{domain}/hureg/full-info).
 *
 * The client area asks for this status on every page view, once per .hu
 * domain, so the result is kept in the WHMCS transient data store.
 */
class HuregStatusCache
{
    private const KEY_PREFIX = 'awh.hureg.';
    private const DEFAULT_TTL_MINUTES = 480;

    /**
     * Cache lifetime in seconds from the module settings. 0 disables the cache.
     *
     * @param array $settings Module settings or WHMCS module $params
     */
    public static function ttlFromSettings(array $settings): int
    {
        $minutes = trim((string) ($settings['huStatusCacheMinutes'] ?? ''));
        if ($minutes === '' || !ctype_digit($minutes)) {
            $minutes = self::DEFAULT_TTL_MINUTES;
        }

        return (int) $minutes * 60;
    }

    /**
     * Return the status from the cache, fetching and storing it when it is
     * missing or expired.
     *
     * @throws \Exception on HTTP or API error
     */
    public static function get(ApiClient $api, string $domain, int $ttl): array
    {
        if ($ttl > 0) {
            $cached = \WHMCS\TransientData::getInstance()->retrieve(self::key($domain));
            if ($cached) {
                $status = json_decode($cached, true);
                if (is_array($status)) {
                    return $status;
                }
            }
        }

        return self::refresh($api, $domain, $ttl);
    }

    /**
     * Fetch the live status from the API and store it in the cache.
     *
     * @throws \Exception on HTTP or API error
     */
    public static function refresh(ApiClient $api, string $domain, int $ttl): array
    {
        $status = $api->get('/domains/' . rawurlencode($domain) . '/hureg/full-info');

        if ($ttl > 0) {
            \WHMCS\TransientData::getInstance()->store(self::key($domain), json_encode($status), $ttl);
        }

        return $status;
    }

    /**
     * Drop the cached status, e.g. after an action that changes it.
     */
    public static function forget(string $domain): void
    {
        \WHMCS\TransientData::getInstance()->delete(self::key($domain));
    }

    /**
     * Remove cached statuses straight from the transient data table,
     * including expired rows WHMCS has not purged yet.
     *
     * @param string|null $domain Only this domain, or every domain when null
     * @return int Number of removed entries
     */
    public static function clear(?string $domain = null): int
    {
        $query = \WHMCS\Database\Capsule::table('tbltransientdata');

        if ($domain !== null) {
            $query->where('name', self::key($domain));
        } else {
            $query->where('name', 'like', self::KEY_PREFIX . '%');
        }

        return (int) $query->delete();
    }

    private static function key(string $domain): string
    {
        return self::KEY_PREFIX . strtolower($domain);
    }
}
