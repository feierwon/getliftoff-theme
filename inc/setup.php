<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package LiftoffTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and nav menus.
 *
 * @return void
 */
function liftoff_theme_setup(): void {
	// Let WordPress manage the <title> tag.
	add_theme_support( 'title-tag' );

	// Featured images.
	add_theme_support( 'post-thumbnails' );

	// HTML5 markup.
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Custom logo.
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	// Navigation menus.
	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'liftoff-theme' ),
		'footer'  => __( 'Footer Navigation', 'liftoff-theme' ),
	) );

	// Content width.
	if ( ! isset( $content_width ) ) {
		$content_width = 680;
	}

	// Image sizes.
	add_image_size( 'guide-card', 600, 400, true );
	add_image_size( 'og-image', 1200, 630, true );
}
add_action( 'after_setup_theme', 'liftoff_theme_setup' );
