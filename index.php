<?php
/**
 * Fallback template.
 *
 * @package LiftoffTheme
 */

get_header();
?>

<div class="container py-5">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'liftoff-theme' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
