<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ReferAll_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'referall_logo';
	}

	public function get_title() {
		return esc_html__( 'ReferAll Logo', 'referall' );
	}

	public function get_icon() {
		return 'eicon-image';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_style',
			[
				'label' => esc_html__( 'Style', 'referall' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

        $this->add_responsive_control(
			'logo_width',
			[
				'label' => esc_html__( 'Width', 'referall' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .referall-logo' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_responsive_control(
			'logo_max_width',
			[
				'label' => esc_html__( 'Max Width', 'referall' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .referall-logo' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_responsive_control(
			'logo_height',
			[
				'label' => esc_html__( 'Height', 'referall' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .referall-logo' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
			'logo_opacity',
			[
				'label' => esc_html__( 'Opacity', 'referall' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0.1,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .referall-logo' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
        $ref_id = ReferAll_Tracker::get_current_referral_id();

        if ( empty( $ref_id ) ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div class="elementor-alert elementor-alert-info">' . esc_html__( 'ReferAll: No referral cookie found.', 'referall' ) . '</div>';
            }
            return;
        }

        $associate = ReferAll_Tracker::get_associate_data( $ref_id );

        if ( ! $associate || empty( $associate['logo'] ) ) {
             if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div class="elementor-alert elementor-alert-warning">' . esc_html__( 'ReferAll: Logo not found for associate.', 'referall' ) . '</div>';
            }
            return;
        }

		?>
		<div class="referall-logo-container">
            <img src="<?php echo esc_url( $associate['logo'] ); ?>" alt="<?php echo esc_attr( $associate['name'] ); ?>" class="referall-logo">
		</div>
		<?php
	}
}
