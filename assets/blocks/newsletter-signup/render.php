<?php
/**
 * Newsletter Signup Block - Frontend Render
 *
 * @package QodeSphere_Addons
 */

$placeholder = ! empty( $attributes['placeholder'] ) ? $attributes['placeholder'] : __( 'you@company.com', 'qs-addons' );
$button_label = ! empty( $attributes['buttonLabel'] ) ? $attributes['buttonLabel'] : __( 'Join', 'qs-addons' );
$success_message = ! empty( $attributes['successMessage'] ) ? $attributes['successMessage'] : __( 'Thanks for subscribing. Please check your inbox.', 'qs-addons' );
$error_message = ! empty( $attributes['errorMessage'] ) ? $attributes['errorMessage'] : __( 'We could not complete your subscription right now.', 'qs-addons' );

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => 'qs-newsletter-signup w-full',
		'data-endpoint' => esc_url_raw( rest_url( 'qs-addons/v1/newsletter/subscribe' ) ),
		'data-wp-nonce' => wp_create_nonce( 'wp_rest' ),
		'data-success-copy' => $success_message,
		'data-error-copy' => $error_message,
	)
);
?>
<div <?php echo $wrapper_attrs; ?>>
	<form class="flex gap-2" data-qs-newsletter-form>
		<input
			type="email"
			class="qs-input border-border-strong bg-background text-text-primary placeholder:text-text-muted focus:border-primary"
			required
			data-qs-newsletter-email
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
		/>
		<button type="submit" class="qs-btn qs-btn-primary px-4" data-qs-newsletter-submit>
			<?php echo esc_html( $button_label ); ?>
		</button>
	</form>
	<p class="mt-3 hidden text-sm" data-qs-newsletter-status aria-live="polite"></p>
</div>