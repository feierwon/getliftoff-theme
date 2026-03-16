<?php
/**
 * Liftoff Theme functions.
 *
 * @package LiftoffTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LIFTOFF_THEME_VERSION', '0.1.0' );
define( 'LIFTOFF_THEME_DIR', get_template_directory() );
define( 'LIFTOFF_THEME_URI', get_template_directory_uri() );

// Theme setup.
require_once LIFTOFF_THEME_DIR . '/inc/setup.php';
require_once LIFTOFF_THEME_DIR . '/inc/enqueue.php';
require_once LIFTOFF_THEME_DIR . '/inc/post-types.php';
require_once LIFTOFF_THEME_DIR . '/inc/taxonomies.php';
require_once LIFTOFF_THEME_DIR . '/inc/redirects.php';
require_once LIFTOFF_THEME_DIR . '/inc/helpers.php';
