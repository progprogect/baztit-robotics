<?php
/**
 * Custom Post Types Class
 *
 * @package Baztit_Robotics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Baztit_Post_Types {
	
	/**
	 * Initialize custom post types
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_solutions' ) );
		add_action( 'init', array( __CLASS__, 'register_case_studies' ) );
		add_action( 'init', array( __CLASS__, 'register_industries' ) );
		add_action( 'init', array( __CLASS__, 'register_taxonomies' ) );
	}
	
	/**
	 * Register Solutions post type
	 */
	public static function register_solutions() {
		$labels = array(
			'name'               => _x( 'Solutions', 'post type general name', 'baztit-robotics' ),
			'singular_name'      => _x( 'Solution', 'post type singular name', 'baztit-robotics' ),
			'menu_name'          => _x( 'Solutions', 'admin menu', 'baztit-robotics' ),
			'name_admin_bar'     => _x( 'Solution', 'add new on admin bar', 'baztit-robotics' ),
			'add_new'            => _x( 'Add New', 'solution', 'baztit-robotics' ),
			'add_new_item'       => __( 'Add New Solution', 'baztit-robotics' ),
			'new_item'           => __( 'New Solution', 'baztit-robotics' ),
			'edit_item'          => __( 'Edit Solution', 'baztit-robotics' ),
			'view_item'          => __( 'View Solution', 'baztit-robotics' ),
			'all_items'          => __( 'All Solutions', 'baztit-robotics' ),
			'search_items'       => __( 'Search Solutions', 'baztit-robotics' ),
			'parent_item_colon'  => __( 'Parent Solutions:', 'baztit-robotics' ),
			'not_found'          => __( 'No solutions found.', 'baztit-robotics' ),
			'not_found_in_trash' => __( 'No solutions found in Trash.', 'baztit-robotics' ),
		);
		
		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => array( 
				'slug'       => 'solutions',
				'with_front' => false,
				'feeds'      => true,
				'pages'      => true,
			),
			'capability_type'    => 'post',
			'has_archive'        => false, // Отключаем архив, используем страницу Solutions
			'hierarchical'       => false,
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-admin-tools',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest'       => true,
		);
		
		register_post_type( 'solution', $args );
	}
	
	/**
	 * Register Case Studies post type
	 */
	public static function register_case_studies() {
		$labels = array(
			'name'               => _x( 'Case Studies', 'post type general name', 'baztit-robotics' ),
			'singular_name'      => _x( 'Case Study', 'post type singular name', 'baztit-robotics' ),
			'menu_name'          => _x( 'Case Studies', 'admin menu', 'baztit-robotics' ),
			'name_admin_bar'     => _x( 'Case Study', 'add new on admin bar', 'baztit-robotics' ),
			'add_new'            => _x( 'Add New', 'case study', 'baztit-robotics' ),
			'add_new_item'       => __( 'Add New Case Study', 'baztit-robotics' ),
			'new_item'           => __( 'New Case Study', 'baztit-robotics' ),
			'edit_item'          => __( 'Edit Case Study', 'baztit-robotics' ),
			'view_item'          => __( 'View Case Study', 'baztit-robotics' ),
			'all_items'          => __( 'All Case Studies', 'baztit-robotics' ),
			'search_items'       => __( 'Search Case Studies', 'baztit-robotics' ),
			'parent_item_colon'  => __( 'Parent Case Studies:', 'baztit-robotics' ),
			'not_found'          => __( 'No case studies found.', 'baztit-robotics' ),
			'not_found_in_trash' => __( 'No case studies found in Trash.', 'baztit-robotics' ),
		);
		
		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => array( 
				'slug'       => 'case-studies',
				'with_front' => false,
				'feeds'      => true,
				'pages'      => true,
			),
			'capability_type'    => 'post',
			'has_archive'        => false, // Отключаем архив, используем страницу Case Studies
			'hierarchical'       => false,
			'menu_position'      => 6,
			'menu_icon'          => 'dashicons-portfolio',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest'       => true,
		);
		
		register_post_type( 'case_study', $args );
	}
	
	/**
	 * Register Industries post type
	 */
	public static function register_industries() {
		$labels = array(
			'name'               => _x( 'Industries', 'post type general name', 'baztit-robotics' ),
			'singular_name'      => _x( 'Industry', 'post type singular name', 'baztit-robotics' ),
			'menu_name'          => _x( 'Industries', 'admin menu', 'baztit-robotics' ),
			'name_admin_bar'     => _x( 'Industry', 'add new on admin bar', 'baztit-robotics' ),
			'add_new'            => _x( 'Add New', 'industry', 'baztit-robotics' ),
			'add_new_item'       => __( 'Add New Industry', 'baztit-robotics' ),
			'new_item'           => __( 'New Industry', 'baztit-robotics' ),
			'edit_item'          => __( 'Edit Industry', 'baztit-robotics' ),
			'view_item'          => __( 'View Industry', 'baztit-robotics' ),
			'all_items'          => __( 'All Industries', 'baztit-robotics' ),
			'search_items'       => __( 'Search Industries', 'baztit-robotics' ),
			'parent_item_colon'  => __( 'Parent Industries:', 'baztit-robotics' ),
			'not_found'          => __( 'No industries found.', 'baztit-robotics' ),
			'not_found_in_trash' => __( 'No industries found in Trash.', 'baztit-robotics' ),
		);
		
		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => array( 
				'slug'       => 'industries',
				'with_front' => false,
				'feeds'      => true,
				'pages'      => true,
			),
			'capability_type'    => 'post',
			'has_archive'        => false, // Отключаем архив, используем страницу Industries
			'hierarchical'       => false,
			'menu_position'      => 7,
			'menu_icon'          => 'dashicons-building',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest'       => true,
		);
		
		register_post_type( 'industry', $args );
	}
	
	/**
	 * Register taxonomies
	 */
	public static function register_taxonomies() {
		// Solution Categories
		register_taxonomy( 'solution_category', array( 'solution' ), array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => _x( 'Solution Categories', 'taxonomy general name', 'baztit-robotics' ),
				'singular_name'     => _x( 'Solution Category', 'taxonomy singular name', 'baztit-robotics' ),
				'search_items'      => __( 'Search Categories', 'baztit-robotics' ),
				'all_items'         => __( 'All Categories', 'baztit-robotics' ),
				'parent_item'       => __( 'Parent Category', 'baztit-robotics' ),
				'parent_item_colon' => __( 'Parent Category:', 'baztit-robotics' ),
				'edit_item'         => __( 'Edit Category', 'baztit-robotics' ),
				'update_item'       => __( 'Update Category', 'baztit-robotics' ),
				'add_new_item'      => __( 'Add New Category', 'baztit-robotics' ),
				'new_item_name'     => __( 'New Category Name', 'baztit-robotics' ),
				'menu_name'         => __( 'Categories', 'baztit-robotics' ),
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'solution-category' ),
			'show_in_rest'      => true,
		) );
		
		// Industry Categories
		register_taxonomy( 'industry_category', array( 'industry' ), array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => _x( 'Industry Categories', 'taxonomy general name', 'baztit-robotics' ),
				'singular_name'     => _x( 'Industry Category', 'taxonomy singular name', 'baztit-robotics' ),
				'search_items'      => __( 'Search Categories', 'baztit-robotics' ),
				'all_items'         => __( 'All Categories', 'baztit-robotics' ),
				'parent_item'       => __( 'Parent Category', 'baztit-robotics' ),
				'parent_item_colon' => __( 'Parent Category:', 'baztit-robotics' ),
				'edit_item'         => __( 'Edit Category', 'baztit-robotics' ),
				'update_item'       => __( 'Update Category', 'baztit-robotics' ),
				'add_new_item'      => __( 'Add New Category', 'baztit-robotics' ),
				'new_item_name'     => __( 'New Category Name', 'baztit-robotics' ),
				'menu_name'         => __( 'Categories', 'baztit-robotics' ),
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'industry-category' ),
			'show_in_rest'      => true,
		) );
		
		// Case Study Tags
		register_taxonomy( 'case_study_tag', array( 'case_study' ), array(
			'hierarchical'      => false,
			'labels'            => array(
				'name'                       => _x( 'Case Study Tags', 'taxonomy general name', 'baztit-robotics' ),
				'singular_name'              => _x( 'Case Study Tag', 'taxonomy singular name', 'baztit-robotics' ),
				'search_items'                => __( 'Search Tags', 'baztit-robotics' ),
				'popular_items'              => __( 'Popular Tags', 'baztit-robotics' ),
				'all_items'                  => __( 'All Tags', 'baztit-robotics' ),
				'edit_item'                  => __( 'Edit Tag', 'baztit-robotics' ),
				'update_item'                => __( 'Update Tag', 'baztit-robotics' ),
				'add_new_item'               => __( 'Add New Tag', 'baztit-robotics' ),
				'new_item_name'              => __( 'New Tag Name', 'baztit-robotics' ),
				'separate_items_with_commas' => __( 'Separate tags with commas', 'baztit-robotics' ),
				'add_or_remove_items'        => __( 'Add or remove tags', 'baztit-robotics' ),
				'choose_from_most_used'      => __( 'Choose from the most used tags', 'baztit-robotics' ),
				'not_found'                  => __( 'No tags found.', 'baztit-robotics' ),
				'menu_name'                  => __( 'Tags', 'baztit-robotics' ),
			),
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'case-study-tag' ),
			'show_in_rest'      => true,
		) );
	}
}

