<?php
/**
 * Field Guide single post template.
 *
 * Two-column layout: sticky sidebar (reader mode + TOC) + content column.
 *
 * @package LiftoffTheme
 */

get_header();

$categories = get_the_terms( get_the_ID(), 'guide_category' );
$category   = ( $categories && ! is_wp_error( $categories ) ) ? $categories[0]->name : '';
?>

<article id="guide-<?php the_ID(); ?>" <?php post_class( 'guide-single' ); ?>>
	<div class="container">
		<div class="guide-single__layout">

			<?php // Sidebar ?>
			<aside class="guide-sidebar" aria-label="<?php esc_attr_e( 'Guide navigation', 'liftoff-theme' ); ?>">
				<div class="guide-sidebar__sticky">

					<?php // Reader Mode Selector ?>
					<div class="reader-mode" role="radiogroup" aria-label="<?php esc_attr_e( 'Read as', 'liftoff-theme' ); ?>">
						<span class="reader-mode__label"><?php esc_html_e( 'Read as:', 'liftoff-theme' ); ?></span>
						<button type="button" class="reader-mode__option reader-mode__option--active"
								role="radio" aria-checked="true" data-mode="details">
							<?php esc_html_e( 'Details', 'liftoff-theme' ); ?>
						</button>
						<button type="button" class="reader-mode__option"
								role="radio" aria-checked="false" data-mode="actions">
							<?php esc_html_e( 'Actions to fix', 'liftoff-theme' ); ?>
						</button>
						<button type="button" class="reader-mode__option"
								role="radio" aria-checked="false" data-mode="troubleshooting">
							<?php esc_html_e( 'Troubleshooting', 'liftoff-theme' ); ?>
						</button>
						<button type="button" class="reader-mode__option"
								role="radio" aria-checked="false" data-mode="bigpicture">
							<?php esc_html_e( 'Big picture', 'liftoff-theme' ); ?>
						</button>
					</div>

					<hr class="guide-sidebar__divider" />

					<?php // Table of Contents — populated by JS from H2s ?>
					<nav class="guide-toc" aria-label="<?php esc_attr_e( 'Table of contents', 'liftoff-theme' ); ?>">
						<span class="guide-toc__label"><?php esc_html_e( 'In this guide', 'liftoff-theme' ); ?></span>
						<ul class="guide-toc__list" id="guide-toc-list">
							<?php // Populated via JS ?>
						</ul>
					</nav>

					<hr class="guide-sidebar__divider" />

					<button type="button" class="guide-sidebar__prefs-link" id="sidebar-prefs-toggle">
						&#9881; <?php esc_html_e( 'Reading preferences', 'liftoff-theme' ); ?>
					</button>
				</div>
			</aside>

			<?php // Content Column ?>
			<div class="guide-content">
				<header class="guide-content__header">
					<?php if ( $category ) : ?>
						<span class="guide-content__category"><?php echo esc_html( $category ); ?></span>
					<?php endif; ?>
					<span class="guide-content__time"><?php echo esc_html( liftoff_theme_read_time() ); ?></span>

					<h1 class="guide-content__title off-register"><?php the_title(); ?></h1>
				</header>

				<div class="guide-content__body entry-content">
					<?php the_content(); ?>
				</div>

				<?php // CTA Block ?>
				<footer class="guide-content__footer">
					<?php liftoff_theme_guide_cta(); ?>

					<?php // Related Guides ?>
					<?php
					$related = new WP_Query( array(
						'post_type'      => 'liftoff_guide',
						'posts_per_page' => 2,
						'post__not_in'   => array( get_the_ID() ),
						'orderby'        => 'rand',
					) );

					if ( $related->have_posts() ) :
					?>
						<div class="guide-related">
							<h3><?php esc_html_e( 'Keep reading', 'liftoff-theme' ); ?></h3>
							<div class="row">
								<?php while ( $related->have_posts() ) : $related->the_post(); ?>
									<div class="col-md-6">
										<article class="guide-card">
											<h4 class="guide-card__title">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h4>
											<p class="guide-card__deck"><?php echo esc_html( liftoff_theme_guide_intro() ); ?></p>
											<span class="guide-card__time"><?php echo esc_html( liftoff_theme_read_time() ); ?></span>
										</article>
									</div>
								<?php endwhile; ?>
							</div>
						</div>
					<?php
						wp_reset_postdata();
					endif;
					?>
				</footer>
			</div>

		</div>
	</div>
</article>

<?php // Mobile: sticky mode selector pill ?>
<div class="reader-mode-mobile" id="reader-mode-mobile" aria-hidden="true">
	<button type="button" data-mode="details" class="active"><?php esc_html_e( 'Details', 'liftoff-theme' ); ?></button>
	<button type="button" data-mode="actions"><?php esc_html_e( 'Actions', 'liftoff-theme' ); ?></button>
	<button type="button" data-mode="troubleshooting"><?php esc_html_e( 'Troubleshoot', 'liftoff-theme' ); ?></button>
	<button type="button" data-mode="bigpicture"><?php esc_html_e( 'Big Picture', 'liftoff-theme' ); ?></button>
</div>

<?php
get_footer();
