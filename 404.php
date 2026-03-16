<?php
/**
 * 404 page template.
 *
 * @package LiftoffTheme
 */

get_header();
?>

<div class="container py-5 text-center">
	<h1 class="off-register"><?php esc_html_e( 'Page not found.', 'liftoff-theme' ); ?></h1>
	<p><?php esc_html_e( 'The page you\'re looking for doesn\'t exist or has been moved.', 'liftoff-theme' ); ?></p>
	<div class="mt-4">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-cta">
			<?php esc_html_e( 'Go home', 'liftoff-theme' ); ?>
		</a>
		<a href="<?php echo esc_url( home_url( '/field-guide/' ) ); ?>" class="ms-3">
			<?php esc_html_e( 'Browse the Field Guide', 'liftoff-theme' ); ?> &rarr;
		</a>
	</div>
</div>

<?php
get_footer();
