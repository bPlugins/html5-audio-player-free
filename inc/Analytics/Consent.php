<?php

namespace H5APPlayer\Analytics;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Versions before 2.11 turned Audio Analytics on by default. On a site where it is still on and the admin has not
 * chosen, a notice on the plugin's screens asks once whether to keep it. Counting goes on until the admin answers,
 * and "Turn it off" keeps the recorded data.
 */
class Consent
{
	const OPTION = 'h5ap_analytics_consent_v2';

	public static function register()
	{
		add_action('admin_init', [__CLASS__, 'handle']);
		add_action('admin_notices', [__CLASS__, 'notice']);
		// An admin who saves the settings with Analytics on has chosen it.
		add_action('csf_' . Options::OPTION . '_save_after', [__CLASS__, 'saved']);
	}

	public static function saved($data)
	{
		if (get_option(self::OPTION) === false && Options::enabled()) {
			update_option(self::OPTION, 'on', false);
		}
	}

	public static function handle()
	{
		if (!isset($_GET['h5ap_analytics_consent']) || !is_string($_GET['h5ap_analytics_consent']) || !current_user_can('manage_options')) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- checked below.
			return;
		}
		check_admin_referer('h5ap_analytics_consent');
		$choice = sanitize_key(wp_unslash($_GET['h5ap_analytics_consent'])) === 'off' ? 'off' : 'on';
		if ($choice === 'off') {
			$settings = get_option(Options::OPTION);
			$settings = is_array($settings) ? $settings : array();
			$settings['analytics_enable'] = '0';
			update_option(Options::OPTION, $settings);
		}
		update_option(self::OPTION, $choice, false);
		wp_safe_redirect(remove_query_arg(array('h5ap_analytics_consent', '_wpnonce')));
		exit;
	}

	public static function notice()
	{
		if (!current_user_can('manage_options') || get_option(self::OPTION) !== false || !Options::enabled()) {
			return;
		}
		$screen = function_exists('get_current_screen') ? get_current_screen() : null;
		$own_screen = $screen && (strpos((string) $screen->id, 'html5-audio-player') !== false || in_array($screen->post_type, array('audioplayer', 'radioplayer'), true));
		if (!$own_screen) {
			return;
		}
		$keep = wp_nonce_url(add_query_arg('h5ap_analytics_consent', 'on'), 'h5ap_analytics_consent');
		$off = wp_nonce_url(add_query_arg('h5ap_analytics_consent', 'off'), 'h5ap_analytics_consent');
		printf(
			'<div class="notice notice-info"><p>%1$s</p><p><a class="button button-primary" href="%2$s">%3$s</a> <a class="button" href="%4$s">%5$s</a></p></div>',
			esc_html__('Audio Analytics is on because an earlier version of HTML5 Audio Player turned it on by default. It counts plays and listening time on this site; no cookies are used and IP addresses are not stored.', 'html5-audio-player'),
			esc_url($keep),
			esc_html__('Keep it on', 'html5-audio-player'),
			esc_url($off),
			esc_html__('Turn it off', 'html5-audio-player')
		);
	}
}
