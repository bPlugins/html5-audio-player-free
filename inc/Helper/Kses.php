<?php

namespace H5APPlayer\Helper;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Allow-lists for wp_kses(), used where the plugin prints markup built by its own helpers
 * (shortcode chip, transcript box, analytics placeholders).
 */
class Kses
{
	private static $allowed = null;

	public function register()
	{
		add_filter('safecss_filter_attr_allow_css', [__CLASS__, 'allow_color_vars'], 10, 2);
	}

	/**
	 * The tags and attributes the plugin's own markup uses, and nothing else.
	 */
	public static function allowed()
	{
		if (self::$allowed !== null) {
			return self::$allowed;
		}

		$common = [
			'class'       => true,
			'id'          => true,
			'style'       => true,
			'title'       => true,
			'role'        => true,
			'hidden'      => true,
			'aria-label'  => true,
			'aria-live'   => true,
			'aria-hidden' => true,
			'aria-expanded' => true,
			'aria-busy'   => true,
			'data-*'      => true,
		];
		$svg_paint = [
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		];

		self::$allowed = [
			'div'     => $common,
			'span'    => $common,
			'i'       => $common,
			'strong'  => $common,
			'code'    => $common,
			'p'       => $common,
			'h1'      => $common,
			'main'    => $common,
			'section' => $common,
			'header'  => $common,
			'ol'      => $common,
			'ul'      => $common,
			'li'      => $common,
			'details' => $common + ['open' => true],
			'summary' => $common,
			'button'  => $common + ['type' => true],
			'input'   => $common + ['type' => true, 'placeholder' => true, 'value' => true],
			'a'       => $common + ['href' => true, 'target' => true, 'rel' => true],
			'svg'     => $common + $svg_paint + ['viewbox' => true, 'width' => true, 'height' => true, 'focusable' => true, 'xmlns' => true],
			'path'    => $svg_paint + ['d' => true],
			'rect'    => $svg_paint + ['x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true],
		];

		return self::$allowed;
	}

	/**
	 * wp_kses() keeps a CSS variable only when its value has no "(", so the transcript's rgba() / hsl() line colours
	 * would be dropped. This allows exactly those: a --h5ap-* variable set to an rgb(a) / hsl(a) colour of numbers.
	 */
	public static function allow_color_vars($allow, $css)
	{
		if ($allow) {
			return $allow;
		}
		return (bool) preg_match('#^--h5ap-[a-z0-9-]+:\s*(rgba?|hsla?)\(\s*[0-9.,%\s/]+\)$#i', trim((string) $css));
	}
}
