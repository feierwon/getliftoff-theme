<?php
/**
 * Enqueue scripts and styles.
 *
 * @package LiftoffTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end assets.
 *
 * @return void
 */
function liftoff_theme_enqueue(): void {
	// Google Fonts — Radio Canada + Caveat.
	wp_enqueue_style(
		'liftoff-google-fonts',
		'https://fonts.googleapis.com/css2?family=Radio+Canada:wght@400;500;600;700&family=Caveat:wght@400;600&display=swap',
		array(),
		null
	);

	// Bootstrap (PurgeCSS build).
	wp_enqueue_style(
		'liftoff-bootstrap',
		LIFTOFF_THEME_URI . '/assets/css/bootstrap.min.css',
		array(),
		LIFTOFF_THEME_VERSION
	);

	// Main theme stylesheet.
	wp_enqueue_style(
		'liftoff-main',
		LIFTOFF_THEME_URI . '/assets/css/main.css',
		array( 'liftoff-bootstrap', 'liftoff-google-fonts' ),
		LIFTOFF_THEME_VERSION
	);

	// Bootstrap JS bundle (no jQuery).
	wp_enqueue_script(
		'liftoff-bootstrap',
		LIFTOFF_THEME_URI . '/assets/js/bootstrap.bundle.min.js',
		array(),
		LIFTOFF_THEME_VERSION,
		true
	);

	// Main theme JS.
	wp_enqueue_script(
		'liftoff-main',
		LIFTOFF_THEME_URI . '/assets/js/main.js',
		array(),
		LIFTOFF_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'liftoff_theme_enqueue' );

/**
 * Preconnect to Google Fonts for performance.
 *
 * @param array  $urls          Existing resource hints.
 * @param string $relation_type The relation type.
 * @return array Modified URLs.
 */
function liftoff_theme_resource_hints( array $urls, string $relation_type ): array {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.googleapis.com',
			'crossorigin' => '',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'liftoff_theme_resource_hints', 10, 2 );
