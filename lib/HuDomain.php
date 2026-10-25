<?php

namespace WHMCS\Module\Registrar\Awh;

/**
 * Helpers for .hu domains, shared by the module functions and the hooks.
 */
class HuDomain
{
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
