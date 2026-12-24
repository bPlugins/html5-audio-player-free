<?php

namespace H5APPlayer\PostType;

if (!defined('ABSPATH')) {
    exit;
}

class RadioPlayer
{
    protected static $_instance = null;

    /**
     * construct function
     */
    private $post_type = 'radioplayer';
    public function register()
    {
        add_action('init', [$this, 'init'], 20);
        if (is_admin()) {
            add_filter('post_row_actions', [$this, 'h5ap_remove_row_actions'], 10, 2);
            add_filter('manage_radioplayer_posts_columns', [$this, 'h5ap_columns_head_only_radioplayer'], 10);
            add_action('manage_radioplayer_posts_custom_column', [$this, 'h5ap_columns_content_only_radioplayer'], 10, 2);
            add_filter('post_updated_messages', [$this, 'h5ap_updated_messages']);

            // duplicate audio player
            add_filter('post_row_actions', [$this, 'add_duplicate_post_link'], 10, 2);
            add_action('admin_action_h5ap_duplicate_post_as_draft', [$this, 'duplicate_post_action']);


            add_action('use_block_editor_for_post', [$this, 'forceGutenberg'], 10, 2);
        }
    }

    /**
     * Create instance function
     */
    public static function instance()
    {
        if (self::$_instance === null) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * init
     */
    public function init(){
        register_post_type(
            $this->post_type,
            array(
                'labels' => array(
                    'name' => __('Radio Player', 'html5-audio-player'),
                    'singular_name' => __('Radio Player', 'html5-audio-player'),
                    'add_new' => __('Add Radio Player', 'html5-audio-player'),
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
                'menu_position' => 5,
                // 'menu_icon' => H5AP_PLUGIN_DIR . '/assets/images/icn.png',
                'has_archive' => false,
                'hierarchical' => false,
                'capability_type' => 'page',
                'rewrite' => array('slug' => 'radioplayer'),
                'supports' => array('title', 'editor'),
                'show_in_rest' => true,
                'show_in_menu' => 'html5-audio-player',
                // A new radio post starts with the Radio Player block; it is not locked, so other blocks can be used too.
                // [h5ap_radio_player] only renders the Radio Player block.
                'template' => [
                    ['h5ap/radio-player']
                ],
            )
        );

        h5ap_register_taxonomy('radioplayer-category', $this->post_type, true, 'Category');
        h5ap_register_taxonomy('radioplayer-tags', $this->post_type, false, 'Tag');

        register_post_meta('radioplayer', 'h5ap_radio_sources', [
            'type'              => 'object',
            'single'            => true,
            'sanitize_callback' => function ($value) {
                // sanitize each dynamic field
                if (! is_array($value)) return [];
                return array_map('sanitize_url', $value);
            },
            'show_in_rest'      => [
                'schema' => [
                    'type' => 'object',
                    'additionalProperties' => ['type' => 'string'],
                ],
            ],
        ]);
    }

    public function forceGutenberg($use, $post)
    {
        if ($this->post_type === $post->post_type) {
            return true;
        }

        return $use;
    }

    /**
     * Remove Row
     */
    function h5ap_remove_row_actions($idtions)
    {
        global $post;
        if ($post->post_type == $this->post_type) {
            unset($idtions['view']);
            unset($idtions['inline hide-if-no-js']);
        }
        return $idtions;
    }

    // CREATE TWO FUNCTIONS TO HANDLE THE COLUMN
    function h5ap_columns_head_only_radioplayer($defaults)
    {
        unset($defaults['date']);
        $defaults['shortcode'] = __('Shortcode', 'html5-audio-player');
        $defaults['date'] = __('Date', 'html5-audio-player');
        return $defaults;
    }

    function h5ap_columns_content_only_radioplayer($column_name, $post_ID)
    {
        if ($column_name == 'shortcode') {
            echo wp_kses(\H5APPlayer\Helper\ShortcodeChip::html('[h5ap_radio_player id="' . absint($post_ID) . '"]'), \H5APPlayer\Helper\Kses::allowed());
        }
    }

    function h5ap_updated_messages($messages)
    {
        $messages[$this->post_type][1] = __('Player updated ', 'html5-audio-player');
        return $messages;
    }

    // Add a "Duplicate" link to the action links for a custom post type
    function add_duplicate_post_link($actions, $post)
    {
        if (current_user_can('edit_post', $post->ID) && $post->post_type == $this->post_type) {
            $actions['duplicate'] = '<a href="' . esc_url(wp_nonce_url(admin_url('admin.php?action=h5ap_duplicate_post_as_draft&post=' . absint($post->ID)), basename(__FILE__), 'duplicate_nonce')) . '" title="' . esc_attr__('Duplicate this item', 'html5-audio-player') . '" rel="permalink">' . esc_html__('Duplicate', 'html5-audio-player') . '</a>';
        }
        return $actions;
    }

    // Handle the duplication process when the "Duplicate" link is clicked
    function duplicate_post_action()
    {
        global $wpdb;
        if (!isset($_GET['post']) || !is_string($_GET['post'])) {
            wp_die(esc_html__('No post to duplicate has been supplied!', 'html5-audio-player'));
        }

        /*
        * Nonce verification
        */
        $duplicate_nonce = isset($_GET['duplicate_nonce']) && is_string($_GET['duplicate_nonce']) ? sanitize_text_field(wp_unslash($_GET['duplicate_nonce'])) : '';
        if (empty($duplicate_nonce) || !wp_verify_nonce($duplicate_nonce, basename(__FILE__)))
            return;

        /*
        * get the original post id
        */
        $post_id = isset($_GET['post']) && is_string($_GET['post']) ? absint(wp_unslash($_GET['post'])) : 0;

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
            $new_post_id = wp_insert_post(wp_slash($args));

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
