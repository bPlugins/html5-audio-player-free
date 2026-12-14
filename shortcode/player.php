<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// [h5ap_player id="…"] is the shortcode the plugin hands out. The old [player] name is kept for content made with
// earlier versions, registered only if no other plugin uses that name.
add_shortcode('h5ap_player', 'h5ap_player_shortcode');
if (!shortcode_exists('player')) {
  add_shortcode('player', 'h5ap_player_shortcode');
}

function h5ap_player_shortcode($atts) {
  $h5ap_atts = shortcode_atts(array(
    'id' => null,
  ), $atts);
  $id = $h5ap_atts['id'];


  $post_id = absint($id);
  $post = $post_id ? get_post($post_id) : null;
  // Only this plugin's saved players can be shown, never other posts.
  if (!$post || $post->post_type !== 'audioplayer') {
    return '';
  }

  // Enqueue necessary assets for the player to function
  wp_enqueue_style('h5ap-public');
  wp_enqueue_style('bplugins-plyrio');
  wp_enqueue_script('bplugins-plyrio');

  // Enqueue block assets manually as render_block doesn't handle it for shortcodes
  wp_enqueue_script('h5ap-audioplayer-view-script');
  wp_enqueue_style('h5ap-audioplayer-style');
  wp_enqueue_script('h5ap-radio-player-view-script');
  wp_enqueue_style('h5ap-radio-player-style');

  if (post_password_required($post)) {
    return get_the_password_form($post);
  }
  switch ($post->post_status) {
    case 'publish':
      return h5ap_player_shortcode_content($post_id);
    case 'private':
      if (current_user_can('read_post', $post_id)) {
        return h5ap_player_shortcode_content($post_id);
      }
      return '';
    case 'draft':
    case 'pending':
    case 'future':
      if (current_user_can('edit_post', $post_id)) {
        return h5ap_player_shortcode_content($post_id);
      }
      return '';
    default:
      return '';
  }
}

  function h5ap_player_shortcode_content($post_id)
  {

    $meta = h5ap_get_post_meta($post_id, '_h5ap_plyr');
    $type = $meta('h5ap_player_type', 'opt-1');
    $h5vp_default_audio = $meta('h5vp_default_audio');
    $width = $meta('width', ['width' =>  '100', 'unit' =>  '%']);
    // The Playlist type (opt-2) is only rendered by the Pro version; free shows nothing for it, as before.
    $block_types = [
      'opt-1' => 'audioplayer',
      'opt-3' => 'audioplayer',
    ];

    if (isset($block_types[$type]) && file_exists(__DIR__ . '/blocks/' . $block_types[$type] . '.php')) {
      $block = [];
      include __DIR__ . '/blocks/' . $block_types[$type] . '.php';
      return render_block($block);
    }
  }
