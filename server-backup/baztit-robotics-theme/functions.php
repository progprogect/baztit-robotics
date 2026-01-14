<?php
/**
 * Baztit Robotics Theme Functions
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Theme Version
 */
define( 'BAZTIT_THEME_VERSION', '1.0.0' );

/**
 * Theme Setup
 */
require_once get_template_directory() . '/inc/class-theme-setup.php';
require_once get_template_directory() . '/inc/class-assets.php';
require_once get_template_directory() . '/inc/class-menus.php';
require_once get_template_directory() . '/inc/class-post-types.php';
require_once get_template_directory() . '/inc/class-seo.php';

/**
 * Initialize Theme
 */
function baztit_robotics_setup() {
	// Theme setup
	Baztit_Theme_Setup::init();
	
	// Enqueue assets
	Baztit_Assets::init();
	
	// Register menus
	Baztit_Menus::init();
	
	// Register custom post types
	Baztit_Post_Types::init();
	
	// SEO functions
	Baztit_SEO::init();
}
add_action( 'after_setup_theme', 'baztit_robotics_setup' );

/**
 * Flush rewrite rules on theme activation
 */
function baztit_robotics_flush_rewrite_rules() {
	// Register custom post types first
	Baztit_Post_Types::init();
	// Then flush rewrite rules
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'baztit_robotics_flush_rewrite_rules' );

/**
 * Add theme support
 */
function baztit_add_theme_support() {
	// Add default posts and comments RSS feed links to head
	add_theme_support( 'automatic-feed-links' );
	
	// Let WordPress manage the document title
	add_theme_support( 'title-tag' );
	
	// Enable support for Post Thumbnails
	add_theme_support( 'post-thumbnails' );
	
	// Set default thumbnail size
	set_post_thumbnail_size( 1200, 630, true );
	
	// Add image sizes
	add_image_size( 'baztit-hero', 1920, 1080, true );
	add_image_size( 'baztit-card', 800, 600, true );
	add_image_size( 'baztit-thumbnail', 400, 300, true );
	
	// Switch default core markup for search form, comment form, and comments
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'script',
		'style',
	) );
	
	// Add support for responsive embeds
	add_theme_support( 'responsive-embeds' );
	
	// Add support for custom logo
	add_theme_support( 'custom-logo', array(
		'height'      => 173,
		'width'       => 400,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	
	// Add support for wide and full alignments
	add_theme_support( 'align-wide' );
	
	// Add support for editor styles
	add_theme_support( 'editor-styles' );
	// Editor style file can be added later if needed
}
add_action( 'after_setup_theme', 'baztit_add_theme_support' );

/**
 * Set content width
 */
function baztit_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'baztit_content_width', 1280 );
}
add_action( 'after_setup_theme', 'baztit_content_width', 0 );

/**
 * Register widget areas
 */
function baztit_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 1', 'baztit-robotics' ),
		'id'            => 'footer-1',
		'description'   => esc_html__( 'Add widgets here.', 'baztit-robotics' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 2', 'baztit-robotics' ),
		'id'            => 'footer-2',
		'description'   => esc_html__( 'Add widgets here.', 'baztit-robotics' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 3', 'baztit-robotics' ),
		'id'            => 'footer-3',
		'description'   => esc_html__( 'Add widgets here.', 'baztit-robotics' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 4', 'baztit-robotics' ),
		'id'            => 'footer-4',
		'description'   => esc_html__( 'Add widgets here.', 'baztit-robotics' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'baztit_widgets_init' );

/**
 * Custom excerpt length
 */
function baztit_excerpt_length( $length ) {
	return 30;
}
add_filter( 'excerpt_length', 'baztit_excerpt_length', 999 );

/**
 * Custom excerpt more
 */
function baztit_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'baztit_excerpt_more' );

/**
 * Get theme asset URL
 */
function baztit_get_asset_url( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * Get theme image URL
 */
function baztit_get_image_url( $filename ) {
	return get_template_directory_uri() . '/assets/images/' . ltrim( $filename, '/' );
}

/**
 * Ensure Industries page uses correct template
 */
function baztit_ensure_industries_template() {
	// Временно отключено - вызывает ошибку при загрузке страницы
	// if ( is_page( 'industries' ) ) {
	// 	$industries_page = get_page_by_path( 'industries' );
	// 	if ( $industries_page ) {
	// 		$template_slug = get_page_template_slug( $industries_page->ID );
	// 		if ( $template_slug !== 'page-industries.php' ) {
	// 			update_post_meta( $industries_page->ID, '_wp_page_template', 'page-industries.php' );
	// 		}
	// 	}
	// }
}
// add_action( 'template_redirect', 'baztit_ensure_industries_template', 1 );

