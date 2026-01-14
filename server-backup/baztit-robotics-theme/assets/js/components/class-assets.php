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
		add_action( 'wp_head', array( __CLASS__, 'add_tailwind_config' ), 20 );
		// Disable WordPress default styles early - before they are enqueued
		add_action( 'init', array( __CLASS__, 'disable_wp_styles_early' ), 1 );
		// Disable WordPress default styles that conflict with custom theme
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'dequeue_wp_styles' ), 100 );
		// Also disable on print_styles hook
		add_action( 'wp_print_styles', array( __CLASS__, 'dequeue_wp_styles' ), 100 );
		// Remove inline styles from wp-block-library
		add_filter( 'style_loader_tag', array( __CLASS__, 'remove_wp_inline_styles' ), 10, 2 );
	}
	
	/**
	 * Disable WordPress styles early
	 */
	public static function disable_wp_styles_early() {
		// Remove support for block styles to prevent WordPress from loading them
		remove_theme_support( 'wp-block-styles' );
		// Disable classic theme styles
		add_filter( 'should_load_separate_core_block_assets', '__return_false' );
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
		wp_dequeue_style( 'wp-block-library-inline-css' );
		wp_deregister_style( 'wp-block-library' );
		wp_deregister_style( 'wp-block-library-theme' );
		wp_deregister_style( 'classic-theme-styles' );
		wp_deregister_style( 'global-styles' );
		wp_deregister_style( 'wp-block-library-inline-css' );
	}
	
	/**
	 * Remove WordPress inline styles
	 */
	public static function remove_wp_inline_styles( $tag, $handle ) {
		// Remove inline styles for WordPress block library
		if ( in_array( $handle, array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles', 'wp-block-library-inline-css' ), true ) ) {
			return '';
		}
		return $tag;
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
		
		// Theme style (for WordPress) - load last to override everything
		wp_enqueue_style(
			'baztit-style',
			get_stylesheet_uri(),
			array( 'baztit-main', 'baztit-components', 'baztit-utilities', 'baztit-animations' ),
			$theme_version
		);
		
		// Add inline styles to override WordPress defaults with higher specificity
		$override_css = '
			body {
				font-family: "Inter", sans-serif !important;
				-webkit-font-smoothing: antialiased !important;
				-moz-osx-font-smoothing: grayscale !important;
			}
			.wp-block-library,
			.wp-block-library-theme,
			.classic-theme-styles,
			.global-styles {
				display: none !important;
			}
			/* Mobile responsive fixes */
			@media (max-width: 767px) {
				/* Ensure desktop navigation is hidden on mobile */
				header .desktop-nav,
				header > div > nav.desktop-nav,
				header nav.desktop-nav {
					display: none !important;
					visibility: hidden !important;
					opacity: 0 !important;
					height: 0 !important;
					overflow: hidden !important;
				}
				/* Hide desktop CTA button on mobile */
				header > div > div.hidden.md\\:flex {
					display: none !important;
				}
				/* Ensure mobile menu button is visible */
				.mobile-menu-button {
					display: flex !important;
					visibility: visible !important;
				}
				/* Mobile menu visibility - override Tailwind hidden class */
				.mobile-menu {
					transition: opacity 0.3s ease, visibility 0.3s ease !important;
				}
				/* Hide menu when it has hidden class */
				.mobile-menu.hidden,
				div.mobile-menu.hidden,
				header .mobile-menu.hidden {
					display: none !important;
					visibility: hidden !important;
					opacity: 0 !important;
					pointer-events: none !important;
				}
				/* Force mobile menu to be visible when NOT hidden - use very specific selectors */
				div.mobile-menu:not(.hidden),
				div.mobile-menu.mobile-menu-open,
				header .mobile-menu:not(.hidden),
				header .mobile-menu.mobile-menu-open,
				header div.mobile-menu:not(.hidden),
				header div.mobile-menu.mobile-menu-open {
					display: block !important;
					visibility: visible !important;
					opacity: 1 !important;
					pointer-events: auto !important;
					z-index: 9999 !important;
					position: fixed !important;
					top: 0 !important;
					left: 0 !important;
					right: 0 !important;
					bottom: 0 !important;
					width: 100vw !important;
					height: 100vh !important;
					background-color: #050a1f !important;
					padding-top: 5rem !important;
					overflow-y: auto !important;
				}
				/* Ensure mobile menu close button is visible */
				.mobile-menu-close,
				.mobile-menu .mobile-menu-close,
				.mobile-menu:not(.hidden) .mobile-menu-close,
				.mobile-menu.mobile-menu-open .mobile-menu-close,
				header .mobile-menu:not(.hidden) .mobile-menu-close,
				header .mobile-menu.mobile-menu-open .mobile-menu-close {
					display: flex !important;
					visibility: visible !important;
					opacity: 1 !important;
					z-index: 10000 !important;
					cursor: pointer !important;
					pointer-events: auto !important;
					position: absolute !important;
					top: 1.5rem !important;
					right: 1.5rem !important;
				}
				.mobile-menu.hidden .mobile-menu-close,
				header .mobile-menu.hidden .mobile-menu-close {
					display: none !important;
				}
				/* Hero section responsive text */
				section h1 {
					font-size: 2.5rem !important;
					line-height: 1.1 !important;
				}
				section h2 {
					font-size: 2rem !important;
					line-height: 1.2 !important;
				}
				/* Button responsive sizing */
				section a[class*="h-14"] {
					min-width: auto !important;
					width: 100% !important;
					font-size: 0.875rem !important;
					padding: 0.75rem 1rem !important;
					height: auto !important;
					min-height: 3rem !important;
				}
				/* Footer responsive grid */
				footer .grid {
					grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
				}
				/* Form responsive */
				form input,
				form textarea,
				form select {
					width: 100% !important;
				}
				/* Stats bar responsive */
				section .grid.grid-cols-2 {
					grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
				}
			}
		';
		wp_add_inline_style( 'baztit-style', $override_css );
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
		// Add config after Tailwind script loads
		?>
		<script id="tailwind-config">
		(function() {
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
			} else {
				// Wait for Tailwind to load
				document.addEventListener('DOMContentLoaded', function() {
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
				});
			}
		})();
		</script>
		<?php
	}
}

