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

        $settings = h5ap_get_settings('h5ap_settings', []);
        $dimention = $settings('dimention', ['unit' => 'px', 'width' => '50']);
        $s_unit = isset($dimention['unit']) ? $dimention['unit'] : 'px';
        $s_width = isset($dimention['width']) ? $dimention['width'] : '50';

        // Only a number and a CSS unit can reach the style sheet.
        $s_width = is_numeric($s_width) ? (float) $s_width : 50;
        $s_unit = in_array($s_unit, ['px', '%', 'em', 'rem', 'vw', 'vh'], true) ? $s_unit : 'px';

        $css = '
            .mejs-container:has(.plyr) {
                height: auto;
                background: transparent
            }

            .mejs-container:has(.plyr) .mejs-controls {
                display: none
            }

            .h5ap_all {
                --shadow-color: 197deg 32% 65%;
                border-radius: 6px;
                box-shadow: 0px 0px 9.6px hsl(var(--shadow-color)/.36), 0 1.7px 1.9px 0px hsl(var(--shadow-color)/.36), 0 4.3px 1.8px -1.7px hsl(var(--shadow-color)/.36), -0.1px 10.6px 11.9px -2.5px hsl(var(--shadow-color)/.36);
                margin: 16px auto;
            }

            .h5ap_single_button {
                height: ' . $s_width . $s_unit . ';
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
