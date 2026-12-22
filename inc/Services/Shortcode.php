<?php

namespace H5APPlayer\Services;

if (!defined('ABSPATH')) {
    exit;
}

use H5APPlayer\Helper\Functions;

class Shortcode
{
    protected static $_instance = null;

    public function __construct()
    {
        add_shortcode('h5ap_audio_player', [$this, 'audioPlayer']);
        // The old names keep working for existing content, registered only if no other plugin uses them.
        foreach (array('audio_player', 'bypass_audio_player') as $tag) {
            if (!shortcode_exists($tag)) {
                add_shortcode($tag, [$this, 'audioPlayer']);
            }
        }
        add_shortcode('h5ap_radio_player', [$this, 'radio_player']);
        add_action('init', [$this, 'retired_shortcodes'], 99);
    }

    // [single_button], [h5ap_search_form] and [h5ap_inline_player] are part of the Pro version. Without Pro, posts that still contain them
    // show nothing instead of the raw shortcode text. Registered late and only when Pro has not registered them.
    public function retired_shortcodes()
    {
        foreach (array('single_button', 'h5ap_search_form', 'h5ap_inline_player') as $tag) {
            if (!shortcode_exists($tag)) {
                add_shortcode($tag, '__return_empty_string');
            }
        }
    }

    /**
     * construct function
     */
    function register()
    {
        self::instance();
    }

    /**
     * Create instance function
     */
    static function instance()
    {
        if (self::$_instance === null) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * [audio_player] shotcode
     */
    public function audioPlayer($atts) {
        $h5ap_atts = shortcode_atts($this->audio_player_attrs(), $atts);
        $id        = $h5ap_atts['id'];
        $file      = $h5ap_atts['file'];
        $src       = $h5ap_atts['src'];
        $width     = $h5ap_atts['width'];
        $controls  = $h5ap_atts['controls'];
        $preload   = $h5ap_atts['preload'];
        $repeat    = $h5ap_atts['repeat'];
        $shuffle   = $h5ap_atts['shuffle'];
        $lazy_load = $h5ap_atts['lazy_load'];

        if (empty($file) && absint($id)) {
            // The audio file saved on a post: only from a post the visitor is allowed to see.
            $source_post = get_post(absint($id));
            if ($source_post && !post_password_required($source_post) && ($source_post->post_status === 'publish' || current_user_can('read_post', $source_post->ID))) {
                $file = get_post_meta($source_post->ID, '_ahp_quick-audio-file', true);
            }
        }

        $width = $width ? $width : Functions::settings('h5ap_player_width', ['width' => '100', 'unit' => '%']);
        $repeat = $repeat ? ($repeat === 'true' ? ' loop' : '')  : (Functions::settings('h5ap_repeat', 'loop') === 'loop' ? ' loop ' : '');
        $autoplay = Functions::settings('h5ap_autoplay', '0') === '1';
        $muted = Functions::settings('h5ap_muted', '0') === '1';
        $preload = $preload ? $preload : Functions::settings('h5ap_preload', 'metadata');
        // Seek time has no setting in the free version.
        $stime = 10;

        if (isset($lazy_load) && $lazy_load !== '') {
            if ($lazy_load === 'on' || $lazy_load === 'true' || $lazy_load === '1' || $lazy_load === 1 || $lazy_load === true) {
                $lazy_load_val = 'on';
            } elseif ($lazy_load === 'off' || $lazy_load === 'false' || $lazy_load === '0' || $lazy_load === 0 || $lazy_load === false) {
                $lazy_load_val = 'off';
            } else {
                $lazy_load_val = 'default';
            }
        } else {
            $lazy_load_val = 'default';
        }

        if ($file) {
            $src = $file;
        }

        if (empty($src)) {
            return false;
        }

        if (is_array($width) && isset($width['width'])) {
            if ($width['width'] === 0) {
                $width = '100%';
            } else {
                $width = $width['width'] . $width['unit'];
            }
        }

        // Shortcode attributes come from post authors (contributor+), allow only known-safe values.
        if (!preg_match('/^\d+(\.\d+)?(px|%|em|rem|vw)?$/', (string) $width)) {
            $width = '100%';
        }
        if (!in_array($preload, ['auto', 'metadata', 'none'], true)) {
            $preload = 'metadata';
        }
        // Match the skin case-insensitively (e.g. skin="fusion" => "Fusion"), unknown skins fall back to Default.
        $skins = ['Default', 'Fusion', 'Stamp', 'Wave'];
        $skin_map = array_combine(array_map('strtolower', $skins), $skins);
        $skin = $skin_map[strtolower(trim((string) ($atts['skin'] ?? '')))] ?? 'Default';

        $code_controls = $controls ? explode(',', $controls) : null;
        $final_controls = [];

        // Only the controls of the free player (the same ones the block and the player screen offer). Restart,
        // Rewind, Fast Forward and Download are Pro controls, so they are not read here.
        $free_controls = ['play', 'progress', 'current-time', 'duration', 'mute', 'volume', 'settings'];
        if (is_array($code_controls)) {
            foreach ($code_controls as $control) {
                $control = trim($control);
                if (in_array($control, $free_controls, true)) {
                    array_push($final_controls, $control);
                }
            }
        }

        // return $width;

        $controls = $final_controls ? $final_controls : Functions::settings('h5ap_controls', ['play', 'progress', 'current-time', 'mute', 'volume', 'settings']);
        $shuffle = $shuffle ? ($shuffle === 'true') : (Functions::settings('h5ap_shuffle', '0') === '1');


        $block  = [
            'blockName' => 'h5ap/audioplayer',
            'attrs' => [
                'source'        => $src,
                'controls' => array_fill_keys($controls, true),
                'width' => $width,
                'seekTime' => $stime,
                'repeat' => (bool)$repeat,
                'shuffle' => (bool)$shuffle,
                'skin' => $skin,
                'hideThumbnail' => isset($atts['thumbnail']) && in_array(strtolower((string) $atts['thumbnail']), array('false', '0', 'no', 'hide'), true),
                'autoplay' => $autoplay,
                'muted' => $muted,
                'preload' => $preload,
                // A start time offset is a Pro feature; the free player starts at the beginning.
                'startTime' => 0,
                'lazyLoad' => $lazy_load_val,
                'options' => [
                    'volume' => 0.5
                ]
            ]
        ];

        return render_block($block);
    }

    function audio_player_attrs() {
        return array(
            'id' => null,
            'file' => null,
            'src' => null,
            'width' => null,
            'controls' => null,
            // 'skin' => 'Default',
            'preload' => null,
            'repeat' => null,
            'shuffle' => null,
            'start_time' => 0,
            'lazy_load' => null,
        );
    }

    /**
     * [audio_player] shotcode
     */
    public function radio_player($atts)
    {
        $h5ap_atts = shortcode_atts(array(
            'id' => null,
        ), $atts);
        $id = $h5ap_atts['id'];

        $post_id = absint($id);
        $post = $post_id ? get_post($post_id) : null;
        if (!$post) {
            return '';
        }

        if ($post->post_type !== 'radioplayer') {
            return '';
        }

        if (post_password_required($post)) {
            return get_the_password_form($post);
        }

        // Render only this plugin's Radio Player block from the saved post, never any other block.
        $radio_block = null;
        foreach (parse_blocks((string) $post->post_content) as $parsed) {
            if (isset($parsed['blockName']) && $parsed['blockName'] === 'h5ap/radio-player') {
                $radio_block = $parsed;
                break;
            }
        }
        if (!$radio_block) {
            return '';
        }
        $radio_block['attrs']['analyticsRef'] = (int) $post->ID;

        switch ($post->post_status) {
            case 'publish':
                return render_block($radio_block);
            case 'private':
                if (current_user_can('read_post', $post_id)) {
                    return render_block($radio_block);
                }
                return '';
            case 'draft':
            case 'pending':
            case 'future':
                if (current_user_can('edit_post', $post_id)) {
                    return render_block($radio_block);
                }
                return '';
            default:
                return '';
        }
    }
}
