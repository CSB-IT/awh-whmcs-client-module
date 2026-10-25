<?php

namespace WHMCS\Module\Registrar\Awh;

/**
 * Helpers for .hu domains, shared by the module functions and the hooks.
 */
class HuDomain
{
    /** hu and its second-level zones */
    private const TLDS = [
        'hu',
        '2000.hu', 'agrar.hu', 'bolt.hu', 'casino.hu', 'city.hu',
        'co.hu', 'edu.hu', 'erotica.hu', 'erotika.hu', 'film.hu',
        'forum.hu', 'games.hu', 'gov.hu', 'hotel.hu', 'info.hu',
        'ingatlan.hu', 'jogasz.hu', 'konyvelo.hu', 'lakas.hu',
        'media.hu', 'news.hu', 'org.hu', 'priv.hu', 'reklam.hu',
        'shop.hu', 'sport.hu', 'suli.hu', 'tm.hu', 'tozsde.hu',
        'utazas.hu', 'video.hu',
    ];

    /**
     * Check if a TLD (e.g. 'hu' or 'co.hu') is a .hu zone.
     */
    public static function isTld(string $tld): bool
    {
        return in_array(strtolower($tld), self::TLDS, true);
    }

    /**
     * Check if a full domain name (e.g. 'example.co.hu') is under a .hu zone.
     */
    public static function isDomain(string $domain): bool
    {
        $dot = strpos($domain, '.');
        return $dot !== false && self::isTld(substr($domain, $dot + 1));
    }

    /**
     * Read a .hu registry flag from a hureg API result.
     * The API returns flags either as booleans or as 'true' / 'false' strings.
     *
     * @param string[] $keys The flag is set when any of these keys is true
     * @return bool|null null when the result has none of the given keys
     */
    public static function flag(array $result, array $keys): ?bool
    {
        $found = false;
        foreach ($keys as $key) {
            if (array_key_exists($key, $result)) {
                $found = true;
                if (filter_var($result[$key], FILTER_VALIDATE_BOOLEAN)) {
                    return true;
                }
            }
        }
        return $found ? false : null;
    }
}
