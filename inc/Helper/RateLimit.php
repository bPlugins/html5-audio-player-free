<?php

namespace H5APPlayer\Helper;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Per-visitor request limit for the plugin's public endpoints.
 *
 * All counters of one limiter live in a single option row for the current minute, so requests from many
 * different addresses cannot add rows to the options table. Only a hash of the address is kept, and the row is
 * replaced every minute. When the row already holds MAX_KEYS visitors, new visitors are let through.
 */
class RateLimit
{
    const MAX_KEYS = 500;

    /**
     * @param string $name  Limiter name, used in the option name.
     * @param string $key   Visitor key (already hashed or salted by the caller).
     * @param int    $limit Requests allowed per minute.
     * @return bool True when the request may go on.
     */
    public static function allow($name, $key, $limit)
    {
        $option = 'h5ap_rl_' . $name;
        $minute = gmdate('YmdHi');
        $data = get_option($option);
        if (!is_array($data) || !isset($data['m'], $data['c']) || $data['m'] !== $minute || !is_array($data['c'])) {
            $data = array('m' => $minute, 'c' => array());
        }
        $hash = substr(hash('sha256', $key), 0, 16);
        $count = isset($data['c'][$hash]) ? (int) $data['c'][$hash] : 0;
        if ($count >= $limit) {
            return false;
        }
        if ($count === 0 && count($data['c']) >= self::MAX_KEYS) {
            return true;
        }
        $data['c'][$hash] = $count + 1;
        update_option($option, $data, false);
        return true;
    }
}
