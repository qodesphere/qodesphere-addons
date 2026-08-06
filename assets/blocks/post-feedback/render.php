<?php
/**
 * Post Feedback Block - Frontend Render
 *
 * @package QodeSphere_Addons
 */

$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();

if ( ! $post_id ) {
	return;
}

$heading = ! empty( $attributes['heading'] ) ? $attributes['heading'] : __( 'Was this useful?', 'qs-addons' );
$details_label = ! empty( $attributes['detailsLabel'] ) ? $attributes['detailsLabel'] : __( 'What could be improved?', 'qs-addons' );
$min_comment_length = (int) apply_filters( 'qs_addons_feedback_min_comment_length', 10 );

if ( $min_comment_length < 1 ) {
	$min_comment_length = 1;
}

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => 'qs-post-feedback mt-10 border-t border-border-light pt-8',
		'data-post-id' => $post_id,
		'data-endpoint' => esc_url_raw( rest_url( 'qs-addons/v1/feedback' ) ),
		'data-wp-nonce' => wp_create_nonce( 'wp_rest' ),
		'data-success-copy' => __( 'Thanks for the feedback.', 'qs-addons' ),
		'data-error-copy' => __( 'We could not save your feedback right now.', 'qs-addons' ),
		'data-empty-copy' => __( 'Please add your feedback before sending.', 'qs-addons' ),
		'data-min-comment-length' => $min_comment_length,
		'data-too-short-copy' => sprintf( __( 'Please enter at least %d characters.', 'qs-addons' ), $min_comment_length ),
	)
);
?>
<div <?php echo $wrapper_attrs; ?>>
	<p class="text-sm text-text-muted"><?php echo esc_html( $heading ); ?></p>
	<div class="mt-3 flex flex-wrap gap-2" data-qs-feedback-actions>
		<button type="button" class="qs-btn qs-btn-outline" data-qs-feedback-rating="yes">
			<?php esc_html_e( 'Yes', 'qs-addons' ); ?>
		</button>
		<button type="button" class="qs-btn qs-btn-outline" data-qs-feedback-rating="needs_detail">
			<?php esc_html_e( 'Needs More Detail', 'qs-addons' ); ?>
		</button>
	</div>
	<form class="mt-4 hidden" data-qs-feedback-form>
		<label class="block text-sm font-medium text-text-primary" for="qs-feedback-comment-<?php echo esc_attr( $post_id ); ?>">
			<?php echo esc_html( $details_label ); ?>
		</label>
		<textarea
			id="qs-feedback-comment-<?php echo esc_attr( $post_id ); ?>"
			class="qs-input mt-2 min-h-32 resize-y"
			maxlength="1000"
			minlength="<?php echo esc_attr( $min_comment_length ); ?>"
			required
			data-qs-feedback-comment
		></textarea>
		<div class="mt-3 flex flex-wrap gap-2">
			<button type="submit" class="qs-btn qs-btn-primary"><?php esc_html_e( 'Send Feedback', 'qs-addons' ); ?></button>
			<button type="button" class="qs-btn qs-btn-outline" data-qs-feedback-cancel><?php esc_html_e( 'Cancel', 'qs-addons' ); ?></button>
		</div>
	</form>
	<p class="mt-3 hidden text-sm text-text-muted" data-qs-feedback-status aria-live="polite"></p>
</div>