<?php
/**
 * Plugin Name: Aura Motion Slider
 * Description: An elegant, GSAP-powered motion slider for Elementor.
 * Version: 1.0.0
 * Author: Gemini CLI
 * Text Domain: aura-motion-slider
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Aura Motion Slider Class
 */
final class Aura_Motion_Slider {

	/**
	 * Plugin Version
	 */
	const VERSION = '1.0.0';

	/**
	 * Minimum Elementor Version
	 */
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';

	/**
	 * Minimum PHP Version
	 */
	const MINIMUM_PHP_VERSION = '7.0';

	/**
	 * Instance
	 */
	private static $_instance = null;

	/**
	 * Instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'plugins_loaded', [ $this, 'init' ] );
	}

	/**
	 * Initialize the plugin
	 */
	public function init() {
		// Check if Elementor installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}

		// Register Widget
		add_action( 'elementor/widgets/register', [ $this, 'init_widgets' ] );

		// Register Scripts and Styles
		add_action( 'elementor/frontend/after_register_scripts', [ $this, 'widget_scripts' ] );
		add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'widget_styles' ] );
	}

	/**
	 * Admin notice if Elementor is not installed
	 */
	public function admin_notice_missing_main_plugin() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'aura-motion-slider' ),
			'<strong>' . esc_html__( 'Aura Motion Slider', 'aura-motion-slider' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'aura-motion-slider' ) . '</strong>'
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice if Elementor version is too low
	 */
	public function admin_notice_minimum_elementor_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'aura-motion-slider' ),
			'<strong>' . esc_html__( 'Aura Motion Slider', 'aura-motion-slider' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'aura-motion-slider' ) . '</strong>',
			self::MINIMUM_ELEMENTOR_VERSION
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice if PHP version is too low
	 */
	public function admin_notice_minimum_php_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'aura-motion-slider' ),
			'<strong>' . esc_html__( 'Aura Motion Slider', 'aura-motion-slider' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'aura-motion-slider' ) . '</strong>',
			self::MINIMUM_PHP_VERSION
		);
		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Register Widget
	 */
	public function init_widgets( $widgets_manager ) {
		require_once( __DIR__ . '/widgets/timed-cards-slider.php' );
		$widgets_manager->register( new \Aura_Motion_Slider_Widget() );
	}

	/**
	 * Register Widget Scripts
	 */
	public function widget_scripts() {
		wp_register_script( 'gsap-cdn', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', [], null, true );
		wp_register_script( 'aura-motion-slider-js', plugins_url( '/assets/js/timed-cards-slider.js', __FILE__ ), [ 'jquery', 'gsap-cdn' ], self::VERSION, true );
	}

	/**
	 * Register Widget Styles
	 */
	public function widget_styles() {
		wp_register_style( 'aura-motion-slider-css', plugins_url( '/assets/css/timed-cards-slider.css', __FILE__ ), [], self::VERSION );
	}
}

Aura_Motion_Slider::instance();
