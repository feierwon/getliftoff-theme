<?php
/**
 * Template Name: Glossary
 *
 * Two-column reference layout for glossaries.
 * Distinct from the standard Field Guide long-form template.
 *
 * @package LiftoffTheme
 */

get_header();

$categories = get_the_terms( get_the_ID(), 'guide_category' );
$category   = ( $categories && ! is_wp_error( $categories ) ) ? $categories[0]->name : '';
?>

<article id="glossary-<?php the_ID(); ?>" <?php post_class( 'glossary-single' ); ?>>

	<section class="page-hero page-hero--sm">
		<div class="container">
			<?php if ( $category ) : ?>
				<span class="guide-content__category" style="color: var(--color-gold);"><?php echo esc_html( $category ); ?></span>
			<?php endif; ?>
			<h1 class="off-register"><?php the_title(); ?></h1>
			<p><?php echo esc_html( liftoff_theme_guide_intro() ); ?></p>
		</div>
	</section>

	<div class="container py-5">
		<div class="glossary-layout">

			<?php // A-Z index sidebar ?>
			<aside class="glossary-sidebar" aria-label="<?php esc_attr_e( 'Glossary index', 'liftoff-theme' ); ?>">
				<div class="glossary-sidebar__sticky">
					<nav class="glossary-az" aria-label="<?php esc_attr_e( 'Alphabetical index', 'liftoff-theme' ); ?>">
						<?php
						foreach ( range( 'A', 'Z' ) as $letter ) {
							printf(
								'<a href="#letter-%s" class="glossary-az__letter">%s</a>',
								esc_attr( strtolower( $letter ) ),
								esc_html( $letter )
							);
						}
						?>
					</nav>

					<hr class="guide-sidebar__divider" />

					<span class="guide-card__time"><?php echo esc_html( liftoff_theme_read_time() ); ?></span>
				</div>
			</aside>

			<?php // Glossary content ?>
			<div class="glossary-content entry-content">
				<?php the_content(); ?>
			</div>

		</div>

		<?php // CTA ?>
		<div class="guide-cta mt-5">
			<?php liftoff_theme_guide_cta(); ?>
		</div>
	</div>
</article>

<?php
get_footer();
