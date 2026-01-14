<?php
/**
 * Menus Management Class
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Baztit_Menus {
	
	/**
	 * Initialize menus
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_menus' ) );
		add_filter( 'nav_menu_link_attributes', array( __CLASS__, 'nav_menu_link_attributes' ), 10, 4 );
	}
	
	/**
	 * Register navigation menus
	 */
	public static function register_menus() {
		register_nav_menus( array(
			'primary' => esc_html__( 'Primary Menu', 'baztit-robotics' ),
			'footer'  => esc_html__( 'Footer Menu', 'baztit-robotics' ),
		) );
	}
	
	/**
	 * Add custom attributes to menu links
	 */
	public static function nav_menu_link_attributes( $atts, $item, $args, $depth ) {
		if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
			$atts['class'] = 'text-gray-300 hover:text-white text-sm font-medium transition-colors';
		}
		
		return $atts;
	}
	
	/**
	 * Get primary menu HTML
	 */
	public static function get_primary_menu() {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'menu_id'        => 'primary-menu',
			'container'      => false,
			'menu_class'     => 'hidden md:flex items-center gap-10',
			'fallback_cb'    => false,
		) );
	}
	
	/**
	 * Get mobile menu HTML
	 */
	public static function get_mobile_menu() {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'menu_id'        => 'mobile-menu',
			'container'      => false,
			'menu_class'     => 'flex flex-col gap-6 px-6 py-8',
			'fallback_cb'    => false,
		) );
	}
}

