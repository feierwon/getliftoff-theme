<?php
/**
 * Sidebar template (used in Docs).
 *
 * @package LiftoffTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_active_sidebar( 'docs-sidebar' ) ) {
	dynamic_sidebar( 'docs-sidebar' );
}
