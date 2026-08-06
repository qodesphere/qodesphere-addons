<?php
/**
 * Contact Form Block - Frontend Render
 *
 * @package QodeSphere_Addons
 */

$settings = qs_addons_get_turnstile_settings();
$site_key = ! empty( $settings['site_key'] ) ? $settings['site_key'] : '';

$form_title = ! empty( $attributes['formTitle'] ) ? $attributes['formTitle'] : __( 'Send us a message', 'qs-addons' );
$form_description = ! empty( $attributes['formDescription'] ) ? $attributes['formDescription'] : __( 'Tell us what you are building and where you need support.', 'qs-addons' );
$name_label = ! empty( $attributes['nameLabel'] ) ? $attributes['nameLabel'] : __( 'Name', 'qs-addons' );
$name_placeholder = ! empty( $attributes['namePlaceholder'] ) ? $attributes['namePlaceholder'] : __( 'Your full name', 'qs-addons' );
$email_label = ! empty( $attributes['emailLabel'] ) ? $attributes['emailLabel'] : __( 'Email', 'qs-addons' );
$email_placeholder = ! empty( $attributes['emailPlaceholder'] ) ? $attributes['emailPlaceholder'] : __( 'you@company.com', 'qs-addons' );
$company_label = ! empty( $attributes['companyLabel'] ) ? $attributes['companyLabel'] : __( 'Company', 'qs-addons' );
$company_placeholder = ! empty( $attributes['companyPlaceholder'] ) ? $attributes['companyPlaceholder'] : __( 'Company name', 'qs-addons' );
$message_label = ! empty( $attributes['messageLabel'] ) ? $attributes['messageLabel'] : __( 'Project details', 'qs-addons' );
$message_placeholder = ! empty( $attributes['messagePlaceholder'] ) ? $attributes['messagePlaceholder'] : __( 'Goals, timeline, and current challenges', 'qs-addons' );
$submit_button_text = ! empty( $attributes['submitButtonText'] ) ? $attributes['submitButtonText'] : __( 'Send Message', 'qs-addons' );
$book_call_button_text = ! empty( $attributes['bookCallButtonText'] ) ? $attributes['bookCallButtonText'] : __( 'Book Discovery Call', 'qs-addons' );
$book_call_url = ! empty( $attributes['bookCallUrl'] ) ? esc_url_raw( $attributes['bookCallUrl'] ) : '';
$recipient_email = ! empty( $attributes['recipientEmail'] ) ? sanitize_email( $attributes['recipientEmail'] ) : '';
$success_message = ! empty( $attributes['successMessage'] ) ? $attributes['successMessage'] : __( 'Thanks! Your message has been sent.', 'qs-addons' );
$error_message = ! empty( $attributes['errorMessage'] ) ? $attributes['errorMessage'] : __( 'We could not send your message right now.', 'qs-addons' );

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => 'qs-contact-form-block qs-card',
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
	<form class="mt-6 qs-stack" style="--qs-stack-space: 0.875rem;" data-qs-contact-form>
		<div class="grid gap-3 md:grid-cols-2">
			<div>
				<label class="mb-2 block text-sm font-medium text-text-primary">
					<?php echo esc_html( $name_label ); ?>
				</label>
				<input type="text" class="qs-input" placeholder="<?php echo esc_attr( $name_placeholder ); ?>" required
					data-qs-contact-name />
			</div>
			<div>
				<label class="mb-2 block text-sm font-medium text-text-primary">
					<?php echo esc_html( $email_label ); ?>
				</label>
				<input type="email" class="qs-input" placeholder="<?php echo esc_attr( $email_placeholder ); ?>"
					required data-qs-contact-email />
			</div>
		</div>
		<div>
			<label class="mb-2 block text-sm font-medium text-text-primary">
				<?php echo esc_html( $company_label ); ?>
			</label>
			<input type="text" class="qs-input" placeholder="<?php echo esc_attr( $company_placeholder ); ?>"
				data-qs-contact-company />
		</div>
		<div>
			<label class="mb-2 block text-sm font-medium text-text-primary">
				<?php echo esc_html( $message_label ); ?>
			</label>
			<textarea class="qs-input" rows="6" placeholder="<?php echo esc_attr( $message_placeholder ); ?>" required
				data-qs-contact-message></textarea>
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
			data-qs-contact-hp />

		<div class="flex flex-wrap gap-3 pt-2">
			<button type="submit" class="qs-btn qs-btn-primary">
				<?php echo esc_html( $submit_button_text ); ?>
			</button>

			<?php if ( ! empty( $book_call_url ) ) : ?>
				<a href="<?php echo esc_url( $book_call_url ); ?>" target="_blank" rel="noopener noreferrer"
					class="qs-btn qs-btn-outline">
					<?php echo esc_html( $book_call_button_text ); ?>
				</a>
			<?php else : ?>
				<button type="button" class="qs-btn qs-btn-outline" disabled>
					<?php echo esc_html( $book_call_button_text ); ?>
				</button>
			<?php endif; ?>
		</div>
	</form>
	<p class="mt-3 hidden text-sm" data-qs-contact-status aria-live="polite"></p>
</div>