<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReferAll_Visibility {

    public function __construct() {
        // Register controls in the Advanced tab for all element types
        add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'register_controls' ], 10, 2 );

        // 1. Disable Elementor's server-side cache for dynamic elements
        add_filter( 'elementor/element/is_dynamic_content', [ $this, 'is_dynamic_content' ], 10, 3 );

        // 2. Control rendering using the standard Elementor should_render filters
        add_filter( 'elementor/frontend/widget/should_render', [ $this, 'should_render_element' ], 10, 2 );
        add_filter( 'elementor/frontend/section/should_render', [ $this, 'should_render_element' ], 10, 2 );
        add_filter( 'elementor/frontend/container/should_render', [ $this, 'should_render_element' ], 10, 2 );
        add_filter( 'elementor/frontend/column/should_render', [ $this, 'should_render_element' ], 10, 2 );

        // In editor mode, show a visual indicator instead of hiding
        add_action( 'elementor/frontend/before_render', [ $this, 'editor_indicator' ], 10, 1 );
    }

    public function register_controls( $element, $args ) {
        $element->start_controls_section(
            'referall_visibility_section',
            [
                'label' => esc_html__( 'ReferAll Visibility', 'referall' ),
                'tab' => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'referall_visibility_mode',
            [
                'label' => esc_html__( 'Visibility Mode', 'referall' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => esc_html__( 'Always Visible', 'referall' ),
                    'show_if_ref' => esc_html__( 'Show Only If Referral Cookie Exists', 'referall' ),
                    'hide_if_ref' => esc_html__( 'Hide If Referral Cookie Exists', 'referall' ),
                ],
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Force Elementor to treat elements with ReferAll settings as dynamic.
     * This prevents them from being cached with stale data.
     */
    public function is_dynamic_content( $is_dynamic, $raw_data, $element ) {
        if ( $is_dynamic ) {
            return true;
        }

        // Disable cache if visibility controls are used
        $mode = $element->get_settings( 'referall_visibility_mode' );
        if ( ! empty( $mode ) ) {
            return true;
        }

        // Disable cache for our custom widgets (since they contain dynamic tags)
        $our_widgets = [ 'referall_logo', 'referall_title', 'referall_text' ];
        if ( in_array( $element->get_name(), $our_widgets, true ) ) {
            return true;
        }

        return $is_dynamic;
    }

    /**
     * Determine if an element should be rendered based on visibility settings.
     */
    public function should_render_element( $should_render, $element ) {
        // Never hide in editor or preview mode
        if ( \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
            return $should_render;
        }

        $mode = $element->get_settings( 'referall_visibility_mode' );
        if ( empty( $mode ) ) {
            return $should_render;
        }

        $ref_id = $this->get_current_ref_id();
        $has_ref = ! empty( $ref_id );

        if ( 'show_if_ref' === $mode && ! $has_ref ) {
            return false;
        }

        if ( 'hide_if_ref' === $mode && $has_ref ) {
            return false;
        }

        return $should_render;
    }

    /**
     * Get the current referral ID with GET fallback for immediate detection on landing.
     */
    private function get_current_ref_id() {
        // 1. Try Cookie
        $ref_id = ReferAll_Tracker::get_current_referral_id();
        
        // 2. Fallback to $_GET for the very first page load
        /**
         * SECURITY NOTE: Nonce verification is intentionally omitted here.
         * This handles immediate visibility on landing from a public referral link.
         * Standard defensive measures are applied:
         * 1. sanitize_text_field for initial cleanup.
         * 2. get_page_by_path() to strictly validate against known associate slugs.
         */
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( empty( $ref_id ) && isset( $_GET['ref'] ) ) {
            $ref_id = sanitize_text_field( wp_unslash( $_GET['ref'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            // Validate against DB to prevent spoofing
            $associate = get_page_by_path( $ref_id, OBJECT, 'referall_associate' );
            if ( ! $associate ) {
                $ref_id = '';
            }
        }

        return $ref_id;
    }

    /**
     * In editor mode, show a visual indicator for elements that would be hidden.
     */
    public function editor_indicator( $element ) {
        if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
            return;
        }

        $mode = $element->get_settings( 'referall_visibility_mode' );
        if ( empty( $mode ) ) {
            return;
        }

        $ref_id = $this->get_current_ref_id();
        $has_ref = ! empty( $ref_id );
        $would_hide = false;

        if ( 'show_if_ref' === $mode && ! $has_ref ) {
            $would_hide = true;
        } elseif ( 'hide_if_ref' === $mode && $has_ref ) {
            $would_hide = true;
        }

        if ( $would_hide ) {
            $element->add_render_attribute( '_wrapper', 'style', 'opacity: 0.4; outline: 2px dashed #e74c3c;' );
            $element->add_render_attribute( '_wrapper', 'title', esc_html__( 'ReferAll: This element will be hidden on the frontend.', 'referall' ) );
        }
    }
}
