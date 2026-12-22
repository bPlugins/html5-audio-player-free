<?php

namespace H5APPlayer\Core;

if (!defined('ABSPATH')) {
    exit;
}

class Podcast
{
    /**
     * @param bool $use_transient Cache the feed in the database for 12 hours (front end: the URL comes from a saved
     *                            block). The editor preview passes false and uses the object cache only.
     */
    public static function parse_feed($url, $limit = 0, $use_transient = true)
    {
        if (empty($url) || !is_string($url)) {
            return [];
        }

        $limit = max(0, (int) $limit);
        $cache_key = 'h5ap_podcast_feed_v2_' . md5($url . '_' . $limit);
        $cached_data = $use_transient ? get_transient($cache_key) : wp_cache_get($cache_key, 'h5ap');

        if ($cached_data !== false) {
            return $cached_data;
        }

        // Only an http(s) feed on a public host is fetched; any other address is never requested.
        $url = self::valid_url($url);
        if ($url === '') {
            self::store($cache_key, [], 12 * HOUR_IN_SECONDS, $use_transient);
            return [];
        }

        // fetch_feed() loads SimplePie itself; core files must not be included directly.
        $feed = fetch_feed($url);

        if (is_wp_error($feed)) {
            // A feed that cannot be read is not requested again on every page view: the empty result is kept for an hour.
            self::store($cache_key, [], HOUR_IN_SECONDS, $use_transient);
            return [];
        }

        $items = $feed->get_items();
        $tracks = [];

        $channel_poster = $feed->get_image_url();

        $count = 0;
        foreach ($items as $item) {
            if ($limit > 0 && $count >= $limit) {
                break;
            }

            $enclosure = $item->get_enclosure();
            if (!$enclosure || !$enclosure->get_link()) {
                continue;
            }

            $title = $item->get_title();
            $audio_url = $enclosure->get_link();
            $description = wp_strip_all_tags($item->get_description());
            $pub_date = $item->get_date('F j, Y');

            $artist = '';
            $author = $item->get_author();
            if ($author && $author->get_name()) {
                $artist = $author->get_name();
            } else {
                $channel_author = $feed->get_author();
                if ($channel_author && $channel_author->get_name()) {
                    $artist = $channel_author->get_name();
                } else {
                    $artist = $feed->get_title();
                }
            }

            $poster = '';
            $itunes_image = $item->get_item_tags(SIMPLEPIE_NAMESPACE_ITUNES, 'image');
            if (!empty($itunes_image[0]['attribs']['']['href'])) {
                $poster = $itunes_image[0]['attribs']['']['href'];
            } elseif ($channel_poster) {
                $poster = $channel_poster;
            }

            $tracks[] = [
                'title'       => html_entity_decode($title),
                'artist'      => html_entity_decode($artist),
                'source'      => esc_url_raw($audio_url),
                'description' => html_entity_decode($description),
                'date'        => $pub_date,
                'poster'      => $poster ? esc_url_raw($poster) : '',
            ];

            $count++;
        }

        self::store($cache_key, $tracks, 12 * HOUR_IN_SECONDS, $use_transient);

        return $tracks;
    }

    /**
     * The feed address, or '' when it is not an http(s) URL to a public host (core's wp_http_validate_url() check).
     */
    public static function valid_url($url)
    {
        $url = is_string($url) ? trim($url) : '';
        if ($url === '' || !preg_match('#^https?://#i', $url)) {
            return '';
        }
        $url = esc_url_raw($url, ['http', 'https']);
        return ($url !== '' && wp_http_validate_url($url)) ? $url : '';
    }

    private static function store($cache_key, $tracks, $expiration, $use_transient)
    {
        if ($use_transient) {
            set_transient($cache_key, $tracks, $expiration);
        } else {
            wp_cache_set($cache_key, $tracks, 'h5ap', $expiration);
        }
    }
}
