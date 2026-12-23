<?php

namespace H5APPlayer\Services;

if (!defined('ABSPATH')) {
    exit;
}

use H5APPlayer\Helper\LocalizeScript;
use H5APPlayer\Helper\Functions;

class EnqueueAssets
{
    protected static $_instance = null;

    /**
     * construct function
     */
    public function register()
    {
        add_action("wp_enqueue_scripts", [$this, 'publicAssets']);
        add_action("wp_enqueue_scripts", [$this, 'skipUnusedBlockStyles'], 100);
        add_action("admin_enqueue_scripts", [$this, 'adminAssets']);
        add_action('elementor/preview/enqueue_scripts', [$this, 'elementorPreviewAssets']);
    }

    /**
     * Create instance function
     */
    public static function instance()
    {
        if (self::$_instance === null) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Public Assets
     */
    public function publicAssets() {
        // A style handle without a file: the plugin's small front-end rules are added to it inline.
        // Nothing is enqueued here. The files load only on pages that show a player: every player (block,
        // shortcode, Elementor widget) loads Plyr, and Plyr depends on these handles.
        wp_register_style('h5ap-public', false, array(), H5AP_VERSION);
        // Old iOS devices (12 and below): show the native controls of audio elements that Plyr did not take over.
        wp_register_script('h5ap-legacy-ios', H5AP_PLUGIN_DIR . 'assets/js/legacy-ios.js', array(), H5AP_VERSION, true);
        wp_register_script('h5ap-plyr', H5AP_PLUGIN_DIR . 'assets/js/plyr.min.js', array('jquery'), H5AP_VERSION, false);

        // Transcript script/style: registered here, enqueued only when a transcript is shown.
        \H5APPlayer\Helper\Transcript::register_assets();

        wp_register_style('h5ap-plyr', H5AP_PLUGIN_DIR . 'assets/css/plyr.css', array(), H5AP_VERSION, 'all');
        // The block code may have registered Plyr first, so the dependencies are added to whichever registration won.
        self::addDependency(wp_styles(), 'h5ap-plyr', 'h5ap-public');
        self::addDependency(wp_scripts(), 'h5ap-plyr', 'h5ap-legacy-ios');
        h5ap_register_plyr_alias();

        $h5ap_settings = [
            'speed' => explode(',', Functions::getSetting('speed', '0.5, 1, 1.5, 2.0, 2.5')),
            'multipleAudio' => (bool) Functions::getSetting('multipleAudio', false),
            'lazyLoad' => (bool) Functions::getSetting('h5ap_lazy_load', false),
            'plyrio_js' => H5AP_PLUGIN_DIR . 'assets/js/plyr.min.js',
            'plyrio_css' => H5AP_PLUGIN_DIR . 'assets/css/plyr.css',
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'options' => [
                'controls' => Functions::getSetting('h5ap_controls', []),
                'preload' => Functions::getSetting('h5ap_preload', 'metadata'),
                'seekTime' => 10,
                'loop' => ['active' => Functions::getSetting('h5ap_repeat', false) === '1'],
            ]
        ];

        $h5ap_settings = array_merge($h5ap_settings, self::plyrAssetUrls());

        // Exposed on the Plyr library script so window.h5apPlayer.ajaxUrl
        // (used to build the Google Drive proxy URL) is available wherever Plyr loads.
        wp_localize_script('h5ap-plyr', 'h5apPlayer', $h5ap_settings);

        // Plyr takes its icons and blank video from the plugin, not from cdn.plyr.io. The icons stay in the page (not
        // referenced from the file), as before, because the player skins point at them with #plyr-play and so on.
        wp_add_inline_script('h5ap-plyr', self::plyrDefaultsScript('h5apPlayer'));

        if ( Functions::getSetting('h5ap_loading_spinner', true, true) ) {
            $this->loadingSpinner();
        }
    }

    /**
     * Classic themes: WordPress loads the style of every registered block on every page. Our block styles (and Plyr,
     * which they need) are taken off again when the page shows no player. A player that renders anyway (a widget,
     * a template) adds them back when it renders, as WordPress does for every block.
     */
    public function skipUnusedBlockStyles() {
        if (is_admin() || wp_should_load_separate_core_block_assets() || $this->pageMayShowPlayer()) {
            return;
        }
        foreach (array('h5ap-audioplayer-style', 'h5ap-audioplaylist-style', 'h5ap-radio-player-style', 'h5ap-plyr') as $handle) {
            wp_dequeue_style($handle);
        }
    }

    /**
     * True when a post on this page, or a block widget, has one of the plugin's blocks or shortcodes.
     */
    private function pageMayShowPlayer() {
        $contents = array();
        global $wp_query;
        if ($wp_query instanceof \WP_Query && !empty($wp_query->posts)) {
            foreach ($wp_query->posts as $post) {
                if ($post instanceof \WP_Post) {
                    // Pages built with Elementor load the widget's files through Elementor.
                    if (get_post_meta($post->ID, '_elementor_edit_mode', true) === 'builder') {
                        return true;
                    }
                    $contents[] = $post->post_content;
                }
            }
        }
        foreach (array('widget_block' => 'content', 'widget_text' => 'text', 'widget_custom_html' => 'content') as $option => $key) {
            $widgets = get_option($option);
            if (is_array($widgets)) {
                foreach ($widgets as $widget) {
                    if (is_array($widget) && isset($widget[$key]) && is_string($widget[$key])) {
                        $contents[] = $widget[$key];
                    }
                }
            }
        }
        $tags = array('h5ap_player', 'player', 'h5ap_audio_player', 'audio_player', 'bypass_audio_player', 'h5ap_radio_player');
        foreach ($contents as $content) {
            // A reusable block (synced pattern) may hold a player.
            if (strpos($content, '<!-- wp:h5ap/') !== false || strpos($content, '<!-- wp:block ') !== false) {
                return true;
            }
            foreach ($tags as $tag) {
                if (has_shortcode($content, $tag)) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Adds $dependency to a registered script or style handle, once.
     */
    private static function addDependency($dependencies, $handle, $dependency) {
        $item = $dependencies->query($handle, 'registered');
        if ($item && !in_array($dependency, $item->deps, true)) {
            $item->deps[] = $dependency;
        }
    }

    /**
     * Plyr loads its icon sprite and a blank video from cdn.plyr.io unless told otherwise. Both files are in the
     * plugin, so visitors' browsers make no request to an outside server (GDPR, and WordPress.org does not allow
     * files loaded from a third-party CDN). The filters let a site point them somewhere else.
     */
    /**
     * Inline script that makes Plyr use the plugin's icons and blank video. $object is the name of the
     * localized JS object that holds plyrIconUrl and plyrBlankVideo (see plyrAssetUrls()).
     */
    public static function plyrDefaultsScript($object) {
        // The URLs are also written into the script itself, because the block editor's iframe gets the inline script but not the localized object.
        return '(function(){var c=window.' . $object . '||' . wp_json_encode(self::plyrAssetUrls()) . ',p=window.Plyr;if(!p||!p.defaults){return;}if(c.plyrBlankVideo){p.defaults.blankVideo=c.plyrBlankVideo;}if(!c.plyrIconUrl){return;}p.defaults.loadSprite=false;var load=function(){if(!document.getElementById("sprite-plyr")){p.loadSprite(c.plyrIconUrl,"sprite-plyr");}};if(document.body){load();}else{document.addEventListener("DOMContentLoaded",load);}})();';
    }

    public static function plyrAssetUrls() {
        $base = H5AP_PLUGIN_DIR . 'assets/plyr/';
        $urls = [
            'plyrIconUrl'    => apply_filters('h5ap_plyr_icon_url', $base . 'plyr.svg'),
            'plyrBlankVideo' => apply_filters('h5ap_plyr_blank_video', $base . 'blank.mp4'),
        ];

        // On the same site, use the path without the host: Plyr fetches the icons with JavaScript, and a path
        // keeps that request on the page's own address even when a plugin rewrites asset URLs to a CDN host.
        $home_host = wp_parse_url(home_url(), PHP_URL_HOST);
        foreach ($urls as $key => $url) {
            if (is_string($url) && wp_parse_url($url, PHP_URL_HOST) === $home_host) {
                $urls[$key] = wp_make_link_relative($url);
            }
        }

        return $urls;
    }

    /**
     * Spinner on the play button while the audio is still loading after play is pressed.
     * Printed next to the Plyr script, so it is only on pages that have a player.
     */
    protected function loadingSpinner() {
        $dir = H5AP_PLUGIN_PATH . 'assets/';
        $script = is_readable($dir . 'js/loading-spinner.js') ? file_get_contents($dir . 'js/loading-spinner.js') : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local plugin file.
        $style = is_readable($dir . 'css/loading-spinner.css') ? file_get_contents($dir . 'css/loading-spinner.css') : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local plugin file.

        if ($script) {
            wp_add_inline_script('h5ap-plyr', $script);
        }
        if ($style) {
            wp_add_inline_style('h5ap-public', $style);
        }
    }

    /**
     * Elementor editor preview: load the block players' scripts and styles up front, so a player added
     * while editing (for example a Shortcode widget with [player]) can start without a page reload.
     */
    public function elementorPreviewAssets() {
        foreach (\WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block_type) {
            if (strpos($name, 'h5ap/') !== 0) {
                continue;
            }
            foreach ((array) $block_type->view_script_handles as $handle) {
                wp_enqueue_script($handle);
            }
            foreach ((array) $block_type->style_handles as $handle) {
                wp_enqueue_style($handle);
            }
        }
    }

    /**
     * Admin Assets
     */
    public function adminAssets($screen) {
        $current_screen = get_current_screen();

        if (strpos($screen, 'html5-audio-player') !== false || (isset($current_screen->post_type) && ($current_screen->post_type === 'audioplayer' || $current_screen->post_type === 'radioplayer'))) {
            // Sidebar submenu styles: only on the plugin's own screens (its pages, players, radio players and their
            // categories and tags). Elsewhere the menu keeps the WordPress look.
            wp_enqueue_style('h5ap-admin-menu', H5AP_PLUGIN_DIR . 'assets/css/admin-menu.css', array(), H5AP_VERSION);

            // Menu colour theme on top of admin-menu.css. Return false from this filter (or delete the file) to get the previous look back.
            $menu_theme_path = H5AP_PLUGIN_PATH . 'assets/css/admin-menu-theme.css';
            if (apply_filters('h5ap_admin_menu_theme', true) && file_exists($menu_theme_path)) {
                wp_enqueue_style('h5ap-admin-menu-theme', H5AP_PLUGIN_DIR . 'assets/css/admin-menu-theme.css', array('h5ap-admin-menu'), H5AP_VERSION);
            }

            wp_register_style('h5ap-admin', false, array(), H5AP_VERSION);
            wp_enqueue_style('h5ap-admin');
            wp_enqueue_style('h5ap-metabox-fields', H5AP_PLUGIN_DIR . 'assets/css/metabox-fields.css', array('h5ap-admin'), H5AP_VERSION);
            wp_enqueue_script('h5ap-autoplay-mute', H5AP_PLUGIN_DIR . 'assets/js/autoplay-mute.js', array('jquery'), H5AP_VERSION, true);
            
            // player assets for preview and sticky player logic
            wp_enqueue_style('h5ap-plyr', H5AP_PLUGIN_DIR . 'assets/css/plyr.css', array(), H5AP_VERSION);
            wp_enqueue_style('h5ap-player', H5AP_PLUGIN_DIR . 'build/player.css', array(), H5AP_VERSION);

            wp_enqueue_script('h5ap-admin',  H5AP_PLUGIN_DIR . 'build/admin.js', array('jquery'), H5AP_VERSION, true);
            wp_enqueue_script('h5ap-plyr', H5AP_PLUGIN_DIR . 'assets/js/plyr.min.js', array('jquery'), H5AP_VERSION, false);
            wp_enqueue_script('h5ap-player', H5AP_PLUGIN_DIR . 'build/player.js', array('jquery', 'h5ap-plyr'), H5AP_VERSION, true);

            // Here too, Plyr takes its icons and blank video from the plugin, not from cdn.plyr.io (once, if the block editor has not done it).
            $plyr_data = wp_scripts()->get_data('h5ap-plyr', 'data');
            if (!is_string($plyr_data) || strpos($plyr_data, 'h5apPlyrAssets') === false) {
                wp_localize_script('h5ap-plyr', 'h5apPlyrAssets', self::plyrAssetUrls());
                wp_add_inline_script('h5ap-plyr', self::plyrDefaultsScript('h5apPlyrAssets'));
            }

            wp_localize_script('h5ap-admin', 'h5apAdmin', array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'transcript' => array(
                    'import'   => __('Import SRT / VTT file', 'html5-audio-player'),
                    'tooBig'   => __('This file is larger than 2 MB. Please choose a smaller SRT or VTT file.', 'html5-audio-player'),
                    'imported' => __('Imported. Click Update to save.', 'html5-audio-player'),
                    'proUrl'   => \H5APPlayer\Helper\Transcript::pro_url(),
                    'aiNote'     => __('Writing the transcript from the audio with AI is available in the Pro version.', 'html5-audio-player'),
                    'aiNoteLink' => __('Learn more', 'html5-audio-player'),
                ),
            ));

            // Expose player settings (incl. ajaxUrl) on the admin player/Plyr scripts so the
            // CPT (dashboard) preview can build the Google Drive proxy URL just like the frontend.
            $h5ap_admin_player_settings = [
                'speed' => explode(',', Functions::getSetting('speed', '0.5, 1, 1.5, 2.0, 2.5')),
                'multipleAudio' => (bool) Functions::getSetting('multipleAudio', false),
                'lazyLoad' => (bool) Functions::getSetting('h5ap_lazy_load', false),
                'ajaxUrl' => admin_url('admin-ajax.php'),
            ];
            wp_localize_script('h5ap-plyr', 'h5apPlayer', $h5ap_admin_player_settings);
            wp_localize_script('h5ap-player', 'h5apPlayer', $h5ap_admin_player_settings);
            wp_enqueue_style('h5ap-help', H5AP_PLUGIN_DIR . 'admin/css/style.css', array(), H5AP_VERSION);
        }

        // Shortcode chip with copy button: player/radio lists and the player edit screen.
        $is_player_screen = isset($current_screen->post_type) && ($current_screen->post_type === 'audioplayer' || $current_screen->post_type === 'radioplayer');
        if ($is_player_screen && in_array($screen, array('edit.php', 'post.php', 'post-new.php'), true)) {
            wp_enqueue_style('h5ap-shortcode-chip', H5AP_PLUGIN_DIR . 'assets/css/shortcode-chip.css', array(), H5AP_VERSION);
            wp_enqueue_script('h5ap-shortcode-chip', H5AP_PLUGIN_DIR . 'assets/js/shortcode-chip.js', array(), H5AP_VERSION, true);
        }

        $settings = get_option('h5ap_settings', []);

        wp_localize_script('h5ap-audioplayer-editor-script', 'h5apEditor', [
            'color' => [
                'primary' => $settings['h5ap_primary_color'] ?? '#4a5464',
                'bg' => $settings['h5ap_background_color'] ?? '#EEEEEE',
            ]
        ]);
    }

}
