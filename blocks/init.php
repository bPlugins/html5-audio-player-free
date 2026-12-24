<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action('init', function () {
    wp_register_script(
        'h5ap-existing-editor',
        plugins_url('existing.js', __FILE__),
        array('wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-core-data', 'wp-data', 'wp-i18n', 'wp-server-side-render'),
        H5AP_VERSION,
        true
    );
    wp_set_script_translations('h5ap-existing-editor', 'html5-audio-player');
    register_block_type('h5ap/existing', [
        'api_version'     => 3,
        'attributes'      => [
            'selectedPlayer' => ['type' => 'string', 'default' => 'empty'],
            'contentAlign'   => ['type' => 'string', 'default' => 'left'],
        ],
        'editor_script'   => 'h5ap-existing-editor',
        'render_callback' => 'h5ap_pro_render_h5ap_block_free_existing',
    ]);
});

function h5ap_pro_render_h5ap_block_free_existing($attributes){
    $contentAlign = isset($attributes['contentAlign']) ? $attributes['contentAlign'] : 'left';
    $selectedPlayer = isset($attributes['selectedPlayer']) ? $attributes['selectedPlayer'] : 'empty';

    // The value goes into a style attribute: allow only real alignments.
    if (!in_array($contentAlign, array('left', 'center', 'right', 'justify'), true)) {
        $contentAlign = 'left';
    }

    // The block's HTML is returned to WordPress, not printed. The player markup comes from the [h5ap_player]
    // shortcode function, which escapes it where it is built.
    $html = '<div class="h5ap_block_free_existing" style="text-align:' . esc_attr($contentAlign) . ';">';

    if ('empty' == $selectedPlayer || !$selectedPlayer) {
        if (current_user_can('edit_posts')) {
            $html .= esc_html__('No Audio Player is Selected', 'html5-audio-player');
        }
    } else {
        $html .= h5ap_player_shortcode(array('id' => absint($selectedPlayer)));
    }

    return $html . '</div>';
}
