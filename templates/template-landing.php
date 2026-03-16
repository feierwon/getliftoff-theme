<?php
/**
 * Template Name: Landing Page
 *
 * Minimal chrome — logo only, no footer nav. Used for Get Started.
 *
 * @package LiftoffTheme
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'landing-page' ); ?>>
<?php wp_body_open(); ?>

<header class="site-header site-header--minimal">
	<div class="container">
		<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="site-title"><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>
	</div>
</header>

<main id="main-content" class="landing-content">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<div class="landing-content__inner">
				<h1 class="off-register"><?php the_title(); ?></h1>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</div>
		<?php endwhile; ?>
	</div>
</main>

<?php wp_footer(); ?>
</body>
</html>
