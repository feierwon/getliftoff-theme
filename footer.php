</main>

<footer class="site-footer" role="contentinfo">
	<div class="container">
		<div class="row">
			<div class="col-lg-4 site-footer__brand">
				<span class="site-footer__wordmark"><?php bloginfo( 'name' ); ?></span>
				<p class="site-footer__desc"><?php esc_html_e( 'Ground Control for community organizations.', 'liftoff-theme' ); ?></p>
				<p class="site-footer__copy">&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php esc_html_e( 'Feierwon Media LLC', 'liftoff-theme' ); ?></p>
			</div>
			<div class="col-lg-4 site-footer__nav">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				) );
				?>
			</div>
			<div class="col-lg-4 site-footer__links">
				<ul class="footer-external">
					<li><a href="https://wordpress.org/plugins/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WordPress.org', 'liftoff-theme' ); ?></a></li>
					<li><a href="https://github.com/feierwon" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'GitHub', 'liftoff-theme' ); ?></a></li>
				</ul>
			</div>
		</div>
		<div class="site-footer__bottom">
			<span><?php esc_html_e( 'Built by Feierwon Media', 'liftoff-theme' ); ?></span>
			<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy Policy', 'liftoff-theme' ); ?></a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
