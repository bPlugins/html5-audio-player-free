<?php
if (!defined('ABSPATH')) {
    return;
}

use H5APPlayer\Helper\Functions;

if (!class_exists('H5AP_Block')) {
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
        }

        function enqueue_block_assets()
        {
            // plyrio library 
            wp_register_script('bplugins-plyrio', H5AP_PLUGIN_DIR . 'assets/js/plyr.min.js', array(), '3.8.5', false);
            wp_register_style('bplugins-plyrio', H5AP_PLUGIN_DIR . 'assets/css/plyr.css', array(), '3.8.5', 'all');

            // In the block editor too, Plyr takes its icons and blank video from the plugin, not from cdn.plyr.io.
            // (The front end gets the same from EnqueueAssets::publicAssets().)
            if (is_admin() && class_exists('\H5APPlayer\Services\EnqueueAssets')) {
                wp_localize_script('bplugins-plyrio', 'h5apPlyrAssets', \H5APPlayer\Services\EnqueueAssets::plyrAssetUrls());
                wp_add_inline_script('bplugins-plyrio', \H5APPlayer\Services\EnqueueAssets::plyrDefaultsScript('h5apPlyrAssets'));
            }
        }

        function init() {
            register_block_type(__DIR__ . '/build/blocks/audioplayer');
            register_block_type(__DIR__ . '/build/blocks/audioplaylist');
            register_block_type(__DIR__ . '/build/blocks/radio-player');
        }
    }

    new H5AP_Block();
}
