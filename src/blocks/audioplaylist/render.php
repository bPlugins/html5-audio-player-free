<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

use H5APPlayer\Helper\Functions;

$uniqueId = wp_unique_id('h5ap-playlist-');
$settings = h5ap_get_settings('h5ap_settings');

$attributes = h5ap_clean_style_attributes($attributes);
$attributes['multiple_audio'] = $settings('multipleAudio', false) === '1';
$lazy_load_attr = isset($attributes['lazyLoad']) ? $attributes['lazyLoad'] : 'default';
if ($lazy_load_attr === 'default') {
    $lazy_load = $settings('h5ap_lazy_load', '0') === '1';
} else {
    $lazy_load = $lazy_load_attr === 'on';
}
$attributes['lazyLoad'] = $lazy_load;

if (isset($attributes['sourceType']) && $attributes['sourceType'] === 'podcast') {
    $attributes['audios'] = [];
    if (!empty($attributes['podcastRssUrl'])) {
        $limit = isset($attributes['podcastLimit']) ? intval($attributes['podcastLimit']) : 0;
        // A preview through the REST block renderer (any editor can ask for one) uses the object cache only, so it
        // adds no database rows; published pages keep the 12-hour database cache.
        $h5ap_use_transient = !(function_exists('wp_is_serving_rest_request') && wp_is_serving_rest_request());
        $podcast_tracks = \H5APPlayer\Core\Podcast::parse_feed($attributes['podcastRssUrl'], $limit, $h5ap_use_transient);
        if (!empty($podcast_tracks)) {
            $attributes['audios'] = $podcast_tracks;
        }
    }
}

// Transcripts (off unless "Show transcript" is on): one box per track, printed after the player;
// transcript.js shows the box of the track that is playing. Podcast episodes come from the feed, so they have none.
$h5ap_transcript_tracks = (!empty($attributes['showTranscript']) && ($attributes['sourceType'] ?? '') !== 'podcast' && isset($attributes['audios']) && is_array($attributes['audios'])) ? $attributes['audios'] : [];
$h5ap_transcript_width = $attributes['width'] ?? '100%';
if (is_array($h5ap_transcript_width)) {
    $h5ap_transcript_width = isset($h5ap_transcript_width['number'], $h5ap_transcript_width['unit']) ? $h5ap_transcript_width['number'] . $h5ap_transcript_width['unit'] : '100%';
}
$h5ap_transcript_args = [
    'align'  => $attributes['alignment'] ?? 'center',
    'width'  => is_string($h5ap_transcript_width) ? $h5ap_transcript_width : '100%',
    'search' => ($attributes['transcriptSearch'] ?? true) !== false,
    'open'   => ($attributes['transcriptOpen'] ?? true) !== false,
    'radius' => (int) ($attributes['transcriptRadius'] ?? 0),
    'colors' => $attributes['transcriptColors'] ?? [],
];
if (isset($attributes['audios'])) {
    $attributes['audios'] = \H5APPlayer\Helper\Transcript::strip_track_transcripts($attributes['audios']);
    // Only http(s) and relative audio addresses are kept (the download button links to the address).
    if (is_array($attributes['audios'])) {
        foreach ($attributes['audios'] as $h5ap_i => $h5ap_track) {
            if (is_array($h5ap_track) && isset($h5ap_track['source'])) {
                $attributes['audios'][$h5ap_i]['source'] = h5ap_safe_media_url($h5ap_track['source']);
            }
        }
    }
}
unset($attributes['showTranscript'], $attributes['transcriptSearch'], $attributes['transcriptOpen'], $attributes['transcriptRadius'], $attributes['transcriptColors']);

// Signatures for Google Drive links, so the player script can use the audio proxy.
$h5ap_proxy_sigs = h5ap_collect_proxy_sigs($attributes);
// Track signatures for the listen counter (Analytics), printed once in the footer.
\H5APPlayer\Analytics\Analytics::remember_sources($attributes);
if (!empty($h5ap_proxy_sigs)) {
    $attributes['proxySigs'] = $h5ap_proxy_sigs;
}

$wrapper_attributes = get_block_wrapper_attributes(['class' => 'wp-block-h5ap-tailwind']);

// With a transcript, the player and its transcript share one wrapper, so the box is as wide as the player's column.
$h5ap_group = !empty($h5ap_transcript_tracks) && !in_array($attributes['align'] ?? '', ['wide', 'full'], true);

?>
<?php if ($h5ap_group) { ?><div class="h5ap-transcript-group"><?php } ?>
<div
    id="<?php echo esc_attr($uniqueId); ?>"
    <?php $h5ap_ref = class_exists('\H5APPlayer\Analytics\Analytics') ? \H5APPlayer\Analytics\Analytics::ref_id($attributes) : 0; if ($h5ap_ref) { ?>data-h5ap-ref="<?php echo esc_attr($h5ap_ref); ?>"<?php } ?>
    <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
</div>
<?php
// The player script reads the settings from here, not from the markup (see h5ap_print_player_data()).
h5ap_print_player_data($uniqueId, $attributes);
if ($h5ap_transcript_tracks) {
    echo wp_kses(\H5APPlayer\Helper\Transcript::render_playlist($h5ap_transcript_tracks, $uniqueId, $h5ap_transcript_args), \H5APPlayer\Helper\Kses::allowed());
}
if ($h5ap_group) {
    echo '</div>';
}
