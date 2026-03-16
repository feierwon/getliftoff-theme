<?php
/**
 * Search form.
 *
 * @package LiftoffTheme
 */

?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="search-field" class="visually-hidden"><?php esc_html_e( 'Search', 'liftoff-theme' ); ?></label>
	<input type="search"
		   id="search-field"
		   class="search-form__input"
		   placeholder="<?php esc_attr_e( 'Search...', 'liftoff-theme' ); ?>"
		   value="<?php echo get_search_query(); ?>"
		   name="s" />
	<button type="submit" class="search-form__submit btn btn-cta">
		<?php esc_html_e( 'Search', 'liftoff-theme' ); ?>
	</button>
</form>
