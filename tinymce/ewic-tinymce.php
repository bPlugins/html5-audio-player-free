<?php
if (!defined('ABSPATH')) {
    exit;
}

/*-------------------------------------------------------------------------------*/
/*   AJAX Get Slider List
/*-------------------------------------------------------------------------------*/
function h5ap_tinymce_player_list()
{
	check_ajax_referer('h5ap_tinymce_nonce', 'nonce');

	if (!current_user_can('edit_posts')) {
		wp_die();
	}

	if (!isset($_POST['grabslider'])) {
		wp_die();
	} else {

		$list = array();

		global $post;

		$args = array(
			'post_type' => 'audioplayer',
			'order' => 'ASC',
			'posts_per_page' => -1,
			'post_status' => 'publish'

		);

		$myposts = get_posts($args);
		foreach ($myposts as $post) :	setup_postdata($post);

			$list[$post->ID] = array('val' => $post->ID, 'title' => wp_strip_all_tags(get_the_title($post)));

		endforeach;
	}

	echo wp_json_encode($list); //Send to Option List ( Array )
	wp_die();
}

add_action('wp_ajax_h5ap_tinymce_player_list', 'h5ap_tinymce_player_list');

/*-------------------------------------------------------------------------------*/
/*   Frontend Register JS & CSS
/*-------------------------------------------------------------------------------*/
function h5ap_tinymce_register_assets()
{
	wp_register_style('h5ap-tinymce', plugins_url('tinymce/tinymce.css', dirname(__FILE__)), array(), H5AP_VERSION, 'all');
	wp_register_script('h5ap-tinymce', plugins_url('tinymce/tinymce.js', dirname(__FILE__)), array('jquery'), H5AP_VERSION, true);
}
add_action('admin_init', 'h5ap_tinymce_register_assets');


//-------------------------------------------------------------------------------------------------	
$h5ap_request_uri = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '';
if (strstr($h5ap_request_uri, 'wp-admin/post-new.php') || strstr($h5ap_request_uri, 'wp-admin/post.php')) {

	// ADD STYLE & SCRIPT
	add_action('admin_head', 'h5ap_tinymce_enqueue');
	function h5ap_tinymce_enqueue()
	{

		if (get_post_type(get_the_ID()) != 'audioplayer') {

			wp_enqueue_style('h5ap-tinymce');
			wp_enqueue_script('h5ap-tinymce');
			wp_localize_script('h5ap-tinymce', 'h5apTinymce', array('nonce' => wp_create_nonce('h5ap_tinymce_nonce')));

?>
		<?php
		}
	}

	// ADD MEDIA BUTOON	
	add_action('media_buttons', 'h5ap_tinymce_button', 1);
	function h5ap_tinymce_button()
	{
		$img = H5AP_PLUGIN_DIR . 'assets/images/icn.png';
		$container_id = 'ewicmodal';
		$title = 'Insert Html5 Audio Player';
		$context = '
			<a class="thickbox button" id="h5ap_tinymce_button" title="' . $title . '" style="outline: medium none !important; cursor: pointer;" >
			<img src="' . $img . '" alt="" width="20" height="20" style="position:relative; top:-1px"/>Html5 audio player</a>';
		
		echo wp_kses_post($context);
	}
}


// GENERATE POPUP CONTENT
add_action('admin_footer', 'h5ap_tinymce_popup');
function h5ap_tinymce_popup()
{
	$h5ap_request_uri = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '';
	if (strstr($h5ap_request_uri, 'wp-admin/post-new.php') || strstr($h5ap_request_uri, 'wp-admin/post.php')) {

		if (get_post_type(get_the_ID()) != 'audioplayer') {
			// START GENERATE POPUP CONTENT

		?>
			<div id="ewicmodal" style="display:none;">
				<div id="tinyform" style="width: 550px;">
					<form method="post">

						<div class="ewic_input" id="ewictinymce_select_slider_div">
							<label class="label_option" for="ewictinymce_select_slider">Html5 Audio Player</label>
							<select class="ewic_select" name="ewictinymce_select_slider" id="ewictinymce_select_slider">
								<option id="selectslider" type="text" value="select">- Select Player -</option>
							</select>
							<div class="clearfix"></div>
						</div>

						<div class="ewic_button">
							<input type="button" value="Insert Shortcode" name="ewic_insert_scrt" id="ewic_insert_scrt" class="button-secondary" />
							<div class="clearfix"></div>
						</div>

					</form>
				</div>
			</div>
<?php
		}
	} //END
}

?>