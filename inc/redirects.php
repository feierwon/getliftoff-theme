<?php
/**
 * /go/ redirect handler.
 *
 * Registers a rewrite rule for /go/{slug} and performs 301 redirects
 * to destinations managed via the liftoff_redirect CPT.
 *
 * @package LiftoffTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the /go/ rewrite rule and query var.
 *
 * @return void
 */
function liftoff_theme_go_rewrite(): void {
	add_rewrite_rule( '^go/([^/]+)/?$', 'index.php?liftoff_go_slug=$matches[1]', 'top' );
}
add_action( 'init', 'liftoff_theme_go_rewrite' );

/**
 * Register the custom query variable.
 *
 * @param array $vars Existing query vars.
 * @return array Modified query vars.
 */
function liftoff_theme_go_query_var( array $vars ): array {
	$vars[] = 'liftoff_go_slug';
	return $vars;
}
add_filter( 'query_vars', 'liftoff_theme_go_query_var' );

/**
 * Handle the redirect on template_redirect.
 *
 * @return void
 */
function liftoff_theme_go_redirect(): void {
	$slug = get_query_var( 'liftoff_go_slug' );

	if ( ! $slug ) {
		return;
	}

	$slug = sanitize_key( $slug );

	$posts = get_posts( array(
		'post_type'      => 'liftoff_redirect',
		'meta_key'       => 'redirect_slug',
		'meta_value'     => $slug,
		'posts_per_page' => 1,
		'post_status'    => 'publish',
	) );

	if ( $posts ) {
		$destination = get_post_meta( $posts[0]->ID, 'redirect_destination', true );
		if ( $destination ) {
			wp_redirect( esc_url_raw( $destination ), 301 );
			exit;
		}
	}

	// No matching redirect — 404.
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
}
add_action( 'template_redirect', 'liftoff_theme_go_redirect' );

/**
 * Flush rewrite rules on theme activation.
 *
 * @return void
 */
function liftoff_theme_flush_rewrites(): void {
	liftoff_theme_go_rewrite();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'liftoff_theme_flush_rewrites' );
