<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
		// Apply saved reading preferences before render to prevent flash.
		(function() {
			var PREFS_KEY = 'liftoff_reading_prefs';
			var saved = null;
			try { saved = JSON.parse(localStorage.getItem(PREFS_KEY)); } catch(e) {}
			if (saved) {
				var html = document.documentElement;
				if (saved.textSize) html.classList.add(saved.textSize);
				if (saved.spacing) html.classList.add(saved.spacing);
				if (saved.font) html.classList.add(saved.font);
				if (saved.highContrast) html.classList.add('high-contrast');
			}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link visually-hidden-focusable" href="#main-content">
	<?php esc_html_e( 'Skip to content', 'liftoff-theme' ); ?>
</a>

<header class="site-header" role="banner">
	<nav class="navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Primary navigation', 'liftoff-theme' ); ?>">
		<div class="container">
			<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="site-title"><?php bloginfo( 'name' ); ?></span>
				<?php endif; ?>
			</a>

			<button class="navbar-toggler" type="button"
					data-bs-toggle="collapse" data-bs-target="#primary-nav"
					aria-controls="primary-nav" aria-expanded="false"
					aria-label="<?php esc_attr_e( 'Toggle navigation', 'liftoff-theme' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="primary-nav">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'navbar-nav ms-auto align-items-center',
					'fallback_cb'    => false,
					'depth'          => 2,
				) );
				?>
				<div class="nav-actions">
					<button type="button" class="btn-prefs" id="prefs-toggle"
							aria-label="<?php esc_attr_e( 'Reading preferences', 'liftoff-theme' ); ?>"
							aria-expanded="false" aria-controls="prefs-panel">
						Aa
					</button>
					<a href="<?php echo esc_url( home_url( '/get-started/' ) ); ?>" class="btn btn-cta">
						<?php esc_html_e( 'Get Started', 'liftoff-theme' ); ?>
					</a>
				</div>
			</div>
		</div>
	</nav>

	<?php // Reading Preferences Panel ?>
	<div id="prefs-panel" class="prefs-panel" role="dialog"
		 aria-labelledby="prefs-heading" aria-hidden="true">
		<div class="prefs-panel__inner">
			<div class="prefs-panel__header">
				<h2 id="prefs-heading" class="prefs-panel__title">
					<?php esc_html_e( 'Reading Preferences', 'liftoff-theme' ); ?>
				</h2>
				<button type="button" class="prefs-panel__close" aria-label="<?php esc_attr_e( 'Close', 'liftoff-theme' ); ?>">&times;</button>
			</div>

			<div class="prefs-panel__group">
				<label class="prefs-panel__label"><?php esc_html_e( 'Text size', 'liftoff-theme' ); ?></label>
				<div class="prefs-panel__options" role="radiogroup" aria-label="<?php esc_attr_e( 'Text size', 'liftoff-theme' ); ?>">
					<button type="button" data-pref="textSize" data-value="text-sm" role="radio" aria-checked="false">A-</button>
					<button type="button" data-pref="textSize" data-value="" role="radio" aria-checked="true">A</button>
					<button type="button" data-pref="textSize" data-value="text-lg" role="radio" aria-checked="false">A+</button>
					<button type="button" data-pref="textSize" data-value="text-xl" role="radio" aria-checked="false">A++</button>
				</div>
			</div>

			<div class="prefs-panel__group">
				<label class="prefs-panel__label"><?php esc_html_e( 'Line spacing', 'liftoff-theme' ); ?></label>
				<div class="prefs-panel__options" role="radiogroup" aria-label="<?php esc_attr_e( 'Line spacing', 'liftoff-theme' ); ?>">
					<button type="button" data-pref="spacing" data-value="" role="radio" aria-checked="true"><?php esc_html_e( 'Default', 'liftoff-theme' ); ?></button>
					<button type="button" data-pref="spacing" data-value="spacing-relaxed" role="radio" aria-checked="false"><?php esc_html_e( 'Relaxed', 'liftoff-theme' ); ?></button>
				</div>
			</div>

			<div class="prefs-panel__group">
				<label class="prefs-panel__label"><?php esc_html_e( 'Font', 'liftoff-theme' ); ?></label>
				<div class="prefs-panel__options" role="radiogroup" aria-label="<?php esc_attr_e( 'Font', 'liftoff-theme' ); ?>">
					<button type="button" data-pref="font" data-value="" role="radio" aria-checked="true"><?php esc_html_e( 'Default', 'liftoff-theme' ); ?></button>
					<button type="button" data-pref="font" data-value="font-readable" role="radio" aria-checked="false"><?php esc_html_e( 'Readable', 'liftoff-theme' ); ?></button>
					<button type="button" data-pref="font" data-value="font-dyslexic" role="radio" aria-checked="false">OpenDyslexic</button>
				</div>
			</div>

			<div class="prefs-panel__group">
				<label class="prefs-panel__label"><?php esc_html_e( 'High contrast', 'liftoff-theme' ); ?></label>
				<div class="prefs-panel__options" role="radiogroup" aria-label="<?php esc_attr_e( 'High contrast', 'liftoff-theme' ); ?>">
					<button type="button" data-pref="highContrast" data-value="" role="radio" aria-checked="true"><?php esc_html_e( 'Off', 'liftoff-theme' ); ?></button>
					<button type="button" data-pref="highContrast" data-value="true" role="radio" aria-checked="false"><?php esc_html_e( 'On', 'liftoff-theme' ); ?></button>
				</div>
			</div>

			<button type="button" class="prefs-panel__reset">
				<?php esc_html_e( 'Reset to defaults', 'liftoff-theme' ); ?>
			</button>
		</div>
	</div>
</header>

<main id="main-content" role="main">
