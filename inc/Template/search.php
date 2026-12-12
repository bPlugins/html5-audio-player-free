<?php 
if (!defined('ABSPATH')) {
    exit;
}

get_header();
$h5ap_search_query = isset($_GET['bps']) ? sanitize_text_field(wp_unslash($_GET['bps'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$h5ap_search_loop = new WP_Query( array(
    'post_type' => 'audioplayer',
    'posts_per_page' => 12,
    's' => $h5ap_search_query
));
?>

<div class="h5ap_search_template"><h1>Result for "<?php echo esc_html($h5ap_search_query); ?>" </h1>
  <?php 
  while($h5ap_search_loop->have_posts()): $h5ap_search_loop->the_post(); 
    echo do_shortcode('[player id='.get_the_ID().']');
  endwhile;
  wp_reset_postdata();
  ?>
</div>

<?php
get_footer();