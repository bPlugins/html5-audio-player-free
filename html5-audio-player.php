<?php
/*
 * Plugin Name: HTML5 Audio Player - The Ultimate No-Code Podcast, MP3 & Audio Player
 * Plugin URI:  https://bplugins.com/products/html5-audio-player/
 * Description: You can easily integrate html5 audio player in your WordPress website using this plugin.
 * Version: 2.11.2
 * Requires at least: 6.5
 * Requires PHP: 7.1
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: html5-audio-player
 */

if (!defined('ABSPATH')) {
    exit;
}

if (function_exists('h5ap_fs')) {
	// The Pro version is already loaded: this is the free version (Freemius's setting for a free build).
	h5ap_fs()->set_basename(false, __FILE__);
} else {
	define('H5AP_PLUGIN_DIR', plugin_dir_url(__FILE__));
	define('H5AP_PLUGIN_PATH', plugin_dir_path(__FILE__));
	define('H5AP_VERSION', '2.11.2');

	// The analytics cleanup is scheduled again on the next load after reactivation.
	register_deactivation_hook(__FILE__, function () {
		wp_clear_scheduled_hook('h5ap_analytics_daily');
	});

	if (file_exists(dirname(__FILE__) . '/vendor/autoload.php')) {
		require_once(dirname(__FILE__) . '/vendor/autoload.php');
	}

	if (file_exists(dirname(__FILE__) . '/inc/functions.php')) {
		require_once(dirname(__FILE__) . '/inc/functions.php');
	}

	if (!class_exists('CSF')) {
		require_once(dirname(__FILE__) . '/vendor/codestar-framework/codestar-framework.php');
	}

	if (! function_exists('h5ap_fs')) {
		// Create a helper function for easy SDK access.
		function h5ap_fs(){
			global $h5ap_fs;

			if (! isset($h5ap_fs)) {
			// Include Freemius SDK.
			// SDK is auto-loaded through composer
				$h5ap_fs = fs_dynamic_init(array(
					'id'                  => '14260',
					'slug'                => 'html5-audio-player',
					'type'                => 'plugin',
					'public_key'          => 'pk_ea4da01be073820a5edf59346b675',
					'is_premium'          => false,
					'premium_slug'        => 'html5-audio-player-pro',
					'premium_suffix'      => 'Pro',
					'has_premium_version' => true,
					'has_addons'          => false,
					'has_paid_plans'      => true,
					'has_affiliation'     => false,
					'menu'                => array(
						'slug'           => 'html5-audio-player',
						// The opt-in replaces only the plugin's main page; Settings, Analytics and the players stay reachable before it is answered.
						'override_exact' => true,
						'support'        => false,
						'contact'        => false,
						'affiliation'      => false,
						// Freemius's own pricing page loads remote scripts; the Help & Demos page has the pricing table.
						'pricing'        => false,
					),
				));
			}

			return $h5ap_fs;
		}

		// Init Freemius.
		h5ap_fs();
		// Signal that SDK was initiated.
		do_action('h5ap_fs_loaded');

		// Freemius's notices (the opt-in reminder and account messages) show only on this plugin's own screens and on
		// the Plugins screen, not on every admin page.
		h5ap_fs()->add_filter('show_admin_notice', function ($show, $msg) {
			if (!$show || !function_exists('get_current_screen')) {
				return $show;
			}
			$screen = get_current_screen();
			if (!$screen) {
				return $show;
			}
			return in_array($screen->id, ['plugins', 'plugins-network'], true)
				|| in_array($screen->post_type, ['audioplayer', 'radioplayer'], true)
				|| strpos($screen->id, 'html5-audio-player') !== false;
		}, 10, 2);

		// Freemius forgets a "Skip" when the same version is activated again and shows the opt-in once more. The choice is
		// read before Freemius's own activation code (priority 10) and given back after it.
		$h5ap_activate_hook = 'activate_' . plugin_basename(__FILE__);
		add_action($h5ap_activate_hook, function () {
			$GLOBALS['h5ap_fs_skipped'] = h5ap_fs()->is_anonymous();
		}, 5);
		add_action($h5ap_activate_hook, function () {
			if (!empty($GLOBALS['h5ap_fs_skipped']) && !h5ap_fs()->is_registered() && !h5ap_fs()->is_anonymous()) {
				h5ap_fs()->skip_connection();
			}
			// Activated with WP-CLI: no one is waiting in the browser, so the next admin page is not sent to the opt-in.
			if (defined('WP_CLI') && WP_CLI) {
				delete_transient('fs_plugin_html5-audio-player_activated');
			}
		}, 20);

		// Only the first activation on a site opens the opt-in page; later activations stay on the Plugins screen.
		h5ap_fs()->add_filter('redirect_on_activation', function ($redirect) {
			if (get_option('h5ap_fs_redirected')) {
				return false;
			}
			update_option('h5ap_fs_redirected', 1, false);
			return $redirect;
		});
	}

	if (class_exists('H5APPlayer\\Init')) {
		H5APPlayer\Init::register_services();
	}

	// Pages that a caching plugin saved before this version still point to files and links of the older versions. The
	// common caching plugins are asked to empty their cache once after an update, so visitors get fresh pages.
	add_action('admin_init', function () {
		if (!current_user_can('manage_options') || get_option('h5ap_cache_purged_for') === H5AP_VERSION) {
			return;
		}
		update_option('h5ap_cache_purged_for', H5AP_VERSION, false);
		foreach (array('litespeed_purge_all', 'w3tc_flush_all', 'rocket_clean_domain', 'wp_cache_clear_cache', 'sg_cachepress_purge_cache', 'wpfc_clear_all_cache', 'breeze_clear_all_cache', 'comet_cache_clear_all') as $h5ap_purge) {
			if (strpos($h5ap_purge, 'litespeed') === 0) {
				do_action('litespeed_purge_all'); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- the hook of LiteSpeed Cache, not of this plugin.
			} elseif (function_exists($h5ap_purge)) {
				call_user_func($h5ap_purge);
			}
		}
	});

	add_action('plugins_loaded', function () {
		require_once __DIR__ . '/shortcode/player.php';
		require_once __DIR__ . '/inc/admin.php';
		require_once __DIR__ . '/tinymce/h5ap-tinymce.php';
		require_once(__DIR__ . '/blocks.php');
		require_once(__DIR__ . '/blocks/init.php');
	});


	add_filter( 'plugin_action_links_' . plugin_basename(__FILE__), 'h5ap_add_help_demo_link' );

	function h5ap_add_help_demo_link( $links ) {

		$help_link = '<a href="' . esc_url( admin_url( 'admin.php?page=html5-audio-player-help-demo' ) ) . '" style="color:#FF7A00;font-weight:bold;">' . esc_html__( 'Help & Demos', 'html5-audio-player' ) . '</a>';

		$links[] = $help_link;

		return $links;
	}
	
}


