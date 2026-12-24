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

        // The stream's title is cached and shown as plain text: keep only text, at most 300 characters.
        return ['trackTitle' => is_string($data) ? mb_substr(sanitize_text_field($data), 0, 300) : ''];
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
     * Reads the song title with the WordPress HTTP API (wp_safe_remote_get()). The target was checked by
     * isSafeTarget() (public address, stream port) and is an allowed stream host. Redirects are checked one by one.
     *
     * Icecast and Shoutcast v2 servers answer HTTP/1.x and work here. A Shoutcast v1 server answers "ICY 200 OK",
     * which the HTTP API cannot read: it shows no "now playing" title.
     *
     * @return string|false Title, or false when there is none.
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
        $collector = function ($data) use (&$buffer, &$found, $limit, $stop_class) {
            $buffer .= (string) $data;
            if ($found === null && preg_match("/StreamTitle='(.*?)';/s", $buffer, $matches)) {
                $found = $matches[1];
            }
            // Ends the request; the HTTP API returns it as a WP_Error.
            if ($found !== null || strlen($buffer) >= $limit) {
                throw new $stop_class('Enough of the stream was read.', 'h5ap_icy_done');
            }
        };
        // Stream servers often use a high port (8000, 8443 …), which the safe HTTP API refuses unless it is allowed.
        // isSafeTarget() allowed only 80, 443 or a port from 1024 up, so only that port is added, for this request.
        $port = (int) wp_parse_url($url, PHP_URL_PORT);
        $allow_port = function ($ports) use ($port) {
            if ($port > 0) {
                $ports[] = $port;
            }
            return $ports;
        };
        // The exception above ends a socket request at once, but cURL keeps reading until the timeout. So this one
        // request uses the HTTP API's socket transport (the Requests "transport" option).
        $socket = class_exists('\\WpOrg\\Requests\\Transport\\Fsockopen') ? '\\WpOrg\\Requests\\Transport\\Fsockopen' : 'Requests_Transport_fsockopen';
        $use_socket = function (&$request_url, &$headers, &$data, &$type, &$options) use ($socket) {
            $options['transport'] = $socket;
        };
        add_action('requests-requests.before_request', $use_socket, 10, 5);
        add_action('requests-request.progress', $collector);
        add_filter('http_allowed_safe_ports', $allow_port);
        $response = wp_safe_remote_get($url, [
            'timeout'             => 10,
            'redirection'         => 0,
            'headers'             => ['Icy-MetaData' => '1'],
            'limit_response_size' => $limit,
        ]);
        remove_filter('http_allowed_safe_ports', $allow_port);
        remove_action('requests-request.progress', $collector);
        remove_action('requests-requests.before_request', $use_socket, 10);

        if ($found !== null) {
            return $found;
        }
        if (is_wp_error($response)) {
            return false;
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
        // A short answer that ended before the request was stopped: read the metadata block from the body.
        $metaInt = (int) wp_remote_retrieve_header($response, 'icy-metaint');
        $body = (string) wp_remote_retrieve_body($response);
        if ($status < 200 || $status >= 300 || $metaInt <= 0 || strlen($body) <= $metaInt) {
            return false;
        }
        $metaData = (string) substr($body, $metaInt + 1, ord($body[$metaInt]) * 16);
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
        return $this->getIcyMetadataHttp($url, $allowed_domains);
    }
}
