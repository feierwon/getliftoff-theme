<?php
/**
 * Template Name: Full Width
 *
 * No sidebar, full container width.
 *
 * @package LiftoffTheme
 */

get_header();
?>

<div class="container py-5">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
			<h1 class="off-register"><?php the_title(); ?></h1>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
