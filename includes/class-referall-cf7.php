<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReferAll_CF7 {

    public function __construct() {
        // Use a shortcode to hidden field approach or hook into submission
        add_action( 'wpcf7_posted_data', array( $this, 'add_referral_to_posted_data' ) );
        add_filter( 'wpcf7_mail_tag_replaced', array( $this, 'replace_referral_tag' ), 10, 4 );
        
        // Register a custom form tag for the referral ID
        add_action( 'wpcf7_init', array( $this, 'add_custom_cf7_tag' ) );
    }

    public function add_custom_cf7_tag() {
        if ( function_exists( 'wpcf7_add_form_tag' ) ) {
            wpcf7_add_form_tag( 'referall_id', array( $this, 'render_referall_id_tag' ) );
        }
    }

    public function render_referall_id_tag( $tag ) {
        $ref_id = ReferAll_Tracker::get_current_referral_id();
        return sprintf( '<input type="hidden" name="referall_id" value="%s" />', esc_attr( $ref_id ) );
    }

    public function add_referral_to_posted_data( $posted_data ) {
        $ref_id = ReferAll_Tracker::get_current_referral_id();
        if ( ! empty( $ref_id ) ) {
            $posted_data['referall_id'] = $ref_id;
        }
        return $posted_data;
    }

    public function replace_referral_tag( $replaced, $submitted, $html, $mail_tag ) {
        if ( 'referall_id' === $mail_tag->tag_name() ) {
            return ReferAll_Tracker::get_current_referral_id();
        }
        return $replaced;
    }
}
