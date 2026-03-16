<?php
/**
 * Field Guide archive (index page).
 *
 * @package LiftoffTheme
 */

get_header();
?>

<section class="page-hero page-hero--sm">
	<div class="container">
		<span class="accent-type"><?php esc_html_e( 'The Field Guide', 'liftoff-theme' ); ?></span>
		<h1 class="off-register"><?php esc_html_e( 'The Field Guide', 'liftoff-theme' ); ?></h1>
		<p><?php esc_html_e( 'Plain-English guides for the person who got handed the website. Understand what you have, what can go wrong, and what to do about it.', 'liftoff-theme' ); ?></p>
	</div>
</section>

<div class="container py-5">
	<?php if ( have_posts() ) : ?>
		<div class="guide-grid row">
			<?php while ( have_posts() ) : the_post(); ?>
				<div class="col-md-6 col-lg-4 mb-4">
					<article class="guide-card">
						<?php
						$categories = get_the_terms( get_the_ID(), 'guide_category' );
						if ( $categories && ! is_wp_error( $categories ) ) :
						?>
							<span class="guide-card__category"><?php echo esc_html( $categories[0]->name ); ?></span>
						<?php endif; ?>
						<h2 class="guide-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="guide-card__deck"><?php echo esc_html( liftoff_theme_guide_intro() ); ?></p>
						<div class="guide-card__meta">
							<span class="guide-card__time"><?php echo esc_html( liftoff_theme_read_time() ); ?></span>
							<a href="<?php the_permalink(); ?>" class="guide-card__link">
								<?php esc_html_e( 'Read', 'liftoff-theme' ); ?> &rarr;
							</a>
						</div>
					</article>
				</div>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination( array(
			'prev_text' => __( '&laquo; Newer', 'liftoff-theme' ),
			'next_text' => __( 'Older &raquo;', 'liftoff-theme' ),
		) ); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Guides are coming soon. Check back shortly.', 'liftoff-theme' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
