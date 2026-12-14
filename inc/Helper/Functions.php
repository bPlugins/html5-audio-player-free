<?php
namespace H5APPlayer\Helper;

if (!defined('ABSPATH')) {
    exit;
}

class Functions{

    /**
     * get single value from option table
     */
    public static function getOption($option_name, $default = false, $boolean = false){
        $option = get_option($option_name);
        $result = '';
            if($option != ''){
                $result = $option;
            } else {
                $result = $default;
            }
        if($boolean){
            return (bool) $result;
        }
        return $result ;
    }

    /**
     * get array value from option table
     */
    public static function getOptionDeep($option_name, $key, $default = false, $boolean = false){
        $option = get_option($option_name);
        if (isset($option[$key]) && $option[$key] != '') {
            $result =  $option[$key] ;
        }else {
            $result = $default;
        }

        if($boolean){
            return (bool) $result;
        }
        return $result ;
    }


    /**
     * get array value from option table
     */
    public static function getSetting($key, $default = false, $boolean = false){
        $option = get_option('h5ap_settings');
        if (isset($option[$key]) && $option[$key] != '') {
            $result =  $option[$key] ;
        }else {
            $result = $default;
        }

        if($boolean){
            return (bool) $result;
        }
        return $result ;
    }

    /**
     * trim extra line and Tab
     */
    public static function trim($string){
        $string = preg_replace('/\s+/i', 'whiteSpace', $string);
        $string = preg_replace('/whiteSpace/i', ' ', $string);
        return $string;
    }

    /**
     * get Settings // h5ap_get_settings
     */
    public static function settings($key, $default = null){
        $settings = get_option('h5ap_settings');
        if(is_array($settings) && isset($settings[$key])){
            return $settings[$key];
        }else {
            return $default;
        }
    }

    public static function isset($array, $key, $default=false){
        if(isset($array[$key])){
            return $array[$key];
        }
        return $default;
    }

    /**
     * The host of a stream URL or of an allow-list entry, lower case and without a leading "www.".
     * An entry may be a hostname or a full URL (the settings say protocols and paths are removed).
     */
    static function streamHost($value) {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }
        if (strpos($value, '://') === false) {
            $value = 'http://' . $value;
        }
        $host = wp_parse_url($value, PHP_URL_HOST);
        if (!is_string($host) || $host === '') {
            return '';
        }
        return preg_replace('/^www\./i', '', strtolower($host));
    }

    static function isDomainAllowed($url, $allowed_domains) {
        if (!is_array($allowed_domains)) {
            return false;
        }

        $host = self::streamHost($url);
        if ($host === '') {
            return false;
        }

        $allowed = [];
        foreach ($allowed_domains as $domain) {
            if (is_string($domain)) {
                $allowed[] = self::streamHost($domain);
            }
        }

        return in_array($host, array_filter($allowed), true);
    }
}

