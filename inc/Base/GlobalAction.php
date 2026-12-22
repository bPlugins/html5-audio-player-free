<?php

namespace H5APPlayer\Base;

if (!defined('ABSPATH')) {
    exit;
}

class GlobalAction
{

    public function register()
    {
        // Added through the enqueue API, after EnqueueAssets::publicAssets() enqueues 'h5ap-public' (priority 10).
        add_action('wp_enqueue_scripts', [$this, 'css_for_player'], 20);
        add_action('wp_enqueue_scripts', [$this, 'footer_script'], 20);
    }

    public function css_for_player()
    {
        if (!wp_style_is('h5ap-public', 'enqueued')) {
            return;
        }

        $css = '
            .mejs-container:has(.plyr) {
                height: auto;
                background: transparent
            }

            .mejs-container:has(.plyr) .mejs-controls {
                display: none
            }';

        wp_add_inline_style('h5ap-public', $css);
    }

    /**
     * Old iOS devices (12 and below): show the native controls of audio elements that Plyr did not take over.
     */
    public function footer_script()
    {
        wp_enqueue_script('h5ap-legacy-ios', H5AP_PLUGIN_DIR . 'assets/js/legacy-ios.js', [], H5AP_VERSION, true);
    }
}
