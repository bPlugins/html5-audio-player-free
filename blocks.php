<?php
if (!defined('ABSPATH')) {
    return;
}

use H5APPlayer\Helper\Functions;

    class H5AP_Block
    {
        function __construct()
        {
            add_action('init', [$this, 'init']);
            add_action('enqueue_block_assets', [$this, 'enqueue_block_assets']);
            add_action('enqueue_block_editor_assets', [$this, 'enqueue_block_editor_assets']);
        }

        function enqueue_block_editor_assets()
        {
            wp_localize_script('h5ap-audioplayer-editor-script', 'h5apPlayer', [
                'speed' => explode(',', Functions::getSetting('speed', '0.5, 1, 1.5, 2.0, 2.5')),
                'multipleAudio' => (bool) Functions::getSetting('multipleAudio', false),
                'plyrio_js' => H5AP_PLUGIN_DIR . 'assets/js/plyr.min.js',
                'plyr_js' => H5AP_PLUGIN_DIR . 'build/player.js',
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'podcastNonce' => wp_create_nonce('h5ap_parse_podcast_feed'),
            ]);

            // Links used in the block settings, built with admin_url() (works in a subfolder install). Users who
            // cannot manage options get the bplugins.com pricing page and no Settings link.
            $can_manage = current_user_can('manage_options');
            $links = [
                'pricingUrl'   => $can_manage ? admin_url('admin.php?page=html5-audio-player-help-demo#/pricing') : 'https://bplugins.com/products/html5-audio-player/pricing',
                'whitelistUrl' => $can_manage ? admin_url('admin.php?page=html5-audio-player-settings#tab=white-list-stream-url') : '',
            ];
            foreach (['h5ap-audioplayer-editor-script', 'h5ap-audioplaylist-editor-script', 'h5ap-radio-player-editor-script'] as $handle) {
                if (wp_script_is($handle, 'registered')) {
                    wp_add_inline_script($handle, 'window.h5apEditorLinks = ' . wp_json_encode($links) . ';', 'before');
                }
            }
        }

        function enqueue_block_assets()
        {
            // plyrio library 
            wp_register_script('h5ap-plyr', H5AP_PLUGIN_DIR . 'assets/js/plyr.min.js', array(), '3.8.5', false);
            wp_register_style('h5ap-plyr', H5AP_PLUGIN_DIR . 'assets/css/plyr.css', array(), '3.8.5', 'all');
            h5ap_register_plyr_alias();

            // In the block editor too, Plyr takes its icons and blank video from the plugin, not from cdn.plyr.io.
            // (The front end gets the same from EnqueueAssets::publicAssets().)
            if (is_admin() && class_exists('\H5APPlayer\Services\EnqueueAssets')) {
                wp_localize_script('h5ap-plyr', 'h5apPlyrAssets', \H5APPlayer\Services\EnqueueAssets::plyrAssetUrls());
                wp_add_inline_script('h5ap-plyr', \H5APPlayer\Services\EnqueueAssets::plyrDefaultsScript('h5apPlyrAssets'));
            }
        }

        function init() {
            register_block_type(__DIR__ . '/build/blocks/audioplayer');
            register_block_type(__DIR__ . '/build/blocks/audioplaylist');
            register_block_type(__DIR__ . '/build/blocks/radio-player');
        }
    }

    new H5AP_Block();
