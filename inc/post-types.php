<?php
/**
 * Custom post types: Field Guide and Go Redirect.
 *
 * @package LiftoffTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom post types.
 *
 * @return void
 */
function liftoff_theme_register_post_types(): void {
	// Field Guide.
	register_post_type( 'liftoff_guide', array(
		'labels'       => array(
			'name'               => __( 'Field Guides', 'liftoff-theme' ),
			'singular_name'      => __( 'Field Guide', 'liftoff-theme' ),
			'add_new_item'       => __( 'Add New Guide', 'liftoff-theme' ),
			'edit_item'          => __( 'Edit Guide', 'liftoff-theme' ),
			'new_item'           => __( 'New Guide', 'liftoff-theme' ),
			'view_item'          => __( 'View Guide', 'liftoff-theme' ),
			'search_items'       => __( 'Search Guides', 'liftoff-theme' ),
			'not_found'          => __( 'No guides found.', 'liftoff-theme' ),
			'not_found_in_trash' => __( 'No guides found in Trash.', 'liftoff-theme' ),
			'all_items'          => __( 'All Guides', 'liftoff-theme' ),
			'menu_name'          => __( 'Field Guide', 'liftoff-theme' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'field-guide', 'with_front' => false ),
		'menu_icon'    => 'dashicons-book',
		'menu_position' => 5,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ),
		'show_in_rest' => true,
	) );

	// Go Redirect.
	register_post_type( 'liftoff_redirect', array(
		'labels'       => array(
			'name'               => __( 'Redirects', 'liftoff-theme' ),
			'singular_name'      => __( 'Redirect', 'liftoff-theme' ),
			'add_new_item'       => __( 'Add New Redirect', 'liftoff-theme' ),
			'edit_item'          => __( 'Edit Redirect', 'liftoff-theme' ),
			'all_items'          => __( 'All Redirects', 'liftoff-theme' ),
			'menu_name'          => __( 'Redirects', 'liftoff-theme' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-randomize',
		'menu_position' => 80,
		'supports'     => array( 'title' ),
		'show_in_rest' => false,
	) );

	// Register custom meta fields for Go Redirect.
	register_post_meta( 'liftoff_redirect', 'redirect_slug', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => false,
		'sanitize_callback' => 'sanitize_key',
	) );

	register_post_meta( 'liftoff_redirect', 'redirect_destination', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => false,
		'sanitize_callback' => 'esc_url_raw',
	) );

	register_post_meta( 'liftoff_redirect', 'redirect_type', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => false,
		'sanitize_callback' => 'sanitize_text_field',
	) );

	register_post_meta( 'liftoff_redirect', 'redirect_notes', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => false,
		'sanitize_callback' => 'sanitize_textarea_field',
	) );

	// Register custom meta fields for Field Guide.
	register_post_meta( 'liftoff_guide', 'guide_read_time', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_text_field',
	) );

	register_post_meta( 'liftoff_guide', 'guide_intro', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_text_field',
	) );

	register_post_meta( 'liftoff_guide', 'guide_seo_title', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_text_field',
	) );

	register_post_meta( 'liftoff_guide', 'guide_cta_override', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'wp_kses_post',
	) );
}
add_action( 'init', 'liftoff_theme_register_post_types' );

/**
 * Add custom columns to the Redirect admin list.
 *
 * @param array $columns Existing columns.
 * @return array Modified columns.
 */
function liftoff_theme_redirect_columns( array $columns ): array {
	$new = array();
	$new['cb']          = $columns['cb'];
	$new['title']       = __( 'Name', 'liftoff-theme' );
	$new['slug']        = __( 'Slug', 'liftoff-theme' );
	$new['destination'] = __( 'Destination', 'liftoff-theme' );
	$new['type']        = __( 'Type', 'liftoff-theme' );
	$new['date']        = $columns['date'];
	return $new;
}
add_filter( 'manage_liftoff_redirect_posts_columns', 'liftoff_theme_redirect_columns' );

/**
 * Render custom column data for Redirects.
 *
 * @param string $column  Column name.
 * @param int    $post_id Post ID.
 * @return void
 */
function liftoff_theme_redirect_column_data( string $column, int $post_id ): void {
	switch ( $column ) {
		case 'slug':
			$slug = get_post_meta( $post_id, 'redirect_slug', true );
			echo $slug ? '<code>/go/' . esc_html( $slug ) . '</code>' : '—';
			break;
		case 'destination':
			$dest = get_post_meta( $post_id, 'redirect_destination', true );
			echo $dest ? '<a href="' . esc_url( $dest ) . '" target="_blank">' . esc_html( $dest ) . '</a>' : '—';
			break;
		case 'type':
			echo esc_html( get_post_meta( $post_id, 'redirect_type', true ) ?: 'external' );
			break;
	}
}
add_action( 'manage_liftoff_redirect_posts_custom_column', 'liftoff_theme_redirect_column_data', 10, 2 );

/**
 * Add meta box for Redirect fields.
 *
 * @return void
 */
function liftoff_theme_redirect_meta_box(): void {
	add_meta_box(
		'liftoff_redirect_fields',
		__( 'Redirect Settings', 'liftoff-theme' ),
		'liftoff_theme_redirect_meta_box_render',
		'liftoff_redirect',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'liftoff_theme_redirect_meta_box' );

/**
 * Render the Redirect meta box.
 *
 * @param WP_Post $post The post object.
 * @return void
 */
function liftoff_theme_redirect_meta_box_render( WP_Post $post ): void {
	wp_nonce_field( 'liftoff_redirect_save', 'liftoff_redirect_nonce' );

	$slug        = get_post_meta( $post->ID, 'redirect_slug', true );
	$destination = get_post_meta( $post->ID, 'redirect_destination', true );
	$type        = get_post_meta( $post->ID, 'redirect_type', true ) ?: 'external';
	$notes       = get_post_meta( $post->ID, 'redirect_notes', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="redirect_slug"><?php esc_html_e( 'Slug', 'liftoff-theme' ); ?></label></th>
			<td>
				<code>/go/</code>
				<input type="text" id="redirect_slug" name="redirect_slug"
					   value="<?php echo esc_attr( $slug ); ?>" class="regular-text" />
			</td>
		</tr>
		<tr>
			<th><label for="redirect_destination"><?php esc_html_e( 'Destination URL', 'liftoff-theme' ); ?></label></th>
			<td>
				<input type="url" id="redirect_destination" name="redirect_destination"
					   value="<?php echo esc_attr( $destination ); ?>" class="large-text" />
			</td>
		</tr>
		<tr>
			<th><label for="redirect_type"><?php esc_html_e( 'Type', 'liftoff-theme' ); ?></label></th>
			<td>
				<select id="redirect_type" name="redirect_type">
					<option value="external" <?php selected( $type, 'external' ); ?>><?php esc_html_e( 'External', 'liftoff-theme' ); ?></option>
					<option value="internal" <?php selected( $type, 'internal' ); ?>><?php esc_html_e( 'Internal', 'liftoff-theme' ); ?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="redirect_notes"><?php esc_html_e( 'Notes', 'liftoff-theme' ); ?></label></th>
			<td>
				<textarea id="redirect_notes" name="redirect_notes" class="large-text" rows="3"><?php echo esc_textarea( $notes ); ?></textarea>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save Redirect meta box data.
 *
 * @param int $post_id The post ID.
 * @return void
 */
function liftoff_theme_redirect_meta_box_save( int $post_id ): void {
	if ( ! isset( $_POST['liftoff_redirect_nonce'] ) ||
		 ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['liftoff_redirect_nonce'] ) ), 'liftoff_redirect_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array( 'redirect_slug', 'redirect_destination', 'redirect_type', 'redirect_notes' );

	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
}
add_action( 'save_post_liftoff_redirect', 'liftoff_theme_redirect_meta_box_save' );
