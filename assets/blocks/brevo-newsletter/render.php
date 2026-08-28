<?php
/**
 * Brevo Newsletter Block - Frontend Render
 *
 * @package QodeSphere_Addons
 */

$title = ! empty( $attributes['title'] ) ? $attributes['title'] : __( 'Newsletter', 'qs-addons' );
$description = ! empty( $attributes['description'] ) ? $attributes['description'] : __( 'Practical strategies to monetize your WordPress content, attract more readers, and build recurring revenue—plus product updates and new tutorials, once a month.', 'qs-addons' );
$shortcode = ! empty( $attributes['shortcode'] ) ? trim( $attributes['shortcode'] ) : '[sibwp_form id=2]';

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => 'qs-brevo-newsletter',
	)
);
?>
<div <?php echo $wrapper_attrs; ?>>
	<?php if ( '' !== $title ) : ?>
		<h2 class="qs-brevo-newsletter__title"><?php echo esc_html( $title ); ?></h2>
	<?php endif; ?>

	<?php if ( '' !== $description ) : ?>
		<p class="qs-brevo-newsletter__description"><?php echo esc_html( $description ); ?></p>
	<?php endif; ?>

	<?php if ( '' !== $shortcode ) : ?>
		<div class="qs-brevo-newsletter__form">
			<?php echo do_shortcode( $shortcode ); ?>
		</div>
	<?php endif; ?>
</div>
