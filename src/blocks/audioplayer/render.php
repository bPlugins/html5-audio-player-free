<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

wp_enqueue_style('h5ap-public');
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

use H5APPlayer\Helper\LocalizeScript;

$attributes = h5ap_clean_style_attributes($attributes);

// Without the site owner's own SoundCloud client ID (Settings > SoundCloud), a SoundCloud track plays in
// SoundCloud's official embed player.
if (isset($attributes['source']) && h5ap_is_soundcloud_page_url($attributes['source']) && '' === h5ap_get_soundcloud_client_id()) {
    $h5ap_sc_width = (isset($attributes['width']) && is_string($attributes['width'])) ? $attributes['width'] : '100%';
    echo wp_kses(h5ap_soundcloud_embed_html($attributes['source'], $h5ap_sc_width), h5ap_soundcloud_embed_allowed_html());
    return;
}

if (isset($attributes['source'])) {
    $attributes['source'] = h5ap_resolve_gdrive_url(h5ap_resolve_soundcloud_url($attributes['source']));
}

$default_controls = [
    'restart'      => false,
    'rewind'       => false,
    'play'         => true,
    'fast-forward' => false,
    'progress'     => true,
    'duration'     => false,
    'current-time' => true,
    'mute'         => true,
    'volume'       => true,
    'settings'     => true,
    'download'     => false,
];

if (
    !isset($attributes['controls'])
    || !is_array($attributes['controls'])
    || empty($attributes['controls'])
) {
    $attributes['controls'] = $default_controls;
}

// Plain-text fields are rendered by JS skins; strip any markup coming from post authors.
foreach (['title', 'subtitle', 'artist', 'statusText'] as $h5ap_text_key) {
    if (isset($attributes[$h5ap_text_key]) && is_string($attributes[$h5ap_text_key])) {
        $attributes[$h5ap_text_key] = sanitize_text_field($attributes[$h5ap_text_key]);
    }
}

// Only the value this file needs is read from the block attributes (copying all saved attributes into variables is not safe).
$loader = !empty($attributes['loader']);

$uniqueId = wp_unique_id('h5ap-player-');
$settings = h5ap_get_settings('h5ap_settings');

$attributes['i18n'] = LocalizeScript::translatedText();
$attributes['speed'] = ['selected' => 1, 'speed' => explode(',', $settings('h5ap_speed', '0.5, 0.75, 1, 1.25, 1.5, 1.75, 2, 4, 8'))];
$attributes['multiple_audio'] = $settings('multipleAudio', false) === '1';
$lazy_load_attr = isset($attributes['lazyLoad']) ? $attributes['lazyLoad'] : 'default';
if ($lazy_load_attr === 'default') {
    $lazy_load = $settings('h5ap_lazy_load', '0') === '1';
} else {
    $lazy_load = $lazy_load_attr === 'on';
}
$attributes['lazyLoad'] = $lazy_load;
if (!isset($attributes['bgColor']) && !isset($attributes['textColor']) && isset($attributes['skin'], $attributes['defaultValue'][$attributes['skin']])) {
    $attributes = wp_parse_args($attributes['defaultValue'][$attributes['skin']], $attributes);
}

// The transcript is printed as HTML below the player (readable by search engines), so the JS player doesn't need it.
$h5ap_transcript = (!empty($attributes['showTranscript']) && !empty($attributes['transcript']) && is_array($attributes['transcript'])) ? $attributes['transcript'] : [];
$h5ap_transcript_args = [
    'align'  => $attributes['alignment'] ?? 'left',
    'width'  => (isset($attributes['width']) && is_string($attributes['width'])) ? $attributes['width'] : '100%',
    'search' => ($attributes['transcriptSearch'] ?? true) !== false,
    'open'   => ($attributes['transcriptOpen'] ?? true) !== false,
    'radius' => (int) ($attributes['transcriptRadius'] ?? 0),
    'colors' => $attributes['transcriptColors'] ?? [],
    // Only these skins can be sticky (see Common/AudioPlayer.js); a sticky player shows the transcript in a dock above the bar.
    'sticky' => !empty($attributes['isSticky']) && in_array($attributes['skin'] ?? 'Default', ['Default', 'Fusion', 'Stamp', 'Wave'], true),
];
unset($attributes['transcript'], $attributes['showTranscript'], $attributes['transcriptSearch'], $attributes['transcriptOpen'], $attributes['transcriptRadius'], $attributes['transcriptColors']);

// Signatures for Google Drive / SoundCloud links, so the player script can use the audio proxy.
$h5ap_proxy_sigs = h5ap_collect_proxy_sigs($attributes);
// Track signatures for the listen counter (Analytics), printed once in the footer.
\H5APPlayer\Analytics\Analytics::remember_sources($attributes);
if (!empty($h5ap_proxy_sigs)) {
    $attributes['proxySigs'] = $h5ap_proxy_sigs;
}

$encoded_attributes = esc_attr(wp_json_encode($attributes, JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS));
$wrapper_attributes = get_block_wrapper_attributes(['class' => 'wp-block-h5ap-tailwind']);

// With a transcript, the player and its transcript share one wrapper, so the transcript is as wide as the player's
// column and follows the player's alignment (a block theme would otherwise center it on its own).
// A wide or full-width block keeps its own layout.
$h5ap_group = !empty($h5ap_transcript) && empty($attributes['align']);

?>
<?php if ($h5ap_group) { ?><div class="h5ap-transcript-group"><?php } ?>
<div
    id="<?php echo esc_attr($uniqueId); ?>"
    data-id="<?php echo esc_attr($uniqueId); ?>"
    data-attributes="<?php echo esc_attr($encoded_attributes); ?>"
    <?php $h5ap_ref = class_exists('\H5APPlayer\Analytics\Analytics') ? \H5APPlayer\Analytics\Analytics::ref_id($attributes) : 0; if ($h5ap_ref) { ?>data-h5ap-ref="<?php echo esc_attr($h5ap_ref); ?>"<?php } ?>
    <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
    <?php if ($loader) { ?>
        <div class='h5ap_lp'>
            <div class='bar bar-1'></div>
            <div class='bar bar-1'></div>
        </div>
    <?php } ?>
</div><?php
if (!empty($h5ap_transcript) && class_exists('\\H5APPlayer\\Helper\\Transcript')) {
    echo wp_kses(\H5APPlayer\Helper\Transcript::render($h5ap_transcript, $uniqueId, $h5ap_transcript_args), \H5APPlayer\Helper\Kses::allowed());
}
if ($h5ap_group) {
    echo '</div>';
}
