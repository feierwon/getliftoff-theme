<?php
/**
 * Utility functions.
 *
 * @package LiftoffTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the estimated read time for a Field Guide post.
 *
 * @param int|null $post_id Post ID. Defaults to current post.
 * @return string Read time string (e.g. "8 min read").
 */
function liftoff_theme_read_time( ?int $post_id = null ): string {
	$post_id = $post_id ?: get_the_ID();

	// Check for manually set read time first.
	$manual = get_post_meta( $post_id, 'guide_read_time', true );
	if ( $manual ) {
		return $manual;
	}

	// Calculate from content.
	$content    = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );

	/* translators: %d: number of minutes */
	return sprintf( __( '%d min read', 'liftoff-theme' ), $minutes );
}

/**
 * Get the guide intro/deck text.
 *
 * @param int|null $post_id Post ID. Defaults to current post.
 * @return string Intro text or excerpt fallback.
 */
function liftoff_theme_guide_intro( ?int $post_id = null ): string {
	$post_id = $post_id ?: get_the_ID();

	$intro = get_post_meta( $post_id, 'guide_intro', true );
	if ( $intro ) {
		return $intro;
	}

	return get_the_excerpt( $post_id );
}

/**
 * Render the standard Field Guide CTA block.
 *
 * @param int|null $post_id Post ID for CTA override check.
 * @return void
 */
function liftoff_theme_guide_cta( ?int $post_id = null ): void {
	$post_id  = $post_id ?: get_the_ID();
	$override = get_post_meta( $post_id, 'guide_cta_override', true );

	if ( $override ) {
		echo wp_kses_post( $override );
		return;
	}
	?>
	<div class="guide-cta">
		<p><?php esc_html_e( 'Keeping track of all this is exactly the problem Liftoff was built to solve.', 'liftoff-theme' ); ?></p>
		<p><?php esc_html_e( 'Liftoff is a free WordPress plugin that helps community organizations see their entire digital infrastructure in one place — what you have, who owns it, when it expires, and whether it\'s healthy.', 'liftoff-theme' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/get-started/' ) ); ?>" class="btn btn-cta">
			<?php esc_html_e( 'Get Early Access', 'liftoff-theme' ); ?>
		</a>
	</div>
	<?php
}
