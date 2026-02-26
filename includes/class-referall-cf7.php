<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReferAll_CF7 {

    public function __construct() {
        // Use a shortcode to hidden field approach or hook into submission
        add_action( 'wpcf7_posted_data', array( $this, 'add_referral_to_posted_data' ) );
        add_filter( 'wpcf7_mail_tag_replaced', array( $this, 'replace_referral_tag' ), 10, 4 );
        add_filter( 'wpcf7_mail_components', array( $this, 'add_associate_cc' ), 10, 3 );
        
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
            $ref_id = ReferAll_Tracker::get_current_referral_id();
            if ( empty( $ref_id ) ) {
                return $replaced;
            }
            $associate = ReferAll_Tracker::get_associate_data( $ref_id );
            if ( $associate ) {
                return sprintf( '%s (%s)', $associate['name'], $ref_id );
            }
            return $ref_id;
        }
        return $replaced;
    }

    /**
     * Add the associate's email to the Cc header if notifications are enabled.
     */
    public function add_associate_cc( $components, $form, $mail_instance ) {
        $ref_id = ReferAll_Tracker::get_current_referral_id();
        
        if ( empty( $ref_id ) ) {
            return $components;
        }

        $associate = ReferAll_Tracker::get_associate_data( $ref_id );

        if ( ! $associate || empty( $associate['email'] ) ) {
            return $components;
        }

        // Only add CC if the associate has enabled notifications
        if ( isset( $associate['enable_notifications'] ) && 'yes' === $associate['enable_notifications'] ) {
            $cc_header = sprintf( 'Cc: %s', $associate['email'] );
            
            if ( empty( $components['additional_headers'] ) ) {
                $components['additional_headers'] = $cc_header;
            } else {
                $components['additional_headers'] .= "\n" . $cc_header;
            }
        }

        return $components;
    }
}
