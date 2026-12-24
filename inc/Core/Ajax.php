<?php

namespace H5APPlayer\Core;

if (!defined('ABSPATH')) {
    exit;
}


class Ajax
{
    public function __construct()
    {
        add_action('wp_ajax_h5ap_get_stream_data', [$this, 'getStreamData']);
        add_action('wp_ajax_nopriv_h5ap_get_stream_data', [$this, 'getStreamData']);

        add_action('wp_ajax_h5apSaveUninstallOption', [$this, 'saveUninstallOption']);

        // Google Drive audio proxy — allows browser to stream googleapis.com/drive audio
        add_action('wp_ajax_h5ap_gdrive_proxy', [$this, 'gDriveProxy']);
        add_action('wp_ajax_nopriv_h5ap_gdrive_proxy', [$this, 'gDriveProxy']);

        // Podcast RSS feed parsing
        // Editor preview only (the front end reads feeds on the server), so it is not open to visitors.
        add_action('wp_ajax_h5ap_parse_podcast_feed', [$this, 'parsePodcastFeed']);
    }

    public function getStreamData()  {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked right below.
        $nonce = isset($_POST['nonce']) && is_string($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked right below.
        $streamUrl = isset($_POST['url']) && is_string($_POST['url']) ? sanitize_url(wp_unslash($_POST['url'])) : '';

        // The player sends a signature of its stream URL. Unlike a nonce it does not expire, so players on cached pages
        // keep working. Editors are allowed for the block preview.
        $signed = $nonce !== '' && $streamUrl !== '' && hash_equals(h5ap_proxy_sig($streamUrl), $nonce);
        if (!$signed && !current_user_can('edit_posts')) {
            wp_send_json_error('Invalid nonce');
        }

        // Skip fetching stream metadata for Google Drive, SoundCloud, and static files
        $lower_url = strtolower($streamUrl);
        if (
            strpos($lower_url, 'drive.google.com') !== false ||
            strpos($lower_url, 'docs.google.com') !== false ||
            strpos($lower_url, 'googleapis.com') !== false ||
            strpos($lower_url, 'soundcloud.com') !== false ||
            preg_match('/\.(mp3|wav|m4a|ogg|aac|m3u8)(?:\?.*)?$/i', $lower_url)
        ) {
            wp_send_json_success(['trackTitle' => '']);
        }

        $settings = get_option('h5ap_settings', []);
        $allowed_list = is_array($settings) && isset($settings['white_listed_stream_url']) && is_array($settings['white_listed_stream_url']) ? $settings['white_listed_stream_url'] : [];
        $allowed_domains = [];
        foreach ($allowed_list as $item) {
            if (is_array($item) && isset($item['url']) && is_string($item['url'])) {
                $allowed_domains[] = $item['url'];
            }
        }

        if(!\H5APPlayer\Helper\Functions::isDomainAllowed($streamUrl, $allowed_domains)){
            wp_send_json_error('Domain not allowed');
        }

        // The same stream is asked for by every visitor every 20 seconds: answer from a short cache.
        $cache_key = 'h5ap_stream_' . md5($streamUrl);
        $cached = self::cacheGet($cache_key, $signed);
        if (is_array($cached)) {
            wp_send_json_success($cached);
        }

        // Each visitor can start a limited number of stream lookups per minute.
        if (!self::streamLookupAllowed()) {
            wp_send_json_error('Too many requests', 429);
        }

        $stream = new Stream();
        $streamData = $stream->getStreamData($streamUrl, $allowed_domains);
        self::cacheSet($cache_key, $streamData, 15, $signed);

        if ($streamData) {
            wp_send_json_success($streamData);
        }

        wp_send_json_success($streamUrl);
    }

    /**
     * A simple per-visitor limit for the public stream lookup (30 a minute is more than any page needs).
     */
    private static function streamLookupAllowed() {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
        return \H5APPlayer\Helper\RateLimit::allow('stream', $ip . wp_salt('nonce'), 30);
    }

    /**
     * A database cache entry (transient) is written only for a URL the plugin signed, that is a URL printed on a
     * page. An editor's unsigned preview uses the object cache instead, so a chosen URL never adds an options row.
     */
    private static function cacheGet($key, $persistent) {
        return $persistent ? get_transient($key) : wp_cache_get($key, 'h5ap');
    }

    private static function cacheSet($key, $value, $ttl, $persistent) {
        if ($persistent) {
            set_transient($key, $value, $ttl);
        } else {
            wp_cache_set($key, $value, 'h5ap', $ttl);
        }
    }

    public function saveUninstallOption() {
        // Verify nonce.
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce is retrieved below and verified via wp_verify_nonce.
        $nonce = isset($_POST['nonce']) && is_string($_POST['nonce']) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
        if ( ! wp_verify_nonce( $nonce, 'h5ap_uninstall_nonce' ) ) {
            wp_send_json_error( 'Invalid nonce.' );
        }

        // Only admins can change this setting.
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Insufficient permissions.' );
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce was verified above.
        $enabled = isset($_POST['enabled']) && is_string($_POST['enabled']) && sanitize_text_field( wp_unslash( $_POST['enabled'] ) ) === 'true';

        update_option( 'h5ap_delete_data_on_uninstall', $enabled );

        wp_send_json_success( [
            'enabled' => $enabled,
            'message' => $enabled
                ? __( 'Setting saved. Data will be deleted on uninstall.', 'html5-audio-player' )
                : __( 'Setting saved. Data will be preserved on uninstall.', 'html5-audio-player' ),
        ] );
    }

    /**
     * Checks if the host is a valid Google Drive API or CDN domain.
     *
     * @param string $host
     * @return bool
     */
    private static function isAllowedGDriveHost($host) {
        $host = strtolower($host);
        if ($host === 'googleapis.com' || $host === 'www.googleapis.com') {
            return true;
        }
        // Allow Google Drive direct-download / sharing domains.
        if (
            $host === 'docs.google.com' ||
            $host === 'drive.google.com' ||
            $host === 'drive.usercontent.google.com'
        ) {
            return true;
        }
        // Allow Google Drive CDN / User Content domains (e.g. *.googleusercontent.com)
        // Host allowlist for the Google Drive stream proxy (where Google redirects the file), not plugin assets.
        $gdrive_host = 'googleusercontent.com'; // phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- a host name compared against, nothing is loaded from it.
        if ($host === $gdrive_host || substr($host, -(strlen($gdrive_host) + 1)) === '.' . $gdrive_host) {
            return true;
        }
        return false;
    }

    /**
     * Resolves a relative URL against a base URL.
     *
     * @param string $base
     * @param string $relative
     * @return string
     */
    private static function resolveRelativeUrl($base, $relative) {
        $pbase = wp_parse_url($base);
        if (empty($pbase)) {
            return $relative;
        }
        $scheme = isset($pbase['scheme']) ? $pbase['scheme'] . '://' : 'https://';
        $host = isset($pbase['host']) ? $pbase['host'] : '';
        
        if (strpos($relative, '//') === 0) {
            return $scheme . substr($relative, 2);
        }
        if (strpos($relative, '/') === 0) {
            return $scheme . $host . $relative;
        }
        
        $path = isset($pbase['path']) ? $pbase['path'] : '';
        $dir = dirname($path);
        if ($dir === '/' || $dir === '\\') {
            $dir = '';
        }
        return $scheme . $host . $dir . '/' . $relative;
    }

    /**
     * Google Drive audio link
     *
     * Players link to this address with a signed Google Drive URL. The file is checked once with the WordPress HTTP
     * API (it must be an audio file on a Google host), then the visitor's browser is sent to Google to play it, so
     * seeking (Range requests) is handled by Google. Only signed Google Drive / Google APIs URLs are accepted.
     */
    public function gDriveProxy() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $url = isset($_GET['url']) && is_string($_GET['url']) ? esc_url_raw(wp_unslash($_GET['url'])) : '';
        $url = html_entity_decode($url); // Fix user pasted &amp; instead of &

        if (empty($url)) {
            status_header(400);
            exit('Missing URL parameter.');
        }

        // Only audio the plugin printed on a page (signed URL) or an editor's preview can be played.
        if (!h5ap_proxy_request_allowed($url)) {
            status_header(403);
            exit('Invalid or missing signature.');
        }

        // The first URL must be a googleapis.com/drive API URL or a Google Drive direct-download URL.
        $parsed = wp_parse_url($url);
        $host   = isset($parsed['host']) ? strtolower($parsed['host']) : '';
        $path   = isset($parsed['path']) ? $parsed['path'] : '';
        $is_api_url = ($host === 'www.googleapis.com' || $host === 'googleapis.com') && strpos($path, '/drive/') === 0;
        $is_direct_url = ($host === 'docs.google.com' || $host === 'drive.google.com') && strpos($path, '/uc') === 0;
        if (!$is_api_url && !$is_direct_url) {
            status_header(403);
            exit('Only Google Drive / Google APIs URLs are allowed.');
        }

        if (session_id()) {
            session_write_close();
        }

        $checked = self::checkGDriveAudio($url, h5ap_proxy_request_signed($url));
        if (is_wp_error($checked)) {
            status_header((int) $checked->get_error_data());
            exit(esc_html($checked->get_error_message()));
        }

        // The host was checked above; wp_safe_redirect() would refuse an outside host.
        // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
        wp_redirect($url, 302, 'HTML5 Audio Player');
        exit;
    }

    /**
     * Follows Google's redirects (Google hosts only) and checks that the address returns an audio file.
     * Asks for the first two bytes only. The result is cached for a day per URL.
     *
     * @param string $url        Signed Google Drive URL.
     * @param bool   $persistent Cache the result in the database (signed URL) or in the object cache (editor preview).
     * @return true|\WP_Error
     */
    private static function checkGDriveAudio($url, $persistent = false) {
        $cache_key = 'h5ap_gdrive_ok_' . md5($url);
        if (self::cacheGet($cache_key, $persistent)) {
            return true;
        }

        $current_url = $url;
        for ($hop = 0; $hop <= 5; $hop++) {
            $host = strtolower((string) wp_parse_url($current_url, PHP_URL_HOST));
            if ($hop > 0 && !self::isAllowedGDriveHost($host)) {
                return new \WP_Error('h5ap_gdrive_host', 'Redirect to an unauthorized host.', 403);
            }

            $response = wp_safe_remote_get($current_url, array(
                'timeout'             => 15,
                'redirection'         => 0,
                'headers'             => array('Range' => 'bytes=0-1'),
                'limit_response_size' => 1024,
            ));
            if (is_wp_error($response)) {
                return new \WP_Error('h5ap_gdrive_request', 'The audio file could not be reached.', 502);
            }

            $code = (int) wp_remote_retrieve_response_code($response);
            if ($code >= 300 && $code < 400) {
                $location = (string) wp_remote_retrieve_header($response, 'location');
                if ($location === '') {
                    break;
                }
                $current_url = (strpos($location, 'https://') === 0 || strpos($location, 'http://') === 0) ? $location : self::resolveRelativeUrl($current_url, $location);
                continue;
            }

            $type = strtolower((string) wp_remote_retrieve_header($response, 'content-type'));
            if (($code === 200 || $code === 206) && strpos($type, 'audio/') === 0) {
                self::cacheSet($cache_key, 1, DAY_IN_SECONDS, $persistent);
                return true;
            }
            return new \WP_Error('h5ap_gdrive_type', 'Access denied: The requested file is not a valid audio format.', 403);
        }

        return new \WP_Error('h5ap_gdrive_redirects', 'Too many redirects.', 508);
    }

    public function parsePodcastFeed()
    {
        check_ajax_referer('h5ap_parse_podcast_feed', 'nonce');
        if (!current_user_can('edit_posts')) {
            wp_send_json_error('You are not allowed to do this.', 403);
        }

        $url = isset($_POST['url']) && is_string($_POST['url']) ? esc_url_raw(wp_unslash($_POST['url'])) : '';
        if (empty($url) || !wp_http_validate_url($url)) {
            wp_send_json_error('URL is empty');
        }

        $limit = isset($_POST['limit']) && is_string($_POST['limit']) ? min(200, max(0, intval($_POST['limit']))) : 0;

        // Editor preview: the feed is not cached in the database, so a URL typed in the editor adds no options row.
        $tracks = Podcast::parse_feed($url, $limit, false);

        wp_send_json_success($tracks);
    }
}
