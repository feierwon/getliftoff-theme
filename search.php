<?php
/**
 * Search results template.
 *
 * @package LiftoffTheme
 */

get_header();
?>

<section class="page-hero page-hero--sm">
	<div class="container">
		<h1>
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'Results for "%s"', 'liftoff-theme' ),
				get_search_query()
			);
			?>
		</h1>
	</div>
</section>

<div class="container py-5">
	<?php if ( have_posts() ) : ?>
		<div class="search-results">
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="search-result">
					<h2 class="search-result__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<?php if ( has_excerpt() || get_the_content() ) : ?>
						<p class="search-result__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
					<?php endif; ?>
					<span class="search-result__type"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
				</article>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination( array(
			'prev_text' => __( '&laquo; Previous', 'liftoff-theme' ),
			'next_text' => __( 'Next &raquo;', 'liftoff-theme' ),
		) ); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No results found. Try a different search or browse the Field Guide.', 'liftoff-theme' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/field-guide/' ) ); ?>" class="btn btn-cta mt-3">
			<?php esc_html_e( 'Browse the Field Guide', 'liftoff-theme' ); ?>
		</a>
	<?php endif; ?>
</div>

<?php
get_footer();
