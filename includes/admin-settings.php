<?php
/**
 * Settings page for QS Addons integrations.
 *
 * @package QS_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'qs_addons_register_settings_page' );
add_action( 'admin_init', 'qs_addons_register_settings' );

/**
 * Registers the plugin settings page under WordPress Settings.
 */
function qs_addons_register_settings_page() {
	add_options_page(
		__( 'QodeSphere Addons', 'qs-addons' ),
		__( 'QodeSphere Addons', 'qs-addons' ),
		'manage_options',
		'qs-addons-settings',
		'qs_addons_render_settings_page'
	);
}

/**
 * Registers settings and fields.
 */
function qs_addons_register_settings() {
	register_setting(
		'qs_addons_settings_group',
		'qs_addons_settings',
		array(
			'type' => 'array',
			'sanitize_callback' => 'qs_addons_sanitize_settings',
			'default' => array(),
		)
	);

	add_settings_section(
		'qs_addons_mailchimp_section',
		__( 'Mailchimp Integration', 'qs-addons' ),
		'qs_addons_render_mailchimp_section_description',
		'qs-addons-settings'
	);

	add_settings_field(
		'mailchimp_api_key',
		__( 'API Key', 'qs-addons' ),
		'qs_addons_render_mailchimp_api_key_field',
		'qs-addons-settings',
		'qs_addons_mailchimp_section'
	);

	add_settings_field(
		'mailchimp_audience_id',
		__( 'Audience ID (List ID)', 'qs-addons' ),
		'qs_addons_render_mailchimp_audience_id_field',
		'qs-addons-settings',
		'qs_addons_mailchimp_section'
	);

	add_settings_field(
		'mailchimp_default_status',
		__( 'Subscription Status', 'qs-addons' ),
		'qs_addons_render_mailchimp_status_field',
		'qs-addons-settings',
		'qs_addons_mailchimp_section'
	);

	add_settings_section(
		'qs_addons_turnstile_section',
		__( 'Cloudflare Turnstile', 'qs-addons' ),
		'qs_addons_render_turnstile_section_description',
		'qs-addons-settings'
	);

	add_settings_field(
		'turnstile_site_key',
		__( 'Site Key', 'qs-addons' ),
		'qs_addons_render_turnstile_site_key_field',
		'qs-addons-settings',
		'qs_addons_turnstile_section'
	);

	add_settings_field(
		'turnstile_secret_key',
		__( 'Secret Key', 'qs-addons' ),
		'qs_addons_render_turnstile_secret_key_field',
		'qs-addons-settings',
		'qs_addons_turnstile_section'
	);
}

/**
 * Renders the settings page.
 */
function qs_addons_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'QodeSphere Addons Settings', 'qs-addons' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'qs_addons_settings_group' );
			do_settings_sections( 'qs-addons-settings' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Sanitizes plugin settings input.
 *
 * @param array $input Raw settings.
 * @return array
 */
function qs_addons_sanitize_settings( $input ) {
	$sanitized = array();

	$sanitized['mailchimp_api_key'] = isset( $input['mailchimp_api_key'] ) ? sanitize_text_field( wp_unslash( $input['mailchimp_api_key'] ) ) : '';
	$sanitized['mailchimp_audience_id'] = isset( $input['mailchimp_audience_id'] ) ? sanitize_text_field( wp_unslash( $input['mailchimp_audience_id'] ) ) : '';

	$status = isset( $input['mailchimp_default_status'] ) ? sanitize_key( $input['mailchimp_default_status'] ) : 'subscribed';
	$sanitized['mailchimp_default_status'] = in_array( $status, array( 'subscribed', 'pending' ), true ) ? $status : 'subscribed';
	$sanitized['turnstile_site_key'] = isset( $input['turnstile_site_key'] ) ? sanitize_text_field( wp_unslash( $input['turnstile_site_key'] ) ) : '';
	$sanitized['turnstile_secret_key'] = isset( $input['turnstile_secret_key'] ) ? sanitize_text_field( wp_unslash( $input['turnstile_secret_key'] ) ) : '';

	return $sanitized;
}

/**
 * Returns plugin settings with defaults.
 *
 * @return array
 */
function qs_addons_get_settings() {
	$settings = get_option( 'qs_addons_settings', array() );

	if ( ! is_array( $settings ) ) {
		$settings = array();
	}

	$defaults = array(
		'mailchimp_api_key' => '',
		'mailchimp_audience_id' => '',
		'mailchimp_default_status' => 'subscribed',
		'turnstile_site_key' => '',
		'turnstile_secret_key' => '',
	);

	return wp_parse_args( $settings, $defaults );
}

/**
 * Returns normalized Mailchimp settings.
 *
 * @return array
 */
function qs_addons_get_mailchimp_settings() {
	$settings = qs_addons_get_settings();
	$api_key = trim( (string) $settings['mailchimp_api_key'] );
	$data_center = '';

	if ( false !== strpos( $api_key, '-' ) ) {
		$parts = explode( '-', $api_key );
		$data_center = strtolower( trim( (string) end( $parts ) ) );
	}

	return array(
		'api_key' => $api_key,
		'audience_id' => trim( (string) $settings['mailchimp_audience_id'] ),
		'default_status' => in_array( $settings['mailchimp_default_status'], array( 'subscribed', 'pending' ), true ) ? $settings['mailchimp_default_status'] : 'subscribed',
		'data_center' => $data_center,
	);
}

/**
 * Returns normalized Turnstile settings.
 *
 * @return array
 */
function qs_addons_get_turnstile_settings() {
	$settings = qs_addons_get_settings();

	return array(
		'site_key' => trim( (string) $settings['turnstile_site_key'] ),
		'secret_key' => trim( (string) $settings['turnstile_secret_key'] ),
	);
}

/**
 * Section description callback.
 */
function qs_addons_render_mailchimp_section_description() {
	echo '<p>' . esc_html__( 'Configure API access for newsletter subscription blocks.', 'qs-addons' ) . '</p>';
}

/**
 * Turnstile section description callback.
 */
function qs_addons_render_turnstile_section_description() {
	echo '<p>' . esc_html__( 'Configure Cloudflare Turnstile keys used by contact forms.', 'qs-addons' ) . '</p>';
}

/**
 * Renders API key input.
 */
function qs_addons_render_mailchimp_api_key_field() {
	$settings = qs_addons_get_settings();
	?>
	<input type="password" class="regular-text" name="qs_addons_settings[mailchimp_api_key]"
		value="<?php echo esc_attr( $settings['mailchimp_api_key'] ); ?>" autocomplete="off" />
	<p class="description"><?php esc_html_e( 'Example: xxxxxxxxxxxxxxxxxxxxx-us1', 'qs-addons' ); ?></p>
	<?php
}

/**
 * Renders audience/list input.
 */
function qs_addons_render_mailchimp_audience_id_field() {
	$settings = qs_addons_get_settings();
	?>
	<input type="text" class="regular-text" name="qs_addons_settings[mailchimp_audience_id]"
		value="<?php echo esc_attr( $settings['mailchimp_audience_id'] ); ?>" />
	<p class="description"><?php esc_html_e( 'Your Mailchimp Audience ID (List ID).', 'qs-addons' ); ?></p>
	<?php
}

/**
 * Renders subscription status select.
 */
function qs_addons_render_mailchimp_status_field() {
	$settings = qs_addons_get_settings();
	?>
	<select name="qs_addons_settings[mailchimp_default_status]">
		<option value="subscribed" <?php selected( $settings['mailchimp_default_status'], 'subscribed' ); ?>>
			<?php esc_html_e( 'Subscribed (single opt-in)', 'qs-addons' ); ?>
		</option>
		<option value="pending" <?php selected( $settings['mailchimp_default_status'], 'pending' ); ?>>
			<?php esc_html_e( 'Pending (double opt-in)', 'qs-addons' ); ?>
		</option>
	</select>
	<?php
}

/**
 * Renders Turnstile site key input.
 */
function qs_addons_render_turnstile_site_key_field() {
	$settings = qs_addons_get_settings();
	?>
	<input type="text" class="regular-text" name="qs_addons_settings[turnstile_site_key]"
		value="<?php echo esc_attr( $settings['turnstile_site_key'] ); ?>" autocomplete="off" />
	<p class="description"><?php esc_html_e( 'Public site key used to render the Turnstile widget.', 'qs-addons' ); ?></p>
	<?php
}

/**
 * Renders Turnstile secret key input.
 */
function qs_addons_render_turnstile_secret_key_field() {
	$settings = qs_addons_get_settings();
	?>
	<input type="password" class="regular-text" name="qs_addons_settings[turnstile_secret_key]"
		value="<?php echo esc_attr( $settings['turnstile_secret_key'] ); ?>" autocomplete="off" />
	<p class="description"><?php esc_html_e( 'Secret key used to verify Turnstile tokens server-side.', 'qs-addons' ); ?>
	</p>
	<?php
}
