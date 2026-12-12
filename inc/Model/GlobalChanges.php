<?php

namespace H5APPlayer\Model;

if (!defined('ABSPATH')) {
    exit;
}

use H5APPlayer\Helper\Functions;
use H5APPlayer\Model\Pipe;

class GlobalChanges
{


	/**
	 * construct function
	 */
	public function register()
	{
		add_action('wp_footer', [$this, 'h5ap_wp_head']);
		// Scripts and styles go through the enqueue API (after EnqueueAssets enqueues 'h5ap-public' at priority 10).
		add_action('wp_enqueue_scripts', [$this, 'addCSS'], 20);
		add_action('wp_enqueue_scripts', [$this, 'single_button_script'], 20);

		add_action('admin_footer', [$this, 'admin_icons']);
		if (is_admin()) {
			add_action('admin_enqueue_scripts', [$this, 'h5ap_hide_publishing_actions']);
		}
	}




	// The player preview on the plugin's own screens needs the icons; other admin screens do not.
	public function admin_icons()
	{
		$screen = function_exists('get_current_screen') ? get_current_screen() : null;
		if (!$screen) {
			return;
		}
		$own_screen = in_array($screen->post_type, array('audioplayer', 'radioplayer'), true) || strpos((string) $screen->id, 'html5-audio-player') !== false;
		if ($own_screen) {
			$this->h5ap_wp_head();
		}
	}

	/**
	 * push repeat and suffle icon in head
	 */
	public function h5ap_wp_head()
	{
?>
		<svg width="0" height="0" class="h5ap_svg_hidden" style="display: none;">
			<symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 511.997 511.997" id="h5ap-exchange">
				<path d="M467.938 87.164L387.063 5.652c-7.438-7.495-19.531-7.54-27.02-.108s-7.54 19.525-.108 27.014l67.471 68.006-67.42 67.42c-7.464 7.457-7.464 19.557 0 27.014 3.732 3.732 8.616 5.598 13.507 5.598s9.781-1.866 13.513-5.591l80.876-80.876c7.443-7.44 7.463-19.495.056-26.965z"></path>
				<path d="M455.005 81.509H56.995c-10.552 0-19.104 8.552-19.104 19.104v147.741c0 10.552 8.552 19.104 19.104 19.104s19.104-8.552 19.104-19.104V119.718h378.905c10.552 0 19.104-8.552 19.104-19.104.001-10.552-8.551-19.105-19.103-19.105zM83.964 411.431l67.42-67.413c7.457-7.457 7.464-19.55 0-27.014-7.463-7.464-19.563-7.464-27.02 0l-80.876 80.869c-7.444 7.438-7.47 19.493-.057 26.963l80.876 81.512a19.064 19.064 0 0013.564 5.649c4.865 0 9.731-1.847 13.456-5.54 7.489-7.432 7.54-19.525.108-27.02l-67.471-68.006z"></path>
				<path d="M454.368 238.166c-10.552 0-19.104 8.552-19.104 19.104v135.005H56.995c-10.552 0-19.104 8.552-19.104 19.104s8.552 19.104 19.104 19.104h397.38c10.552 0 19.104-8.552 19.098-19.104V257.271c-.001-10.552-8.553-19.105-19.105-19.105z"></path>
			</symbol>
		</svg>
		<svg width="0" height="0" class="h5ap_svg_hidden" style="display: none;">
			<symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 477.88 477.88" id="h5ap-shuffle">
				<path d="M472.897 124.269a.892.892 0 01-.03-.031l-.017.017-68.267-68.267c-6.78-6.548-17.584-6.36-24.132.42-6.388 6.614-6.388 17.099 0 23.713l39.151 39.151h-95.334c-65.948.075-119.391 53.518-119.467 119.467-.056 47.105-38.228 85.277-85.333 85.333h-102.4C7.641 324.072 0 331.713 0 341.139s7.641 17.067 17.067 17.067h102.4c65.948-.075 119.391-53.518 119.467-119.467.056-47.105 38.228-85.277 85.333-85.333h95.334l-39.134 39.134c-6.78 6.548-6.968 17.353-.419 24.132 6.548 6.78 17.353 6.968 24.132.419.142-.137.282-.277.419-.419l68.267-68.267c6.674-6.657 6.687-17.463.031-24.136z"></path>
				<path d="M472.897 329.069l-.03-.03-.017.017-68.267-68.267c-6.78-6.548-17.584-6.36-24.132.42-6.388 6.614-6.388 17.099 0 23.712l39.151 39.151h-95.334a85.209 85.209 0 01-56.9-21.726c-7.081-6.222-17.864-5.525-24.086 1.555-6.14 6.988-5.553 17.605 1.319 23.874a119.28 119.28 0 0079.667 30.43h95.334l-39.134 39.134c-6.78 6.548-6.968 17.352-.42 24.132 6.548 6.78 17.352 6.968 24.132.42.142-.138.282-.277.42-.42l68.267-68.267c6.673-6.656 6.686-17.462.03-24.135zM199.134 149.702a119.28 119.28 0 00-79.667-30.43h-102.4C7.641 119.272 0 126.913 0 136.339s7.641 17.067 17.067 17.067h102.4a85.209 85.209 0 0156.9 21.726c7.081 6.222 17.864 5.525 24.086-1.555 6.14-6.989 5.553-17.606-1.319-23.875z"></path>
			</symbol>
		</svg>
	<?php
	}

	/**
	 * add default player color and single play button style
	 */
	public function addCSS()
	{
		if (!wp_style_is('h5ap-public', 'enqueued')) {
			return;
		}

		$primary_color = self::css_color(Functions::getSetting('h5ap_primary_color', '#4f5b5f'), '#4f5b5f');
		$hover_color = self::css_color(Functions::getSetting('h5ap_hover_color', '#1aafff'), '#1aafff');
		$bg_color = self::css_color(Functions::getSetting('h5ap_background_color', '#f5f5f5'), '#f5f5f5');
		// Custom CSS comes from the settings page (manage_options); HTML tags are removed so it can't leave the style tag.
		$custom_css = wp_strip_all_tags((string) Functions::getSetting('h5ap_custom_css', ''));

		$css = '
			span.h5ap_single_button {
				display: inline-flex;
				justify-content: center;
				align-items: center;
			}

			.h5ap_single_button span {
				line-height: 0;
			}

			span#h5ap_single_button span svg {
				cursor: pointer;
			}

			#skin_default .plyr__control,
			#skin_default .plyr__time {
				color: ' . $primary_color . '
			}

			#skin_default .plyr__control:hover {
				background: ' . $hover_color . ';
				color: ' . $bg_color . '
			}

			#skin_default .plyr__controls {
				background: ' . $bg_color . '
			}

			#skin_default .plyr__controls__item input {
				color: ' . $hover_color . '
			}

			.plyr {
				--plyr-color-main: ' . $primary_color . '
			}

			/* Custom Css */
			' . $custom_css;

		wp_add_inline_style('h5ap-public', $css);
	}

	/**
	 * Only a colour value (hex, rgb/rgba, hsl/hsla or a colour name) can reach the style sheet.
	 */
	private static function css_color($value, $fallback)
	{
		$value = trim((string) $value);
		return preg_match('/^[#a-zA-Z0-9(),.%\s-]{1,64}$/', $value) ? $value : $fallback;
	}

	/**
	 * Play/pause behaviour of the single play buttons on the front end.
	 */
	public function single_button_script()
	{
		wp_enqueue_script('h5ap-single-button', H5AP_PLUGIN_DIR . 'assets/js/single-button.js', [], H5AP_VERSION, true);
	}

	// HIDE everything in PUBLISH metabox except Move to Trash & PUBLISH button
	function h5ap_hide_publishing_actions($hook)
	{
		if ('post.php' !== $hook && 'post-new.php' !== $hook) {
			return;
		}
		$screen = function_exists('get_current_screen') ? get_current_screen() : null;
		if (!$screen || !in_array($screen->post_type, ['audioplayer', 'quick_audio_player', 'audiolist'], true)) {
			return;
		}
		wp_register_style('h5ap-publish-box', false, [], H5AP_VERSION);
		wp_enqueue_style('h5ap-publish-box');
		wp_add_inline_style('h5ap-publish-box', '#misc-publishing-actions, #minor-publishing-actions { display: none; }');
	}
}
