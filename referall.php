<?php
/**
 * Plugin Name: ReferAll
 * Description: Affiliate referral tracking system with Elementor and CF7 integration.
 * Version: 1.1.0
 * Author: Wayne Technologies
 * Text Domain: referall
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Main class
class ReferAll {
    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
    }

    private function define_constants() {
        define( 'REFERALL_VERSION', '1.0.0' );
        define( 'REFERALL_PATH', plugin_dir_path( __FILE__ ) );
        define( 'REFERALL_URL', plugin_dir_url( __FILE__ ) );
    }

    private function includes() {
        require_once REFERALL_PATH . 'includes/class-referall-cpt.php';
        require_once REFERALL_PATH . 'includes/class-referall-tracker.php';
        require_once REFERALL_PATH . 'includes/class-referall-cf7.php';
    }

    private function init_hooks() {
        add_action( 'plugins_loaded', [ $this, 'init_components' ] );
        add_action( 'elementor/widgets/register', [ $this, 'register_elementor_widget' ] );
        add_action( 'elementor/init', [ $this, 'init_elementor_features' ] );
    }

    public function init_components() {
        new ReferAll_CPT();
        new ReferAll_Tracker();
        
        if ( defined( 'WPCF7_VERSION' ) ) {
            new ReferAll_CF7();
        }
    }

    public function init_elementor_features() {
        require_once REFERALL_PATH . 'includes/elementor/class-referall-visibility.php';
        new ReferAll_Visibility();
    }

    public function register_elementor_widget( $widgets_manager ) {
        if ( ! did_action( 'elementor/loaded' ) ) {
            return;
        }
        require_once REFERALL_PATH . 'includes/elementor/class-referall-widget.php';
        require_once REFERALL_PATH . 'includes/elementor/class-referall-title-widget.php';
        require_once REFERALL_PATH . 'includes/elementor/class-referall-text-widget.php';

        $widgets_manager->register( new \ReferAll_Widget() );
        $widgets_manager->register( new \ReferAll_Title_Widget() );
        $widgets_manager->register( new \ReferAll_Text_Widget() );
    }
}

// Start the plugin
ReferAll::get_instance();
