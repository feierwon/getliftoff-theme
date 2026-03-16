<?php
/**
 * Custom taxonomies for Field Guide.
 *
 * @package LiftoffTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Field Guide taxonomy.
 *
 * @return void
 */
function liftoff_theme_register_taxonomies(): void {
	register_taxonomy( 'guide_category', 'liftoff_guide', array(
		'labels'       => array(
			'name'          => __( 'Guide Categories', 'liftoff-theme' ),
			'singular_name' => __( 'Guide Category', 'liftoff-theme' ),
			'add_new_item'  => __( 'Add New Category', 'liftoff-theme' ),
			'edit_item'     => __( 'Edit Category', 'liftoff-theme' ),
			'search_items'  => __( 'Search Categories', 'liftoff-theme' ),
			'all_items'     => __( 'All Categories', 'liftoff-theme' ),
			'menu_name'     => __( 'Categories', 'liftoff-theme' ),
		),
		'hierarchical' => true,
		'public'       => true,
		'rewrite'      => array( 'slug' => 'field-guide/category', 'with_front' => false ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'liftoff_theme_register_taxonomies' );
