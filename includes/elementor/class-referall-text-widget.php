<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReferAll_Text_Widget extends \Elementor\Widget_Text_Editor {

	public function get_name() {
		return 'referall_text';
	}

	public function get_title() {
		return esc_html__( 'ReferAll Text', 'referall' );
	}

	public function get_icon() {
		return 'eicon-text-area';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['editor'] ) ) {
			return;
		}

        // Replace tags and sanitize output (allow safe HTML)
        $content = wp_kses_post( ReferAll_Tracker::replace_tags( $settings['editor'] ) );

		$this->add_render_attribute( 'editor', 'class', 'elementor-text-editor' );

		echo '<div ' . $this->get_render_attribute_string( 'editor' ) . '>' . wp_kses_post( $content ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
