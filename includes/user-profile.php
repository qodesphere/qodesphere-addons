<?php
/**
 * User profile extensions for QodeSphere blocks.
 *
 * @package QodeSphere_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'qs_addons_register_author_user_meta' );
/**
 * Registers author-related user meta.
 */
function qs_addons_register_author_user_meta() {
	$meta_fields = array(
		'qs_author_role'  => 'sanitize_text_field',
		'qs_linkedin_url' => 'esc_url_raw',
		'qs_x_url'        => 'esc_url_raw',
		'qs_facebook_url' => 'esc_url_raw',
	);

	foreach ( $meta_fields as $meta_key => $sanitize_callback ) {
		register_meta(
			'user',
			$meta_key,
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => $sanitize_callback,
				'show_in_rest'      => true,
				'auth_callback'     => function ( $allowed, $meta_key, $object_id ) {
					return current_user_can( 'edit_user', $object_id );
				},
			)
		);
	}
}

add_filter( 'user_contactmethods', 'qs_addons_author_social_contact_methods' );
/**
 * Adds social profile URL fields to user profiles.
 *
 * @param array $methods Existing contact methods.
 * @return array
 */
function qs_addons_author_social_contact_methods( $methods ) {
	$methods['qs_linkedin_url'] = __( 'LinkedIn URL', 'qs-addons' );
	$methods['qs_x_url'] = __( 'X URL', 'qs-addons' );
	$methods['qs_facebook_url'] = __( 'Facebook URL', 'qs-addons' );

	return $methods;
}

add_action( 'show_user_profile', 'qs_addons_render_author_profile_fields' );
add_action( 'edit_user_profile', 'qs_addons_render_author_profile_fields' );
/**
 * Renders extra author profile fields.
 *
 * @param WP_User $user User object.
 */
function qs_addons_render_author_profile_fields( $user ) {
	$role = get_user_meta( $user->ID, 'qs_author_role', true );
	?>
	<h2><?php esc_html_e( 'QodeSphere Author Box', 'qs-addons' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="qs_author_role"><?php esc_html_e( 'Author role', 'qs-addons' ); ?></label></th>
			<td>
				<input
					type="text"
					name="qs_author_role"
					id="qs_author_role"
					value="<?php echo esc_attr( $role ); ?>"
					class="regular-text"
					placeholder="<?php esc_attr_e( 'Founder · WordPress Specialist', 'qs-addons' ); ?>"
				/>
				<p class="description"><?php esc_html_e( 'Shown below the author name in the author box.', 'qs-addons' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

add_action( 'personal_options_update', 'qs_addons_save_author_profile_fields' );
add_action( 'edit_user_profile_update', 'qs_addons_save_author_profile_fields' );
/**
 * Saves extra author profile fields.
 *
 * @param int $user_id User ID.
 */
function qs_addons_save_author_profile_fields( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	if ( isset( $_POST['qs_author_role'] ) ) {
		update_user_meta( $user_id, 'qs_author_role', sanitize_text_field( wp_unslash( $_POST['qs_author_role'] ) ) );
	}
}
