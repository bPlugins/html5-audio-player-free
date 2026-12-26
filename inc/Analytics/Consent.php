<?php

namespace H5APPlayer\Analytics;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Versions before 2.11.2 turned Audio Analytics on by default. On such a site counting is paused until the admin
 * chooses (Options::enabled()), and a notice on the plugin's screens asks once whether to turn it on. The data
 * recorded so far is kept either way.
 */
class Consent
{
	const OPTION = 'h5ap_analytics_consent_v2';

	public static function register()
	{
		add_action('admin_init', [__CLASS__, 'handle']);
		add_action('admin_notices', [__CLASS__, 'notice']);
		// Saving the settings records the admin's choice.
		add_action('csf_' . Options::OPTION . '_save_after', [__CLASS__, 'saved']);
	}

	public static function saved($data)
	{
		update_option(self::OPTION, Options::switched_on() ? 'on' : 'off');
	}

	public static function handle()
	{
		// Earlier versions saved the switch as on without asking: show it as off until the admin turns it on.
		if (Options::waiting_for_consent() && Options::switched_on()) {
			$settings = get_option(Options::OPTION);
			$settings = is_array($settings) ? $settings : array();
			// Marks the site as updated from an older version, so the notice stays after the switch is off.
			update_option(Installer::LEGACY_DAYS_OPTION, (string) Options::retention_days(), false);
			$settings['analytics_enable'] = '0';
			update_option(Options::OPTION, $settings);
		}
		if (!isset($_GET['h5ap_analytics_consent']) || !is_string($_GET['h5ap_analytics_consent']) || !current_user_can('manage_options')) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- checked below.
			return;
		}
		check_admin_referer('h5ap_analytics_consent');
		$choice = sanitize_key(wp_unslash($_GET['h5ap_analytics_consent'])) === 'on' ? 'on' : 'off';
		$settings = get_option(Options::OPTION);
		$settings = is_array($settings) ? $settings : array();
		$settings['analytics_enable'] = $choice === 'on' ? '1' : '0';
		update_option(Options::OPTION, $settings);
		update_option(self::OPTION, $choice);
		wp_safe_redirect(remove_query_arg(array('h5ap_analytics_consent', '_wpnonce')));
		exit;
	}

	public static function notice()
	{
		if (!current_user_can('manage_options') || !Options::waiting_for_consent()) {
			return;
		}
		$screen = function_exists('get_current_screen') ? get_current_screen() : null;
		$own_screen = $screen && (strpos((string) $screen->id, 'html5-audio-player') !== false || in_array($screen->post_type, array('audioplayer', 'radioplayer'), true));
		if (!$own_screen) {
			return;
		}
		$on = wp_nonce_url(add_query_arg('h5ap_analytics_consent', 'on'), 'h5ap_analytics_consent');
		$off = wp_nonce_url(add_query_arg('h5ap_analytics_consent', 'off'), 'h5ap_analytics_consent');
		printf(
			'<div class="notice notice-info"><p>%1$s</p><p><a class="button button-primary" href="%2$s">%3$s</a> <a class="button" href="%4$s">%5$s</a></p></div>',
			esc_html__('Audio Analytics is paused. An earlier version of HTML5 Audio Player turned it on by default; it now counts plays and listening time only after you turn it on. The data recorded so far is kept. No cookies are used and IP addresses are not stored. Turn it on?', 'html5-audio-player'),
			esc_url($on),
			esc_html__('Turn it on', 'html5-audio-player'),
			esc_url($off),
			esc_html__('Keep it off', 'html5-audio-player')
		);
	}
}
