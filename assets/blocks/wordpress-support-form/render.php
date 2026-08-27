<?php
/**
 * WordPress Support Form Block - Frontend Render
 *
 * @package QodeSphere_Addons
 */

$settings = qs_addons_get_turnstile_settings();
$site_key = ! empty( $settings['site_key'] ) ? $settings['site_key'] : '';

$form_title = ! empty( $attributes['formTitle'] ) ? $attributes['formTitle'] : __( 'Get WordPress Help', 'qs-addons' );
$form_description = ! empty( $attributes['formDescription'] ) ? $attributes['formDescription'] : __( 'Share the issue and current status so I can understand the impact, identify the likely path forward and respond with a practical next step.', 'qs-addons' );
$recipient_email = ! empty( $attributes['recipientEmail'] ) ? sanitize_email( $attributes['recipientEmail'] ) : '';
$success_message = ! empty( $attributes['successMessage'] ) ? $attributes['successMessage'] : __( 'Thanks! Your support request has been sent.', 'qs-addons' );
$error_message = ! empty( $attributes['errorMessage'] ) ? $attributes['errorMessage'] : __( 'We could not send your support request right now.', 'qs-addons' );

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => 'qs-wordpress-support-form-block qs-card',
		'data-endpoint' => esc_url_raw( rest_url( 'qs-addons/v1/contact/submit' ) ),
		'data-wp-nonce' => wp_create_nonce( 'wp_rest' ),
		'data-recipient-email' => $recipient_email,
		'data-success-copy' => $success_message,
		'data-error-copy' => $error_message,
		'data-turnstile-site-key' => $site_key,
	)
);
?>
<div <?php echo $wrapper_attrs; ?>>
	<h2 class="qs-h2 text-3xl"><?php echo esc_html( $form_title ); ?></h2>
	<p class="qs-small mt-3"><?php echo esc_html( $form_description ); ?></p>
	<form class="mt-6 qs-stack" style="--qs-stack-space: 0.875rem;" data-qs-wordpress-support-form>
		<div class="grid gap-3 md:grid-cols-2">
			<div>
				<label class="mb-2 block text-sm font-medium text-text-primary">
					<?php esc_html_e( 'Name', 'qs-addons' ); ?>
				</label>
				<input type="text" class="qs-input" placeholder="<?php esc_attr_e( 'Your full name', 'qs-addons' ); ?>" required
					data-qs-support-name />
			</div>
			<div>
				<label class="mb-2 block text-sm font-medium text-text-primary">
					<?php esc_html_e( 'Email', 'qs-addons' ); ?>
				</label>
				<input type="email" class="qs-input" placeholder="<?php esc_attr_e( 'you@company.com', 'qs-addons' ); ?>"
					required data-qs-support-email />
			</div>
		</div>
		<div>
			<label class="mb-2 block text-sm font-medium text-text-primary">
				<?php esc_html_e( 'Website URL', 'qs-addons' ); ?>
			</label>
			<input type="url" class="qs-input" placeholder="https://example.com" data-qs-support-url />
		</div>
		<div>
			<label class="mb-2 block text-sm font-medium text-text-primary">
				<?php esc_html_e( 'What is happening?', 'qs-addons' ); ?>
			</label>
			<textarea class="qs-input" rows="5" placeholder="<?php esc_attr_e( 'Describe the error, affected pages and impact', 'qs-addons' ); ?>" required
				data-qs-support-issue></textarea>
		</div>
		<div>
			<label class="mb-2 block text-sm font-medium text-text-primary">
				<?php esc_html_e( 'What have you already tried?', 'qs-addons' ); ?>
			</label>
			<textarea class="qs-input" rows="4" placeholder="<?php esc_attr_e( 'Tell me what has been tested so far', 'qs-addons' ); ?>"
				data-qs-support-tried></textarea>
		</div>
		<div>
			<label class="mb-2 block text-sm font-medium text-text-primary">
				<?php esc_html_e( 'Urgency', 'qs-addons' ); ?>
			</label>
			<select class="qs-input" data-qs-support-urgency>
				<option><?php esc_html_e( 'Today', 'qs-addons' ); ?></option>
				<option><?php esc_html_e( 'This week', 'qs-addons' ); ?></option>
				<option><?php esc_html_e( 'No rush', 'qs-addons' ); ?></option>
			</select>
		</div>

		<?php if ( ! empty( $site_key ) ) : ?>
			<div data-qs-turnstile-widget></div>
			<input type="hidden" value="" data-qs-turnstile-token />
			<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
		<?php else : ?>
			<p class="text-sm text-text-muted">
				<?php esc_html_e( 'Turnstile is not configured yet. Add your keys in QodeSphere Addons Settings.', 'qs-addons' ); ?>
			</p>
		<?php endif; ?>

		<input type="text" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true"
			data-qs-support-hp />

		<div class="pt-2">
			<button type="submit" class="qs-btn qs-btn-primary">
				<?php esc_html_e( "Tell Me What's Broken", 'qs-addons' ); ?>
			</button>
		</div>
	</form>
	<p class="mt-3 hidden text-sm" data-qs-support-status aria-live="polite"></p>
</div>
