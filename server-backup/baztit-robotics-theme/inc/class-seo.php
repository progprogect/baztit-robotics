<?php
/**
 * SEO Functions Class
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Baztit_SEO {
	
	/**
	 * Initialize SEO functions
	 */
	public static function init() {
		add_action( 'wp_head', array( __CLASS__, 'add_schema_markup' ), 5 );
		add_action( 'wp_head', array( __CLASS__, 'add_og_tags' ), 5 );
		add_filter( 'document_title_parts', array( __CLASS__, 'custom_title' ) );
		// Yoast SEO filter (only if plugin is active)
		if ( defined( 'WPSEO_VERSION' ) ) {
			add_filter( 'wpseo_title', array( __CLASS__, 'custom_title' ) );
		}
	}
	
	/**
	 * Add Schema.org JSON-LD markup
	 */
	public static function add_schema_markup() {
		// Organization Schema (on homepage)
		if ( is_front_page() ) {
			self::output_organization_schema();
			self::output_website_schema();
		}
		
		// Service Schema (on Solutions pages)
		if ( is_singular( 'solution' ) ) {
			self::output_service_schema();
		}
		
		// Article Schema (on Case Studies)
		if ( is_singular( 'case_study' ) ) {
			self::output_article_schema();
		}
		
		// Breadcrumb Schema
		if ( ! is_front_page() ) {
			self::output_breadcrumb_schema();
		}
	}
	
	/**
	 * Output Organization Schema
	 */
	private static function output_organization_schema() {
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'     => 'Organization',
			'name'      => 'Baztit Robotics',
			'url'       => home_url(),
			'logo'      => get_template_directory_uri() . '/assets/images/logo.png',
			'description' => 'Agile Industrial Robotics Engineered for Production',
			'address'   => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Dubai',
				'addressCountry'  => 'AE',
			),
			'contactPoint' => array(
				'@type'       => 'ContactPoint',
				'telephone'   => '+971-XXX-XXXX',
				'contactType' => 'Customer Service',
				'email'       => 'info@baztit.com',
			),
		);
		
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
	
	/**
	 * Output Website Schema
	 */
	private static function output_website_schema() {
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'     => 'WebSite',
			'name'      => 'Baztit Robotics',
			'url'       => home_url(),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
		
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
	
	/**
	 * Output Service Schema
	 */
	private static function output_service_schema() {
		$description = get_the_excerpt();
		if ( ! $description ) {
			$description = wp_trim_words( get_the_content(), 30 );
		}
		
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'     => 'Service',
			'serviceType' => get_the_title(),
			'description' => $description,
			'provider' => array(
				'@type' => 'Organization',
				'name'  => 'Baztit Robotics',
			),
			'areaServed' => array(
				'@type' => 'Country',
				'name'  => 'United Arab Emirates',
			),
		);
		
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
	
	/**
	 * Output Article Schema
	 */
	private static function output_article_schema() {
		$post_id = get_queried_object_id();
		
		$description = get_the_excerpt();
		if ( ! $description ) {
			$description = wp_trim_words( get_the_content(), 30 );
		}
		
		$image = get_the_post_thumbnail_url( $post_id, 'full' );
		if ( ! $image ) {
			$image = get_template_directory_uri() . '/assets/images/logo.png';
		}
		
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'     => 'Article',
			'headline'  => get_the_title(),
			'description' => $description,
			'image'     => $image,
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'author'    => array(
				'@type' => 'Organization',
				'name'  => 'Baztit Robotics',
			),
			'publisher' => array(
				'@type' => 'Organization',
				'name'  => 'Baztit Robotics',
				'logo'  => array(
					'@type' => 'ImageObject',
					'url'   => get_template_directory_uri() . '/assets/images/logo.png',
				),
			),
		);
		
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
	
	/**
	 * Output Breadcrumb Schema
	 */
	private static function output_breadcrumb_schema() {
		$items = array();
		$position = 1;
		
		// Home
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position++,
			'name'     => 'Home',
			'item'     => home_url(),
		);
		
		// Current page
		if ( is_singular() ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'name'     => get_the_title(),
				'item'     => get_permalink(),
			);
		}
		
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		);
		
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
	
	/**
	 * Add Open Graph tags
	 */
	public static function add_og_tags() {
		if ( is_singular() ) {
			$post_id = get_queried_object_id();
			$image = get_the_post_thumbnail_url( $post_id, 'large' );
			if ( ! $image ) {
				$image = get_template_directory_uri() . '/assets/images/logo.png';
			}
			$description = get_the_excerpt();
			if ( ! $description ) {
				$description = wp_trim_words( get_the_content(), 30 );
			}
			
			echo '<meta property="og:type" content="' . ( is_singular( 'case_study' ) ? 'article' : 'website' ) . '" />' . "\n";
			echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '" />' . "\n";
			echo '<meta property="og:title" content="' . esc_attr( get_the_title() ) . '" />' . "\n";
			echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
			echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
			
			echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
			echo '<meta name="twitter:url" content="' . esc_url( get_permalink() ) . '" />' . "\n";
			echo '<meta name="twitter:title" content="' . esc_attr( get_the_title() ) . '" />' . "\n";
			echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
			echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
		}
	}
	
	/**
	 * Custom title filter
	 */
	public static function custom_title( $title ) {
		if ( is_front_page() ) {
			return 'Baztit Robotics - Industrial Automation Solutions';
		}
		
		return $title;
	}
}

