<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

    function h5ap_register_taxonomy($slug, $post_type, $is_hierarchical, $title)
    {
        // Translatable labels for the two taxonomies the plugin registers ('Category' and 'Tag').
        if ($title === 'Category') {
            $labels = array(
                'name'          => __('Categories', 'html5-audio-player'),
                'singular_name' => __('Category', 'html5-audio-player'),
                'search_items'  => __('Search Categories', 'html5-audio-player'),
                'all_items'     => __('All Categories', 'html5-audio-player'),
                'edit_item'     => __('Edit Category', 'html5-audio-player'),
                'update_item'   => __('Update Category', 'html5-audio-player'),
                'add_new_item'  => __('Add New Category', 'html5-audio-player'),
                'new_item_name' => __('New Category Name', 'html5-audio-player'),
                'menu_name'     => __('Categories', 'html5-audio-player'),
            );
        } else {
            $labels = array(
                'name'          => __('Tags', 'html5-audio-player'),
                'singular_name' => __('Tag', 'html5-audio-player'),
                'search_items'  => __('Search Tags', 'html5-audio-player'),
                'all_items'     => __('All Tags', 'html5-audio-player'),
                'edit_item'     => __('Edit Tag', 'html5-audio-player'),
                'update_item'   => __('Update Tag', 'html5-audio-player'),
                'add_new_item'  => __('Add New Tag', 'html5-audio-player'),
                'new_item_name' => __('New Tag Name', 'html5-audio-player'),
                'menu_name'     => __('Tags', 'html5-audio-player'),
            );
        }
        register_taxonomy(
            $slug,
            $post_type,
            array(
                'labels' => $labels,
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

    /**
     * True for a SoundCloud track page address (not the API, and not the plugin's own stream proxy).
     *
     * @param mixed $url Audio address.
     * @return bool
     */
    function h5ap_is_soundcloud_page_url($url)
    {
        if (empty($url) || !is_string($url)) {
            return false;
        }
        $host = strtolower((string) wp_parse_url(trim($url), PHP_URL_HOST));
        return ($host === 'soundcloud.com' || substr($host, -strlen('.soundcloud.com')) === '.soundcloud.com')
            && $host !== 'api.soundcloud.com' && $host !== 'api-v2.soundcloud.com';
    }

    /**
     * The tags and attributes of the SoundCloud embed player, for wp_kses().
     *
     * @return array
     */
    function h5ap_soundcloud_embed_allowed_html()
    {
        return array(
            'div'    => array('class' => true, 'style' => true),
            'iframe' => array('title' => true, 'width' => true, 'height' => true, 'style' => true, 'allow' => true, 'loading' => true, 'src' => true),
        );
    }

    /**
     * SoundCloud's official embed player for a track. SoundCloud tracks always play in it, so SoundCloud's
     * own credit and links are shown and only its public embed is used.
     *
     * @param string $url   SoundCloud track address.
     * @param string $width CSS width of the player.
     * @return string Escaped HTML.
     */
    function h5ap_soundcloud_embed_html($url, $width = '100%')
    {
        $src = add_query_arg(
            array(
                'url'           => rawurlencode(esc_url_raw(trim($url))),
                'auto_play'     => 'false',
                'show_comments' => 'false',
                'visual'        => 'false',
            ),
            'https://w.soundcloud.com/player/'
        );
        if (!preg_match('/^\d+(\.\d+)?(px|%)$/', (string) $width)) {
            $width = '100%';
        }
        return sprintf(
            '<div class="h5ap-soundcloud-embed" style="width:%1$s;"><iframe title="%2$s" width="100%%" height="166" style="border:0;" allow="autoplay" loading="lazy" src="%3$s"></iframe></div>',
            esc_attr($width),
            esc_attr__('SoundCloud player', 'html5-audio-player'),
            esc_url($src)
        );
    }

    /**
     * The Google Drive proxy streams audio through this site. So that only audio the plugin itself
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
        $sig = isset($_GET['sig']) && is_string($_GET['sig']) ? sanitize_text_field(wp_unslash($_GET['sig'])) : '';
        return $sig !== '' && hash_equals(h5ap_proxy_sig($url), $sig);
    }

    /**
     * Walks the block attributes and returns [url => signature] for every Google Drive link in them,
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
        if (!$is_drive) {
            return $sigs;
        }
        // Same normalising the player script does before it builds the proxy URL.
        $url = trim(h5ap_resolve_gdrive_url($url));
        if (stripos($url, 'docs.google.com/uc') === false && stripos($url, 'drive.google.com/uc') === false && stripos($url, 'googleapis.com/drive') === false) {
            return $sigs;
        }
        $sigs[$url] = h5ap_proxy_sig($url);
        return $sigs;
    }

    /**
     * Kept for code that still calls it (for example an older Pro version): SoundCloud addresses are no longer
     * rewritten, because SoundCloud tracks play in SoundCloud's own embed player.
     */
    function h5ap_resolve_soundcloud_url($url)
    {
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
     * The Plyr script and style were registered as "bplugins-plyrio" before 2.11.2. That name stays as an alias
     * (a handle that only loads "h5ap-plyr"), for code that still asks for it.
     */
    function h5ap_register_plyr_alias()
    {
        if (wp_script_is('h5ap-plyr', 'registered') && !wp_script_is('bplugins-plyrio', 'registered')) {
            wp_register_script('bplugins-plyrio', false, array('h5ap-plyr'), H5AP_VERSION, false);
        }
        if (wp_style_is('h5ap-plyr', 'registered') && !wp_style_is('bplugins-plyrio', 'registered')) {
            wp_register_style('bplugins-plyrio', false, array('h5ap-plyr'), H5AP_VERSION);
        }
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
 * units, var()) are not changed. Values inside a style key (a list, or an object such as a border) are checked too.
 */
function h5ap_clean_style_attributes($attributes, $in_style = false)
{
    if (!is_array($attributes)) {
        return $attributes;
    }
    foreach ($attributes as $key => $value) {
        $is_style = $in_style || preg_match('/color|background|^bg$|gradient|width|radius|height|padding|margin|size|border|align|font|letter|lineHeight|textTransform|textDecoration/i', (string) $key);
        if (is_array($value)) {
            $attributes[$key] = h5ap_clean_style_attributes($value, $is_style);
        } elseif (is_string($value) && $is_style) {
            if (preg_match('#[;{}<>\\\\]|/\*|@import#i', $value) || preg_match('/(?:url|image|image-set|cross-fade|element|expression|paint|src)\s*\(|javascript:/i', $value)) {
                $attributes[$key] = '';
            }
        }
    }
    return $attributes;
}

/**
 * Prints a player's settings as an inline script, keyed by the player's element id.
 *
 * The player scripts start only players listed here, so markup typed into a post (for example a Custom HTML block
 * with the player's class and its own data attributes) does not start a player and cannot pass it settings.
 * The data is printed next to the player, so it works on cached pages and in markup that is added later (Elementor).
 *
 * @param string $id   The player's element id.
 * @param array  $data The player's settings.
 */
function h5ap_print_player_data($id, $data)
{
    $flags = JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS;
    // WordPress runs shortcodes over post content after blocks render, so this script must contain no [ or ]:
    // the data goes in as one JSON string literal with every bracket written as \u005B / \u005D.
    $json = wp_json_encode((object) array((string) $id => $data), $flags);
    $literal = str_replace(array('[', ']'), array('\u005B', '\u005D'), (string) wp_json_encode((string) $json, $flags));
    $script = 'window.h5apPlayers=Object.assign(window.h5apPlayers||{},JSON.parse(' . $literal . '));'
        // A script optimiser may run this after the player scripts: start the player then.
        . 'if(window.h5apInit){window.h5apInit();}';
    wp_print_inline_script_tag($script, ['id' => sanitize_key($id) . '-data']);
}

/**
 * An audio address for the player: an http(s) or relative URL. Any other scheme (javascript:, data: …) gives ''.
 *
 * @param mixed $url The saved address.
 * @return string
 */
function h5ap_safe_media_url($url)
{
    if (!is_string($url)) {
        return '';
    }
    $url = trim($url);
    if (preg_match('#^([a-z][a-z0-9+.\-]*):#i', $url, $m) && !in_array(strtolower($m[1]), array('http', 'https'), true)) {
        return '';
    }
    return $url;
}
