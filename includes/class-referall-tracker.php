<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReferAll_Tracker {

    private $cookie_name = 'referall_id';

    public function __construct() {
        add_action( 'init', array( $this, 'track_referral' ), 1 );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_scripts' ) );
        add_shortcode( 'referall_name', array( $this, 'shortcode_referall_name' ) );
        add_shortcode( 'referall_id', array( $this, 'shortcode_referall_id' ) );
        add_shortcode( 'referall_status', array( $this, 'shortcode_debug_status' ) );
    }

    public function track_referral() {
        /**
         * SECURITY NOTE: Nonce verification is intentionally omitted here.
         * This function handles public referral links (e.g., ?ref=associate-slug).
         * Because these links are distributed externally (social media, emails), 
         * we cannot generate or verify a user-specific WordPress nonce.
         * 
         * To compensate, we implement strict defensive measures:
         * 1. Check is_admin() to prevent tracking in the dashboard.
         * 2. Check wp_doing_ajax() and wp_doing_cron() to avoid wasted cycles.
         * 3. Strict Regex validation on the 'ref' parameter to prevent injection.
         * 4. Validation against the database using get_page_by_path().
         */
        if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
            return;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $ref = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : '';

        // Only allow valid slug characters (letters, numbers, hyphens)
        // This prevents any injection attempts from reaching the database
        if ( ! empty( $ref ) && preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $ref ) ) {
            $associate = get_page_by_path( $ref, OBJECT, 'referall_associate' );

            if ( $associate ) {
                // Set main referral cookie: name, value, expire (never - e.g. 50 years), path
                // This natively overwrites any existing cookie of the same name.
                setcookie( $this->cookie_name, $ref, time() + ( 50 * YEAR_IN_SECONDS ), COOKIEPATH, COOKIE_DOMAIN );
                
                // Update $_COOKIE superglobal so the current request reflects the NEW referral immediately
                $_COOKIE[ $this->cookie_name ] = $ref;

                $should_increment = true;
                $last_counted     = isset( $_COOKIE['referall_last_counted'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['referall_last_counted'] ) ) : '';
                
                if ( ! empty( $last_counted ) ) {
                    $parts = explode( ':', $last_counted );
                    if ( count( $parts ) === 2 ) {
                        $last_id = $parts[0];
                        $last_time = (int) $parts[1];
                        
                        // If same ID and within 30 days, skip increment
                        if ( $last_id === $ref && ( time() - $last_time ) < ( 30 * DAY_IN_SECONDS ) ) {
                            $should_increment = false;
                        }
                    }
                }

                if ( $should_increment ) {
                    $this->increment_stats( $associate->ID );
                    // Set/Update the tracking cookie (expires in 30 days)
                    setcookie( 'referall_last_counted', $ref . ':' . time(), time() + ( 30 * DAY_IN_SECONDS ), COOKIEPATH, COOKIE_DOMAIN );
                    $_COOKIE['referall_last_counted'] = $ref . ':' . time();
                }
            }
        }
    }

    private function increment_stats( $post_id ) {
        $visits = get_post_meta( $post_id, '_referall_visits', true ) ?: 0;
        update_post_meta( $post_id, '_referall_visits', ++$visits );
    }

    public static function get_current_referral_id() {
        return isset( $_COOKIE['referall_id'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['referall_id'] ) ) : '';
    }

    public static function get_associate_data( $ref_id ) {
        $associate = get_page_by_path( $ref_id, OBJECT, 'referall_associate' );
        if ( ! $associate ) {
            return null;
        }

        return array(
            'id'           => $associate->ID,
            'name'         => $associate->post_title,
            'contact_name' => get_post_meta( $associate->ID, '_referall_contact_name', true ),
            'email'        => get_post_meta( $associate->ID, '_referall_email', true ),
            'phone'        => get_post_meta( $associate->ID, '_referall_phone', true ),
            'logo'         => get_post_meta( $associate->ID, '_referall_logo', true ),
            'enable_notifications' => get_post_meta( $associate->ID, '_referall_enable_notifications', true ),
        );
    }

    public static function replace_tags( $text ) {
        $ref_id = self::get_current_referral_id();
        $name = '';

        if ( ! empty( $ref_id ) ) {
            $data = self::get_associate_data( $ref_id );
            $name = $data ? $data['name'] : '';
        }

        $text = str_replace( '%ref_name%', $name, $text );
        $text = str_replace( '%ref_id%', $ref_id, $text );

        return $text;
    }

    public function shortcode_referall_name() {
        $ref_id = self::get_current_referral_id();
        if ( empty( $ref_id ) ) return '';
        $data = self::get_associate_data( $ref_id );
        return $data ? esc_html( $data['name'] ) : '';
    }

    public function shortcode_referall_id() {
        return esc_html( self::get_current_referral_id() );
    }

    public function shortcode_debug_status() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return '';
        }

        $ref_id       = self::get_current_referral_id();
        $associate    = $ref_id ? self::get_associate_data( $ref_id ) : null;
        $last_counted = isset( $_COOKIE['referall_last_counted'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['referall_last_counted'] ) ) : esc_html__( 'Never', 'referall' );
        
        ob_start();
        ?>
        <div class="referall-debug-status">
            <h3><?php echo esc_html__( 'ReferAll Debug Status', 'referall' ); ?></h3>
            <p><strong><?php echo esc_html__( 'Current Referral ID:', 'referall' ); ?></strong> <code><?php echo esc_html( $ref_id ? $ref_id : 'NONE' ); ?></code></p>
            <p><strong><?php echo esc_html__( 'Associate Found:', 'referall' ); ?></strong> <?php echo esc_html( $associate ? __( '✅ Yes', 'referall' ) : __( '❌ No', 'referall' ) ); ?></p>
            <p><strong><?php echo esc_html__( 'Last Counted (Cookie):', 'referall' ); ?></strong> <code><?php echo esc_html( $last_counted ); ?></code></p>
            <p><strong><?php echo esc_html__( 'Cookie referall_id:', 'referall' ); ?></strong> <code><?php echo isset( $_COOKIE['referall_id'] ) ? esc_html( sanitize_text_field( wp_unslash( $_COOKIE['referall_id'] ) ) ) : esc_html__( 'NOT SET', 'referall' ); ?></code></p>

            <p><strong><?php echo esc_html__( 'Cookie Path:', 'referall' ); ?></strong> <?php echo esc_html( COOKIEPATH ); ?></p>
            <p><strong><?php echo esc_html__( 'Cookie Domain:', 'referall' ); ?></strong> <?php echo esc_html( COOKIE_DOMAIN ); ?></p>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Enqueue public assets.
     */
    public function enqueue_public_scripts() {
        wp_enqueue_style(
            'referall-public-css',
            plugins_url( 'assets/css/public.css', dirname( __FILE__ ) ),
            array(),
            '1.0.0'
        );
    }
}
