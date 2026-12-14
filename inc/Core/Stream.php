<?php

namespace H5APPlayer\Core;

if (!defined('ABSPATH')) {
    exit;
}

class Stream
{
    private $redirects = 0;

    public function getStreamData($streamUrl, $allowed_domains = [])
    {
        $data =  $this->getIcyMetadata($streamUrl, $allowed_domains);

        return ['trackTitle' => $data];
    }


    /**
     * Only public addresses on a normal or stream port are opened: never the site's own network.
     */
    private function isSafeTarget($url)
    {
        $parts = wp_parse_url($url);
        if (!is_array($parts) || empty($parts['host'])) {
            return false;
        }
        $scheme = strtolower(isset($parts['scheme']) ? $parts['scheme'] : '');
        if (!in_array($scheme, ['http', 'https'], true)) {
            return false;
        }
        $port = isset($parts['port']) ? (int) $parts['port'] : ($scheme === 'https' ? 443 : 80);
        // Ports below 1024 belong to other services (mail, SSH, ...); streams use 80, 443 or a high port.
        if ($port < 1 || $port > 65535 || ($port < 1024 && !in_array($port, [80, 443], true))) {
            return false;
        }
        $host = trim($parts['host'], '[]');
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : gethostbynamel($host);
        if (empty($ips)) {
            return false;
        }
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Reads the song title with the WordPress HTTP API. The target was checked by isSafeTarget() (public address,
     * stream port) and is an allowed stream host; stream ports such as 8000 are not in the HTTP API's safe-port list,
     * so wp_remote_get() is used with that check instead of wp_safe_remote_get(). Redirects are checked one by one.
     *
     * @return string|false|null Title, false when the stream has none, null when the HTTP API cannot read the server.
     */
    private function getIcyMetadataHttp($url, $allowed_domains = [])
    {
        // A live stream never ends, and the HTTP API reads until its timeout. So the data is read as it arrives
        // ("request.progress"), and the request is stopped as soon as the title, or enough audio without one, is in.
        // The audio before the first metadata block plus the block itself (at most 4080 bytes).
        $limit = 65536 + 4096;
        $buffer = '';
        $found = null;
        $stop_class = class_exists('\\WpOrg\\Requests\\Exception') ? '\\WpOrg\\Requests\\Exception' : '\\Requests_Exception';
        $is_curl = false;
        $done = function () use (&$buffer, &$found, $limit) {
            return $found !== null || strlen($buffer) >= $limit;
        };
        $collector = function ($data) use (&$buffer, &$found, &$is_curl, $done, $stop_class) {
            if ($done()) {
                return;
            }
            $buffer .= (string) $data;
            if (preg_match("/StreamTitle='(.*?)';/s", $buffer, $matches)) {
                $found = $matches[1];
            }
            // cURL is stopped by its progress callback below; the socket transport by this exception.
            if (!$is_curl && $done()) {
                throw new $stop_class('Enough of the stream was read.', 'h5ap_icy_done');
            }
        };
        $curl_stop = function ($handle) use (&$is_curl, $done) {
            $is_curl = true;
            // phpcs:disable WordPress.WP.AlternativeFunctions.curl_curl_setopt -- stops the HTTP API's own cURL request once the title is read.
            curl_setopt($handle, CURLOPT_NOPROGRESS, false);
            curl_setopt($handle, CURLOPT_XFERINFOFUNCTION, function () use ($done) {
                return $done() ? 1 : 0;
            });
            // phpcs:enable
        };
        add_action('requests-request.progress', $collector);
        add_action('http_api_curl', $curl_stop);
        $response = wp_remote_get($url, [
            'timeout'             => 10,
            'redirection'         => 0,
            'headers'             => ['Icy-MetaData' => '1'],
            'limit_response_size' => $limit,
        ]);
        remove_action('requests-request.progress', $collector);
        remove_action('http_api_curl', $curl_stop);

        if (is_wp_error($response)) {
            if ($found !== null) {
                return $found;
            }
            // Enough audio and no title: the stream sends no metadata. Anything else: the HTTP API could not read it.
            return strlen($buffer) >= $limit ? false : null;
        }
        $status = (int) wp_remote_retrieve_response_code($response);
        if ($status >= 300 && $status < 400) {
            $location = (string) wp_remote_retrieve_header($response, 'location');
            if ($location === '' || $this->redirects >= 3) {
                return false;
            }
            $base = wp_parse_url($url);
            if (strpos($location, '//') === 0) {
                $location = $base['scheme'] . ':' . $location;
            } elseif (strpos($location, '/') === 0) {
                $location = $base['scheme'] . '://' . $base['host'] . (isset($base['port']) ? ':' . $base['port'] : '') . $location;
            } elseif (!preg_match('#^https?://#i', $location)) {
                return false;
            }
            if (!\H5APPlayer\Helper\Functions::isDomainAllowed($location, $allowed_domains) || !$this->isSafeTarget($location)) {
                return false;
            }
            $this->redirects++;
            return $this->getIcyMetadataHttp($location, $allowed_domains);
        }
        if ($status < 200 || $status >= 300) {
            return $status >= 400 ? false : null;
        }
        $metaInt = (int) wp_remote_retrieve_header($response, 'icy-metaint');
        if ($metaInt <= 0) {
            return false;
        }
        if ($metaInt > 65536) {
            return null;
        }
        $body = (string) wp_remote_retrieve_body($response);
        if (strlen($body) <= $metaInt) {
            return null;
        }
        $metaLen = ord($body[$metaInt]) * 16;
        $metaData = (string) substr($body, $metaInt + 1, $metaLen);
        if (strlen($metaData) < $metaLen) {
            return null;
        }
        if (preg_match("/StreamTitle='(.*?)';/", $metaData, $matches)) {
            return $matches[1];
        }
        return false;
    }

    function getIcyMetadata($url, $allowed_domains = [])
    {
        $url = sanitize_url($url);
        if (!$this->isSafeTarget($url)) {
            return false;
        }

        // First the WordPress HTTP API. It reads Icecast and Shoutcast v2 streams. null means it could not read this
        // server's answer (Shoutcast v1 answers "ICY 200 OK"); only then the PHP stream below is used.
        $title = $this->getIcyMetadataHttp($url, $allowed_domains);
        if ($title !== null) {
            return $title;
        }
        $opts = [
            "http" => [
                "method" => "GET",
                "header" => "Icy-MetaData:1\r\n",
                "timeout" => 10,
                // Redirects are not followed blindly: each one is checked below.
                "follow_location" => 0,
                "max_redirects" => 0,
                "ignore_errors" => true,
            ]
        ];
        $context = stream_context_create($opts);
        // Fallback only: a PHP stream reads Shoutcast v1 servers, which answer "ICY 200 OK" that the WordPress HTTP API
        // cannot read. Only stream hosts allowed in the plugin settings get here (see Ajax::getStreamData()).
        // phpcs:disable WordPress.WP.AlternativeFunctions
        // A stream host that is down is normal here: return false instead of printing a PHP warning.
        set_error_handler(function () { // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- not debug code: only hides the warning of one fopen() call, restored right after.
            return true;
        });
        $fp = fopen($url, 'r', false, $context);
        restore_error_handler();

        if (!$fp) {
            return false;
        }

        $metaInt = 0;
        // The response headers of the stream (the $http_response_header variable is deprecated in PHP 8.5).
        $meta = stream_get_meta_data($fp);
        $headers = isset($meta['wrapper_data']) && is_array($meta['wrapper_data']) ? $meta['wrapper_data'] : [];

        // A redirect is followed only to an allowed stream host on a public address (at most 3 times).
        $status = isset($headers[0]) && is_string($headers[0]) && preg_match('#^\S+\s+(\d{3})#', $headers[0], $m) ? (int) $m[1] : 200;
        if ($status >= 300 && $status < 400) {
            fclose($fp);
            $location = '';
            foreach ($headers as $header) {
                if (is_string($header) && stripos($header, 'location:') === 0) {
                    $location = trim(substr($header, 9));
                }
            }
            if ($location === '' || $this->redirects >= 3) {
                return false;
            }
            $base = wp_parse_url($url);
            if (strpos($location, '//') === 0) {
                $location = $base['scheme'] . ':' . $location;
            } elseif (strpos($location, '/') === 0) {
                $location = $base['scheme'] . '://' . $base['host'] . (isset($base['port']) ? ':' . $base['port'] : '') . $location;
            } elseif (!preg_match('#^https?://#i', $location)) {
                return false;
            }
            if (!\H5APPlayer\Helper\Functions::isDomainAllowed($location, $allowed_domains)) {
                return false;
            }
            $this->redirects++;
            return $this->getIcyMetadata($location, $allowed_domains);
        }
        if ($status >= 400) {
            fclose($fp);
            return false;
        }
        foreach ($headers as $header) {
            if (!is_string($header)) {
                continue;
            }
            if (stripos($header, "icy-metaint:") !== false) {
                $metaInt = (int) trim(substr($header, 12));
                break;
            }
        }

        if ($metaInt === 0) {
            fclose($fp);
            return false;
        }

        // Read stream to metadata interval
        $data = fread($fp, $metaInt);
        $metaLen = ord(fread($fp, 1)) * 16;
        $metaData = fread($fp, $metaLen);
        fclose($fp);
        // phpcs:enable WordPress.WP.AlternativeFunctions

        if (preg_match("/StreamTitle='(.*?)';/", $metaData, $matches)) {
            return $matches[1]; // e.g., "Artist - Song Title"
        }

        return false;
    }
}
