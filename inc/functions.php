<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

    function h5ap_register_taxonomy($slug, $post_type, $is_hierarchical, $title)
    {
        $plural = $title === 'Category' ? 'Categories' : $title . 's';
        register_taxonomy(
            $slug,
            $post_type,
            array(
                'labels' => array(
                    'name' => $plural,
                    'singular_name' => $title,
                    'search_items' => "Search " . $plural,
                    'all_items' => "All " . $plural,
                    'edit_item' => "Edit $title",
                    'update_item' => "Update $title",
                    'add_new_item' => "Add New $title",
                    'new_item_name' => "New $title Name",
                    'menu_name' =>  $plural
                ),
                'hierarchical' => $is_hierarchical,
                'show_ui' => true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug' => $slug),
                'show_in_rest' => true
            )
        );
    }


    function h5ap_get_audio_type($src)
    {
        $ext = pathinfo($src, PATHINFO_EXTENSION);
        if ($ext === 'm4a') {
            return 'audio/mp4';
        }
        return "audio/$ext";
    }

    function h5ap_get_post_meta($id, $key)
    {
        $meta = get_post_meta($id, $key, true);
        return function ($key, $default = null, $isBoolean = false, $key2 = null) use (&$meta) {
            //If $key2 is provided, check for nested key
            if ($key2 !== null) {
                if (isset($meta[$key][$key2])) {
                    return $isBoolean ? (bool) $meta[$key][$key2] : $meta[$key][$key2];
                }
                return $default;
            }

            // If only $key is provided, check in $meta
            if (isset($meta[$key])) {
                return $isBoolean ? (bool) $meta[$key] : $meta[$key];
            }

            return $default;
        };
    }

    function h5ap_get_settings($key, $default = null)
    {
        $settings = get_option($key, $default);
        return function ($key, $default = null) use (&$settings) {
            if (isset($settings[$key])) {
                return $settings[$key];
            }
            return $default;
        };
    }

    function h5ap_get_soundcloud_client_id()
    {
        $cached_client_id = get_transient('h5ap_soundcloud_client_id');
        if ($cached_client_id) {
            return $cached_client_id;
        }

        $fallback_client_id = 'tUy37JutyVy6r6JSMLnScSmBwA5DoTXE';
        $homepage_url = 'https://soundcloud.com';
        $response = wp_safe_remote_get($homepage_url, [
            'timeout'    => 10,
            'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36',
        ]);

        // When soundcloud.com cannot be read, the built-in ID is used and soundcloud.com is not asked again for an hour.
        if (is_wp_error($response)) {
            set_transient('h5ap_soundcloud_client_id', $fallback_client_id, HOUR_IN_SECONDS);
            return $fallback_client_id;
        }

        $html = wp_remote_retrieve_body($response);
        if (empty($html)) {
            set_transient('h5ap_soundcloud_client_id', $fallback_client_id, HOUR_IN_SECONDS);
            return $fallback_client_id;
        }

        // Find script tags
        preg_match_all('/<script[^>]+src="([^"]+)"/i', $html, $matches);
        $scripts = isset($matches[1]) ? $matches[1] : [];

        // Sort to prioritize scripts with 'assets/'
        usort($scripts, function($a, $b) {
            $a_asset = strpos($a, 'assets/') !== false;
            $b_asset = strpos($b, 'assets/') !== false;
            if ($a_asset && !$b_asset) return -1;
            if (!$a_asset && $b_asset) return 1;
            return 0;
        });

        foreach ($scripts as $script_url) {
            if (strpos($script_url, '//') === 0) {
                $script_url = 'https:' . $script_url;
            }
            // Only scripts served from SoundCloud's own hosts (compared on the parsed host name).
            $script_host = strtolower((string) wp_parse_url($script_url, PHP_URL_HOST));
            $is_sc_host = false;
            foreach (array('sndcdn.com', 'soundcloud.com') as $sc_domain) {
                if ($script_host === $sc_domain || substr($script_host, -(strlen($sc_domain) + 1)) === '.' . $sc_domain) {
                    $is_sc_host = true;
                }
            }
            if (!$is_sc_host || stripos($script_url, 'https://') !== 0) {
                continue;
            }

            $script_res = wp_safe_remote_get($script_url, [
                'timeout'    => 10,
                'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36',
            ]);

            if (is_wp_error($script_res)) {
                continue;
            }

            $content = wp_remote_retrieve_body($script_res);
            if (!empty($content)) {
                if (preg_match('/client_id\s*:\s*["\']([a-zA-Z0-9]{32})["\']/i', $content, $m)) {
                    $client_id = $m[1];
                    set_transient('h5ap_soundcloud_client_id', $client_id, DAY_IN_SECONDS);
                    return $client_id;
                }
                if (preg_match('/client_id\s*=\s*["\']([a-zA-Z0-9]{32})["\']/i', $content, $m)) {
                    $client_id = $m[1];
                    set_transient('h5ap_soundcloud_client_id', $client_id, DAY_IN_SECONDS);
                    return $client_id;
                }
            }
        }

        // No ID found: the built-in ID is used, and kept for an hour only.
        set_transient('h5ap_soundcloud_client_id', $fallback_client_id, HOUR_IN_SECONDS);
        return $fallback_client_id;
    }

    /**
     * The Google Drive and SoundCloud proxies stream audio through this site. So that only audio the plugin itself
     * printed on a page can be streamed (and the site cannot be used as a free download proxy), every proxied URL
     * carries a signature made with the site's secret key. Signed and checked on this canonical form of the URL.
     */
    function h5ap_proxy_canonical($url)
    {
        return html_entity_decode(esc_url_raw(trim((string) $url)));
    }

    function h5ap_proxy_sig($url)
    {
        return substr(hash_hmac('sha256', h5ap_proxy_canonical($url), wp_salt('auth')), 0, 32);
    }

    /**
     * A proxy request is allowed with a valid signature, or for a logged-in user who can edit posts (editor preview).
     */
    function h5ap_proxy_request_allowed($url)
    {
        if (current_user_can('edit_posts')) {
            return true;
        }
        return h5ap_proxy_request_signed($url);
    }

    /**
     * True when the request carries a valid signature for $url, that is the URL was printed on a page by the plugin.
     */
    function h5ap_proxy_request_signed($url)
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a signature of the URL is checked below instead of a nonce (the URL sits in cached pages, where a nonce would expire).
        $sig = isset($_GET['sig']) ? sanitize_text_field(wp_unslash($_GET['sig'])) : '';
        return $sig !== '' && hash_equals(h5ap_proxy_sig($url), $sig);
    }

    /**
     * Walks the block attributes and returns [url => signature] for every Google Drive / SoundCloud link in them,
     * so the player script can add the signature when it builds the proxy URL.
     */
    function h5ap_collect_proxy_sigs($value, &$sigs = [])
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                h5ap_collect_proxy_sigs($item, $sigs);
            }
            return $sigs;
        }
        if (!is_string($value) || stripos($value, 'http') !== 0 || strlen($value) > 2000) {
            return $sigs;
        }
        $url  = trim($value);
        $host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));
        $is_drive = ($host === 'drive.google.com' || $host === 'docs.google.com' || substr($host, -strlen('googleapis.com')) === 'googleapis.com');
        $is_sc    = ($host === 'soundcloud.com' || substr($host, -strlen('.soundcloud.com')) === '.soundcloud.com') && $host !== 'api.soundcloud.com';
        if ($is_drive) {
            // Same normalising the player script does before it builds the proxy URL.
            $url = trim(h5ap_resolve_gdrive_url($url));
            if (stripos($url, 'docs.google.com/uc') === false && stripos($url, 'drive.google.com/uc') === false && stripos($url, 'googleapis.com/drive') === false) {
                return $sigs;
            }
        } elseif (!$is_sc || stripos($url, 'h5ap_soundcloud_stream') !== false) {
            return $sigs;
        }
        $sigs[$url] = h5ap_proxy_sig($url);
        return $sigs;
    }

    function h5ap_resolve_soundcloud_url($url)
    {
        if (empty($url) || !is_string($url)) {
            return $url;
        }

        $url = trim($url);

        if (stripos($url, 'soundcloud.com') !== false && stripos($url, 'api.soundcloud.com') === false && stripos($url, 'h5ap_soundcloud_stream') === false) {
            return admin_url('admin-ajax.php?action=h5ap_soundcloud_stream&sc_url=' . rawurlencode($url) . '&sig=' . h5ap_proxy_sig($url));
        }

        return $url;
    }

    /**
     * Converts a standard Google Drive sharing/viewer link
     * (drive.google.com/file/d/ID or ...?id=ID) into a direct
     * download link (docs.google.com/uc?export=download&id=ID).
     * The client-side player then routes /uc and googleapis.com/drive
     * URLs through the h5ap_gdrive_proxy endpoint for streaming.
     */
    function h5ap_resolve_gdrive_url($url)
    {
        if (empty($url) || !is_string($url)) {
            return $url;
        }

        $url = trim($url);

        if ((stripos($url, 'drive.google.com') !== false || stripos($url, 'docs.google.com') !== false) && stripos($url, '/uc') === false) {
            $file_id = '';
            if (preg_match('/\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
                $file_id = $matches[1];
            } elseif (preg_match('/[?&]id=([a-zA-Z0-9_-]+)/', $url, $matches)) {
                $file_id = $matches[1];
            }

            if (!empty($file_id)) {
                return 'https://docs.google.com/uc?export=download&id=' . $file_id;
            }
        }

        return $url;
    }

    /**
     * A saved color goes into the player's CSS, so only real color values are kept (no CSS injection).
     * Accepts #hex, rgb()/rgba()/hsl()/hsla() and color names; anything else returns $fallback.
     */
    function h5ap_css_color($value, $fallback = '')
    {
        $value = is_string($value) ? trim($value) : '';
        if ($value === '') {
            return $fallback;
        }
        if (preg_match('/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value)
            || preg_match('/^(rgb|rgba|hsl|hsla)\(\s*[0-9.%,\s\/deg+-]+\)$/i', $value)
            || preg_match('/^[a-z]{3,30}$/i', $value)) {
            return $value;
        }
        return $fallback;
    }

/**
 * Sanitizes an audio or image source saved from the player screen: a URL (also //host/… and /path), or the
 * ['url' => …] array an upload field can hold. A value that is not a URL is kept as plain text, so a saved
 * relative file name is not turned into "http://…".
 */
function h5ap_sanitize_media_value($value)
{
    if (is_array($value)) {
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                continue;
            }
            // url and thumbnail hold addresses; the other keys (id, alt, title, …) are plain text.
            $value[$key] = in_array($key, array('url', 'thumbnail'), true) ? h5ap_sanitize_media_value($item) : sanitize_text_field((string) $item);
        }
        return $value;
    }
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $value) || strpos($value, '/') === 0) {
        return esc_url_raw($value);
    }
    return sanitize_text_field($value);
}

/**
 * The block's colours, sizes and alignment are written into a <style> tag by the block's script, so a saved value
 * must not be able to end the rule and add its own CSS, or make visitors' browsers load an outside file. Values with
 * a semicolon, braces, angle brackets, a backslash, a comment, or a CSS function that loads a resource (url(),
 * image-set() and the like) are emptied, which makes the block use its default. Normal values (colours, gradients,
 * units, var()) are not changed.
 */
function h5ap_clean_style_attributes($attributes)
{
    if (!is_array($attributes)) {
        return $attributes;
    }
    foreach ($attributes as $key => $value) {
        if (is_array($value)) {
            $attributes[$key] = h5ap_clean_style_attributes($value);
        } elseif (is_string($value) && is_string($key) && preg_match('/color|background|^bg$|gradient|width|radius|height|padding|margin|size|border|align|font|letter|lineHeight|textTransform|textDecoration/i', $key)) {
            if (preg_match('#[;{}<>\\\\]|/\*|@import#i', $value) || preg_match('/(?:url|image|image-set|cross-fade|element|expression|paint|src)\s*\(|javascript:/i', $value)) {
                $attributes[$key] = '';
            }
        }
    }
    return $attributes;
}
