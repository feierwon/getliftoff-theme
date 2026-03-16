<?php
/**
 * Template Name: Documentation
 *
 * Sidebar layout for docs section.
 *
 * @package LiftoffTheme
 */

get_header();
?>

<div class="docs-layout container py-5">
	<div class="docs-layout__sidebar">
		<nav class="docs-nav" aria-label="<?php esc_attr_e( 'Documentation navigation', 'liftoff-theme' ); ?>">
			<ul class="docs-nav__list">
				<li class="docs-nav__section">
					<a href="<?php echo esc_url( home_url( '/docs/' ) ); ?>"><?php esc_html_e( 'Getting Started', 'liftoff-theme' ); ?></a>
				</li>
				<li class="docs-nav__section">
					<span class="docs-nav__heading"><?php esc_html_e( 'Community Kit Core', 'liftoff-theme' ); ?></span>
				</li>
				<li class="docs-nav__section">
					<span class="docs-nav__heading"><?php esc_html_e( 'CK Newsletter', 'liftoff-theme' ); ?></span>
					<ul class="docs-nav__sub">
						<li><a href="#"><?php esc_html_e( 'Connecting Mailchimp', 'liftoff-theme' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Connecting Brevo', 'liftoff-theme' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Troubleshooting', 'liftoff-theme' ); ?></a></li>
					</ul>
				</li>
				<li class="docs-nav__section">
					<a href="#"><?php esc_html_e( 'Liftoff Advisor', 'liftoff-theme' ); ?></a>
				</li>
				<li class="docs-nav__section">
					<a href="#"><?php esc_html_e( 'Reference', 'liftoff-theme' ); ?></a>
				</li>
			</ul>
		</nav>
	</div>
	<div class="docs-layout__content">
		<?php while ( have_posts() ) : the_post(); ?>
			<nav class="docs-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'liftoff-theme' ); ?>">
				<a href="<?php echo esc_url( home_url( '/docs/' ) ); ?>"><?php esc_html_e( 'Docs', 'liftoff-theme' ); ?></a>
				<span class="docs-breadcrumb__sep">/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<article <?php post_class( 'docs-article' ); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</div>

<?php
get_footer();
