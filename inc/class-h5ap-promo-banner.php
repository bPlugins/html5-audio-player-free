<?php

namespace H5AP\Admin;

if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! class_exists( __NAMESPACE__ . '\H5AP_PromoBanner' ) ) {

    class H5AP_PromoBanner {
        const DISMISSED_KEY = 'h5ap_promo_banner_dismissed_permanent';

        public function __construct() {
            add_action( 'admin_notices',                     [ $this, 'render' ] );
            add_action( 'admin_enqueue_scripts',             [ $this, 'enqueue_styles' ] );
            add_action( 'wp_ajax_h5ap_dismiss_promo_banner', [ $this, 'ajax_dismiss' ] );

            // Action links on plugins.php page
            $basename = defined( 'H5AP_PLUGIN_FILE_BASENAME' ) ? H5AP_PLUGIN_FILE_BASENAME : ( defined( 'H5AP_PRO_FILE_BASENAME' ) ? H5AP_PRO_FILE_BASENAME : 'html5-audio-player/html5-audio-player.php' );
            add_filter( 'plugin_action_links_' . $basename,         [ $this, 'add_plugin_action_link' ] );
            add_filter( 'network_admin_plugin_action_links_' . $basename, [ $this, 'add_plugin_action_link' ] );
            add_filter( 'plugin_action_links_html5-audio-player/html5-audio-player.php', [ $this, 'add_plugin_action_link' ] );
            add_filter( 'plugin_action_links_html5-audio-player-pro/html5-audio-player.php', [ $this, 'add_plugin_action_link' ] );
        }

        /* ------------------------------------------------------------------ */
        /*  Screen, Expiration, Dismissal & Pro Helpers                       */
        /* ------------------------------------------------------------------ */

        /**
         * Check if current admin screen belongs to HTML5 Audio Player, excluding block editor / post edit screen
         */
        private function is_plugin_screen(): bool {
            $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

            if ( $screen ) {
                // 1. Exclude Block Editor / Post Editor (Add New / Edit Player)
                if ( 'post' === $screen->base || ( method_exists( $screen, 'is_block_editor' ) && $screen->is_block_editor() ) ) {
                    return false;
                }

                // 2. Match audioplayer or radioplayer post types
                if ( isset( $screen->post_type ) && in_array( $screen->post_type, [ 'audioplayer', 'radioplayer' ], true ) ) {
                    return true;
                }

                $id   = $screen->id ?? '';
                $base = $screen->base ?? '';

                if (
                    strpos( $id, 'audioplayer' ) !== false ||
                    strpos( $id, 'radioplayer' ) !== false ||
                    strpos( $id, 'html5-audio-player' ) !== false ||
                    strpos( $base, 'audioplayer' ) !== false ||
                    strpos( $base, 'radioplayer' ) !== false ||
                    strpos( $base, 'html5-audio-player' ) !== false
                ) {
                    return true;
                }
            }

            // Fallback for direct query parameters (excluding post edit pages)
            global $pagenow;
            if ( in_array( $pagenow, [ 'post.php', 'post-new.php' ], true ) ) {
                return false;
            }

            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            if ( isset( $_GET['post_type'] ) && in_array( sanitize_key( wp_unslash( $_GET['post_type'] ) ), [ 'audioplayer', 'radioplayer' ], true ) ) {
                return true;
            }

            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            if ( isset( $_GET['page'] ) ) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $page = sanitize_key( wp_unslash( $_GET['page'] ) );
                if ( strpos( $page, 'audioplayer' ) !== false || strpos( $page, 'radioplayer' ) !== false || strpos( $page, 'html5-audio-player' ) !== false ) {
                    return true;
                }
            }

            return false;
        }

        /**
         * Check if current user has permanently dismissed the banner
         */
        private function is_dismissed(): bool {
            return (bool) get_user_meta( get_current_user_id(), self::DISMISSED_KEY, true );
        }

        /**
         * Determine if the dashboard banner should be omitted
         */
        private function should_skip(): bool {
            // 1. Only show on HTML5 Audio Player screens (excluding block editor)
            if ( ! $this->is_plugin_screen() ) {
                return true;
            }

            // 2. The sale page itself needs no banner above it
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            if ( isset( $_GET['page'] ) && Deal::SLUG === sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
                return true;
            }

            // 3. Hide when the sale has ended or the site is on Pro
            if ( ! Deal::isActive() ) {
                return true;
            }

            // 4. Never display again once dismissed by the user
            if ( $this->is_dismissed() ) {
                return true;
            }

            return false;
        }

        /* ------------------------------------------------------------------ */
        /*  Plugins.php Row Action Link                                       */
        /* ------------------------------------------------------------------ */

        /**
         * Add promotional upgrade link under plugin name in plugins.php
         */
        public function add_plugin_action_link( array $links ): array {
            if ( ! Deal::isActive() ) {
                return $links;
            }

            $links['h5ap_bfcm'] = sprintf(
                '<a href="%s">%s</a>',
                esc_url( Deal::url() ),
                sprintf(
                    /* translators: %s: The discount, e.g. "45%" or "up to 60%". */
                    esc_html__( 'Get Pro Now and Save %s in this BFCM!', 'html5-audio-player' ),
                    esc_html( Deal::offText() )
                )
            );

            return $links;
        }

        /* ------------------------------------------------------------------ */
        /*  Banner CSS and dismiss script (assets/css, assets/js)             */
        /* ------------------------------------------------------------------ */

        public function enqueue_styles(): void {
            if ( $this->should_skip() ) { return; }
            $base = plugin_dir_url( dirname( __DIR__ ) . '/html5-audio-player.php' );
            $ver  = defined( 'H5AP_VERSION' ) ? H5AP_VERSION : false;
            wp_enqueue_style( 'h5ap-promo-banner', $base . 'assets/css/promo-banner.css', [], $ver );
            wp_enqueue_script( 'h5ap-promo-banner', $base . 'assets/js/promo-banner.js', [], $ver, true );
            wp_localize_script( 'h5ap-promo-banner', 'h5apPromoBanner', [
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( 'h5ap_dismiss_promo' ),
            ] );
        }

        /* ------------------------------------------------------------------ */
        /*  Render Single Banner (Design 5 - Floating Card)                   */
        /* ------------------------------------------------------------------ */

        public function render(): void {
            if ( $this->should_skip() ) { return; }

            $icon_url   = esc_url( plugin_dir_url( dirname( __DIR__ ) . '/html5-audio-player.php' ) . 'assets/images/promo-icon.png' );
            ?>
            <div id="h5ap-promo-banner" class="notice">

                <!-- Left Asymmetric Brand Ribbon -->
                <div class="h5ap-brand-ribbon">
                    <img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php esc_attr_e( 'HTML5 Audio Player', 'html5-audio-player' ); ?>" />
                    <span class="h5ap-ribbon-title"><?php esc_html_e( 'HTML5 Audio Player', 'html5-audio-player' ); ?></span>
                </div>

                <!-- Main Content Zone -->
                <div class="h5ap-content-zone">
                    <div class="h5ap-text-stack">
                        <div class="h5ap-headline">
                            <span>
                                <?php
                                echo esc_html(
                                    sprintf(
                                        /* translators: %s: The discount, e.g. "45%" or "up to 60%". */
                                        __( "HTML5 Audio Player's Biggest Black Friday Sale is Live – Save %s!", 'html5-audio-player' ),
                                        Deal::offText()
                                    )
                                );
                                ?>
                            </span>
                        </div>
                        <p class="h5ap-desc">
                            <?php esc_html_e( 'The biggest deal of the year is here! This is your once-a-year opportunity to upgrade to HTML5 Audio Player Pro at an exclusive price.', 'html5-audio-player' ); ?> <br class="h5ap-desc-break" /><?php esc_html_e( 'Unlock AI transcripts, audio analytics, premium playlist skins, and everything you need to take your audio to the next level!', 'html5-audio-player' ); ?>
                        </p>
                        <div class="h5ap-feature-chips">
                            <span><strong class="check-icon">✓</strong> <?php esc_html_e( 'AI Transcript Generator', 'html5-audio-player' ); ?></span>
                            <span><strong class="check-icon">✓</strong> <?php esc_html_e( 'Advanced Audio Analytics', 'html5-audio-player' ); ?></span>
                            <span><strong class="check-icon">✓</strong> <?php esc_html_e( 'Premium Playlist Skins', 'html5-audio-player' ); ?></span>
                            <span><strong class="check-icon">✓</strong> <?php esc_html_e( 'Multiple Radio Stations', 'html5-audio-player' ); ?></span>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <a href="<?php echo esc_url( Deal::url() ); ?>" class="h5ap-btn-cta">
                        <?php esc_html_e( 'Unlock PRO Features →', 'html5-audio-player' ); ?>
                    </a>
                </div>

                <!-- Dismiss Button -->
                <button id="h5ap-banner-close"
                        class="h5ap-banner-dismiss-btn"
                        title="<?php esc_attr_e( 'Dismiss', 'html5-audio-player' ); ?>"
                        aria-label="<?php esc_attr_e( 'Dismiss banner', 'html5-audio-player' ); ?>">
                    &times;
                </button>

            </div>
            <?php
        }

        /* ------------------------------------------------------------------ */
        /*  AJAX Handler: Permanent Dismissal                                 */
        /* ------------------------------------------------------------------ */

        public function ajax_dismiss(): void {
            check_ajax_referer( 'h5ap_dismiss_promo', 'nonce' );
            // The banner is shown only on the plugin's screens, which need edit_posts.
            if ( ! current_user_can( 'edit_posts' ) ) {
                wp_send_json_error( null, 403 );
            }
            update_user_meta( get_current_user_id(), self::DISMISSED_KEY, 1 );
            wp_send_json_success();
        }
    }

    new H5AP_PromoBanner();
}
