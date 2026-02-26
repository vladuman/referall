<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReferAll_Title_Widget extends \Elementor\Widget_Heading {

	public function get_name() {
		return 'referall_title';
	}

	public function get_title() {
		return esc_html__( 'ReferAll Title', 'referall' );
	}

	public function get_icon() {
		return 'eicon-t-letter';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['title'] ) ) {
			return;
		}

        // Replace tags and escape output
        $title = esc_html( ReferAll_Tracker::replace_tags( $settings['title'] ) );

		$this->add_render_attribute( 'title', 'class', 'elementor-heading-title' );

		if ( ! empty( $settings['size'] ) ) {
			$this->add_render_attribute( 'title', 'class', 'elementor-size-' . $settings['size'] );
		}

		$header_tag = \Elementor\Utils::validate_html_tag( $settings['header_size'] );

		echo '<' . esc_html( $header_tag ) . ' ';
		$this->print_render_attribute_string( 'title' );
		echo '>' . wp_kses_post( $title ) . '</' . esc_html( $header_tag ) . '>';
	}
}
