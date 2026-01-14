<?php
/**
 * Assets Management Class
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Baztit_Assets {
	
	/**
	 * Initialize assets
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_styles' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_scripts' ) );
		add_action( 'wp_head', array( __CLASS__, 'add_fonts' ) );
		// Tailwind Config - must be added after Tailwind script loads
		add_action( 'wp_head', array( __CLASS__, 'add_tailwind_config' ), 5 );
		// Disable WordPress default styles that conflict with custom theme
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'dequeue_wp_styles' ), 100 );
	}
	
	/**
	 * Dequeue WordPress default styles
	 */
	public static function dequeue_wp_styles() {
		// Remove WordPress block library styles (not needed for custom theme)
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
		wp_deregister_style( 'wp-block-library' );
		wp_deregister_style( 'wp-block-library-theme' );
		wp_deregister_style( 'classic-theme-styles' );
		wp_deregister_style( 'global-styles' );
	}
	
	/**
	 * Enqueue styles
	 */
	public static function enqueue_styles() {
		$theme_version = BAZTIT_THEME_VERSION;
		
		// Google Fonts
		wp_enqueue_style(
			'baztit-fonts',
			'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Montserrat:wght@600;700;800&display=swap',
			array(),
			null
		);
		
		// Material Symbols
		wp_enqueue_style(
			'baztit-material-symbols',
			'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
			array(),
			null
		);
		
		// Tailwind CSS (via CDN) - must be loaded in head before other styles
		wp_enqueue_script(
			'baztit-tailwind',
			'https://cdn.tailwindcss.com?plugins=forms,container-queries',
			array(),
			null,
			false
		);
		// Ensure Tailwind config loads after Tailwind script
		wp_add_inline_script( 'baztit-tailwind', '', 'after' );
		
		// Main CSS
		wp_enqueue_style(
			'baztit-main',
			get_template_directory_uri() . '/assets/css/main.css',
			array(),
			$theme_version
		);
		
		// Components CSS
		wp_enqueue_style(
			'baztit-components',
			get_template_directory_uri() . '/assets/css/components.css',
			array( 'baztit-main' ),
			$theme_version
		);
		
		// Utilities CSS
		wp_enqueue_style(
			'baztit-utilities',
			get_template_directory_uri() . '/assets/css/utilities.css',
			array( 'baztit-main' ),
			$theme_version
		);
		
		// Animations CSS
		wp_enqueue_style(
			'baztit-animations',
			get_template_directory_uri() . '/assets/css/animations.css',
			array( 'baztit-main' ),
			$theme_version
		);
		
		// Theme style (for WordPress)
		wp_enqueue_style(
			'baztit-style',
			get_stylesheet_uri(),
			array( 'baztit-main', 'baztit-components', 'baztit-utilities', 'baztit-animations' ),
			$theme_version
		);
	}
	
	/**
	 * Enqueue scripts
	 */
	public static function enqueue_scripts() {
		$theme_version = BAZTIT_THEME_VERSION;
		
		// Navigation script
		wp_enqueue_script(
			'baztit-navigation',
			get_template_directory_uri() . '/assets/js/components/navigation.js',
			array(),
			$theme_version,
			true
		);
		
		// Main script
		wp_enqueue_script(
			'baztit-main',
			get_template_directory_uri() . '/assets/js/main.js',
			array( 'baztit-navigation' ),
			$theme_version,
			true
		);
		
		// Localize script for AJAX
		wp_localize_script( 'baztit-main', 'baztitAjax', array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'baztit-nonce' ),
		) );
	}
	
	/**
	 * Add fonts preconnect
	 */
	public static function add_fonts() {
		?>
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<?php
	}
	
	/**
	 * Add Tailwind config
	 */
	public static function add_tailwind_config() {
		// Only add config if Tailwind script is enqueued
		if ( wp_script_is( 'baztit-tailwind', 'enqueued' ) ) {
			?>
			<script id="tailwind-config">
			if (typeof tailwind !== 'undefined') {
				tailwind.config = {
					darkMode: "class",
					theme: {
						extend: {
							colors: {
								"primary": "#0a2461",
								"accent": "#FF6B35",
								"secondary-accent": "#3BCEAC",
								"background-light": "#f6f6f8",
								"background-dark": "#0B1019",
								"card-dark": "#151b26",
							},
							fontFamily: {
								"display": ["Montserrat", "sans-serif"],
								"body": ["Inter", "sans-serif"],
							},
							borderRadius: {
								"DEFAULT": "0.125rem",
								"lg": "0.25rem",
								"xl": "0.5rem",
								"full": "0.75rem"
							},
						},
					},
				}
			}
			</script>
			<?php
		}
	}
}

