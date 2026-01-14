<?php
/**
 * Theme Setup Class
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Baztit_Theme_Setup {
	
	/**
	 * Initialize theme setup
	 */
	public static function init() {
		add_action( 'after_setup_theme', array( __CLASS__, 'setup' ) );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
	}
	
	/**
	 * Theme setup
	 */
	public static function setup() {
		// Load text domain
		load_theme_textdomain( 'baztit-robotics', get_template_directory() . '/languages' );
	}
	
	/**
	 * Add custom body classes
	 */
	public static function body_class( $classes ) {
		// Add default dark mode class to body
		$classes[] = 'dark';
		
		// Add page slug to body class
		if ( is_singular() ) {
			global $post;
			if ( isset( $post->post_name ) ) {
				$classes[] = 'page-' . $post->post_name;
			}
		}
		
		return $classes;
	}
}

