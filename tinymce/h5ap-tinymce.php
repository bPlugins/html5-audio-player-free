<?php
/**
 * Classic editor: an "HTML5 Audio Player" button next to "Add Media" that inserts the
 * shortcode of a saved player ([h5ap_player id=123]).
 *
 * @package HTML5AudioPlayer
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * True on the classic-editor post screens, except the audio player's own screen. The block editor
 * has its own blocks, so the button and its files are not loaded there.
 *
 * @return bool
 */
function h5ap_tinymce_is_editor_screen()
{
	if (!is_admin() || !function_exists('get_current_screen')) {
		return false;
	}
	$screen = get_current_screen();
	if (!$screen || 'post' !== $screen->base || 'audioplayer' === $screen->post_type) {
		return false;
	}
	return !(method_exists($screen, 'is_block_editor') && $screen->is_block_editor());
}

/**
 * AJAX: the published saved players, for the dialog's list.
 */
function h5ap_tinymce_player_list()
{
	check_ajax_referer('h5ap_tinymce_nonce', 'nonce');

	if (!current_user_can('edit_posts')) {
		wp_send_json(array(), 403);
	}

	$ids = get_posts(array(
		'post_type'      => 'audioplayer',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'order'          => 'ASC',
		'fields'         => 'ids',
		'no_found_rows'  => true,
	));

	$players = array();
	foreach ($ids as $id) {
		$title     = html_entity_decode(wp_strip_all_tags(get_the_title($id)), ENT_QUOTES, get_bloginfo('charset'));
		$players[] = array(
			'id'    => (int) $id,
			/* translators: %d: player ID. */
			'title' => '' !== $title ? $title : sprintf(__('Player #%d', 'html5-audio-player'), $id),
		);
	}

	wp_send_json($players);
}
add_action('wp_ajax_h5ap_tinymce_player_list', 'h5ap_tinymce_player_list');

/**
 * Loads the dialog's script and style on the post edit screens.
 *
 * @param string $hook Admin page hook.
 */
function h5ap_tinymce_enqueue($hook)
{
	if (!in_array($hook, array('post.php', 'post-new.php'), true) || !h5ap_tinymce_is_editor_screen()) {
		return;
	}

	add_thickbox();
	wp_enqueue_style('h5ap-tinymce', plugins_url('tinymce/tinymce.css', dirname(__FILE__)), array(), H5AP_VERSION);
	wp_enqueue_script('h5ap-tinymce', plugins_url('tinymce/tinymce.js', dirname(__FILE__)), array('jquery', 'thickbox'), H5AP_VERSION, true);
	wp_localize_script('h5ap-tinymce', 'h5apTinymce', array(
		'nonce' => wp_create_nonce('h5ap_tinymce_nonce'),
		'i18n'  => array(
			'title'   => __('Insert HTML5 Audio Player', 'html5-audio-player'),
			'loading' => __('Loading...', 'html5-audio-player'),
			'choose'  => __('- Select Player -', 'html5-audio-player'),
			'none'    => __('Please select a player first.', 'html5-audio-player'),
		),
	));
}
add_action('admin_enqueue_scripts', 'h5ap_tinymce_enqueue');

/**
 * The button next to "Add Media".
 *
 * @param string $editor_id Editor ID.
 */
function h5ap_tinymce_button($editor_id = 'content')
{
	if (!h5ap_tinymce_is_editor_screen()) {
		return;
	}
	printf(
		'<button type="button" class="button h5ap-insert-button" id="h5ap_tinymce_button" data-editor="%1$s"><img src="%2$s" alt="" width="20" height="20" />%3$s</button>',
		esc_attr($editor_id),
		esc_url(H5AP_PLUGIN_DIR . 'assets/images/icn.png'),
		esc_html__('HTML5 Audio Player', 'html5-audio-player')
	);
}
add_action('media_buttons', 'h5ap_tinymce_button', 1);

/**
 * The dialog markup, shown with ThickBox.
 */
function h5ap_tinymce_popup()
{
	if (!h5ap_tinymce_is_editor_screen()) {
		return;
	}
	?>
	<div id="h5ap_tinymce_modal" style="display:none;">
		<div class="h5ap-insert-dialog">
			<label for="h5ap_tinymce_select"><?php esc_html_e('Saved player', 'html5-audio-player'); ?></label>
			<select id="h5ap_tinymce_select"></select>
			<p class="h5ap-insert-actions">
				<button type="button" class="button button-primary" id="h5ap_tinymce_insert"><?php esc_html_e('Insert Shortcode', 'html5-audio-player'); ?></button>
			</p>
		</div>
	</div>
	<?php
}
add_action('admin_footer', 'h5ap_tinymce_popup');
