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
    }

    public function css_for_player()
    {
        // Added to the registered handle: it prints only on pages that show a player.
        if (!wp_style_is('h5ap-public', 'registered')) {
            return;
        }

        $css = '
            :where(.wp-block-h5ap-audioplayer, .h5ap_player, .h5ap_standard_player) .mejs-container:has(.plyr) {
                height: auto;
                background: transparent
            }

            :where(.wp-block-h5ap-audioplayer, .h5ap_player, .h5ap_standard_player) .mejs-container:has(.plyr) .mejs-controls {
                display: none
            }';

        wp_add_inline_style('h5ap-public', $css);
    }
}
