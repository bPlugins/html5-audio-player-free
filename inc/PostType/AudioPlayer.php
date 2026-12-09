<?php

namespace H5APPlayer\PostType;

if (!defined('ABSPATH')) {
    exit;
}

class AudioPlayer
{
    protected static $_instance = null;

    /**
     * construct function
     */
    private $post_type = 'audioplayer';
    public function register()
    {
        add_action('init', [$this, 'init'], 20);
        if (is_admin()) {
            add_filter('post_row_actions', [$this, 'h5ap_remove_row_actions'], 10, 2);
            add_action('edit_form_after_title', [$this, 'h5ap_shortcode_area']);
            add_filter('manage_audioplayer_posts_columns', [$this, 'h5ap_columns_head_only_audioplayer'], 10);
            add_action('manage_audioplayer_posts_custom_column', [$this, 'h5ap_columns_content_only_audioplayer'], 10, 2);
            add_filter('post_updated_messages', [$this, 'h5ap_updated_messages']);

            // A player without an audio file is kept as a draft, with a message.
            add_filter('wp_insert_post_data', [$this, 'require_audio_source'], 99, 2);
            add_filter('redirect_post_location', [$this, 'no_source_redirect'], 10, 2);
            add_action('admin_notices', [$this, 'no_source_notice']);

            // duplicate audio player
            add_filter('post_row_actions', [$this, 'add_duplicate_post_link'], 10, 2);
            add_action('admin_action_h5ap_duplicate_post_as_draft', [$this, 'duplicate_post_action']);
        }
    }

    
    public static function instance(){
        if (self::$_instance === null) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function init(){
        register_post_type(
            'audioplayer',
            array(
                'labels' => array(
                    'name' => __('Audio Player', 'html5-audio-player'),
                    'singular_name' => __('Audio Player', 'html5-audio-player'),
                    'add_new' => __('Add Audio Player', 'html5-audio-player'),
                    'add_new_item' => __('Add New Player', 'html5-audio-player'),
                    'edit_item' => __('Edit Player', 'html5-audio-player'),
                    'new_item' => __('New Player', 'html5-audio-player'),
                    'view_item' => __('View Player', 'html5-audio-player'),
                    'search_items'       => __('Search Player', 'html5-audio-player'),
                    'not_found' => __('Sorry, we couldn\'t find the Player you are looking for.', 'html5-audio-player')
                ),
                'public' => false,
                'show_ui' => true,
                'publicly_queryable' => true,
                'exclude_from_search' => true,
                'menu_position' => 1,
                'menu_icon' => H5AP_PLUGIN_DIR . '/assets/images/icn.png',
                'show_in_menu' => 'html5-audio-player',
                'has_archive' => false,
                'hierarchical' => false,
                'capability_type' => 'page',
                'rewrite' => array('slug' => 'audioplayer'),
                'supports' => array('title'),
                'show_in_rest' => true,
            )
        );

        // Register taxonomy for audio player
        h5ap_register_taxonomy('audio-player-category', 'audioplayer', true, 'Category');
        h5ap_register_taxonomy('audio-player-tags', 'audioplayer', false, 'Tag');
    }

    function h5ap_remove_row_actions($idtions){
        global $post;
        if ($post->post_type == 'audioplayer') {
            unset($idtions['view']);
            unset($idtions['inline hide-if-no-js']);
        }
        return $idtions;
    }

    // CREATE TWO FUNCTIONS TO HANDLE THE COLUMN
    function h5ap_columns_head_only_audioplayer($defaults){
        unset($defaults['date']);
        $defaults['shortcode'] = 'ShortCode';
        $defaults['date'] = 'Date';
        return $defaults;
    }

    function h5ap_columns_content_only_audioplayer($column_name, $post_ID){
        if ($column_name == 'shortcode') {
            echo \H5APPlayer\Helper\ShortcodeChip::html('[player id="' . absint($post_ID) . '"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside ShortcodeChip.
        }
    }

   function h5ap_shortcode_area() {
        global $post;
        if ($post->post_type == 'audioplayer') {
            echo \H5APPlayer\Helper\ShortcodeChip::box('[player id="' . absint($post->ID) . '"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside ShortcodeChip.
        }
    }

    private static $blocked_for_no_source = false;

    /**
     * Publishing or updating a Standard or Sticky player without an audio file would show an empty player,
     * so it is saved as a draft instead and the editor is told why.
     */
    public function require_audio_source($data, $postarr)
    {
        if (!is_array($data) || ($data['post_type'] ?? '') !== $this->post_type || !in_array($data['post_status'] ?? '', ['publish', 'future', 'private'], true)) {
            return $data;
        }
        // Only when the Edit Player screen is saved. WordPress has already checked its nonce and the user's capability.
        // phpcs:disable WordPress.Security.NonceVerification.Missing
        if (empty($_POST['post_ID']) || !isset($_POST['_h5ap_plyr']) || !is_array($_POST['_h5ap_plyr'])) {
            return $data;
        }
        // Only two values are read, and neither is saved here: the player type and the audio source.
        $type = isset($_POST['_h5ap_plyr']['h5ap_player_type']) ? sanitize_key(wp_unslash($_POST['_h5ap_plyr']['h5ap_player_type'])) : 'opt-1';
        $audio = isset($_POST['_h5ap_plyr']['h5vp_default_audio']) ? wp_unslash($_POST['_h5ap_plyr']['h5vp_default_audio']) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- only tested for being empty, never saved here.
        // phpcs:enable WordPress.Security.NonceVerification.Missing
        if (!in_array($type, ['opt-1', 'opt-3'], true)) {
            return $data;
        }
        if (is_array($audio)) {
            $audio = isset($audio['url']) ? $audio['url'] : '';
        }
        if (is_string($audio) && trim($audio) !== '') {
            return $data;
        }
        $data['post_status'] = 'draft';
        self::$blocked_for_no_source = true;
        return $data;
    }

    public function no_source_redirect($location, $post_id)
    {
        if (self::$blocked_for_no_source) {
            $location = add_query_arg('h5ap_no_source', '1', remove_query_arg('message', $location));
        }
        return $location;
    }

    public function no_source_notice()
    {
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only decides whether to show a notice.
        if (!$screen || $screen->post_type !== $this->post_type || empty($_GET['h5ap_no_source'])) {
            return;
        }
        echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__('Add an audio file first. A player without an audio source cannot be published or updated, so it was saved as a draft.', 'html5-audio-player') . '</p></div>';
    }

    function h5ap_updated_messages($messages)
    {
        $messages['audioplayer'][1] = __('Player updated ', 'html5-audio-player');
        return $messages;
    }

    // Add a "Duplicate" link to the action links for a custom post type
    function add_duplicate_post_link($actions, $post)
    {
        if (current_user_can('edit_post', $post->ID) && $post->post_type == $this->post_type) {
            $actions['duplicate'] = '<a href="' . wp_nonce_url('admin.php?action=h5ap_duplicate_post_as_draft&post=' . $post->ID, basename(__FILE__), 'duplicate_nonce') . '" title="' . esc_attr__('Duplicate this item', 'html5-audio-player') . '" rel="permalink">' . esc_html__('Duplicate', 'html5-audio-player') . '</a>';
        }
        return $actions;
    }

    // Handle the duplication process when the "Duplicate" link is clicked
    function duplicate_post_action()
    {
        global $wpdb;
        if (! (isset($_GET['post']) || isset($_POST['post'])  || (isset($_REQUEST['action']) && 'h5ap_duplicate_post_as_draft' == $_REQUEST['action']))) {
            wp_die('No post to duplicate has been supplied!');
        }

        /*
        * Nonce verification
        */
        $duplicate_nonce = isset($_GET['duplicate_nonce']) ? sanitize_text_field(wp_unslash($_GET['duplicate_nonce'])) : '';
        if (empty($duplicate_nonce) || !wp_verify_nonce($duplicate_nonce, basename(__FILE__)))
            return;

        /*
        * get the original post id
        */
        $post_id = (isset($_GET['post']) ? absint($_GET['post']) : absint($_POST['post']));

        if (!$post_id) {
            return;
        }

        /*
        * and all the original post data then
        */
        $post = get_post($post_id);

        if (!$post || $post->post_type !== $this->post_type) {
            return;
        }

        /*
        * Check capability
        */
        if (!current_user_can('edit_post', $post_id)) {
            wp_die(esc_html__('You are not allowed to duplicate this item.', 'html5-audio-player'));
        }

        /*
        * if you don't want current user to be the new post author,
        * then change next couple of lines to this: $new_post_author = $post->post_author;
        */
        $current_user = wp_get_current_user();
        $new_post_author = $current_user->ID;

        /*
        * if post data exists, create the post duplicate
        */
        if (isset($post) && $post != null) {

            /*
            * new post data array
            */
            $args = array(
                'comment_status' => $post->comment_status,
                'ping_status'    => $post->ping_status,
                'post_author'    => $new_post_author,
                'post_content'   => $post->post_content,
                'post_excerpt'   => $post->post_excerpt,
                'post_name'      => $post->post_name,
                'post_parent'    => $post->post_parent,
                'post_password'  => $post->post_password,
                'post_status'    => 'draft',
                'post_title'     => $post->post_title,
                'post_type'      => $post->post_type,
                'to_ping'        => $post->to_ping,
                'menu_order'     => $post->menu_order
            );

            /*
            * insert the post by wp_insert_post() function
            */
            $new_post_id = wp_insert_post($args);

            /*
            * get all current post terms ad set them to the new post draft
            */
            $taxonomies = get_object_taxonomies($post->post_type); // returns array of taxonomy names for post type, ex array("category", "post_tag");
            foreach ($taxonomies as $taxonomy) {
                $post_terms = wp_get_object_terms($post_id, $taxonomy, array('fields' => 'slugs'));
                wp_set_object_terms($new_post_id, $post_terms, $taxonomy, false);
            }

            /*
            * duplicate all post meta just in two SQL queries
            */
            $post_meta_infos = $wpdb->get_results($wpdb->prepare("SELECT meta_key, meta_value FROM $wpdb->postmeta WHERE post_id = %d", $post_id)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.DirectQuery
            if (!empty($post_meta_infos)) {
                $sql_query = "INSERT INTO $wpdb->postmeta (post_id, meta_key, meta_value) ";
                $sql_query_sel = array();
                foreach ($post_meta_infos as $meta_info) {
                    $meta_key = $meta_info->meta_key;
                    if ($meta_key == '_wp_old_slug') continue;
                    $meta_value = $meta_info->meta_value;
                    $sql_query_sel[] = $wpdb->prepare("SELECT %d, %s, %s", $new_post_id, $meta_key, $meta_value);
                }
                if (!empty($sql_query_sel)) {
                    $sql_query .= implode(" UNION ALL ", $sql_query_sel);
                    $wpdb->query($sql_query); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.DirectQuery, PluginCheck.Security.DirectDB.UnescapedDBParameter
                }
            }


            /*
            * finally, redirect to the edit post screen for the new draft
            */
            wp_safe_redirect(admin_url('post.php?action=edit&post=' . $new_post_id));
            exit;
        } else {
            wp_die('Post creation failed, could not find original post: ' . esc_html($post_id));
        }
    }
}
