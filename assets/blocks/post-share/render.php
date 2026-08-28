<?php
/**
 * Post Share Block - Frontend Render
 *
 * @package QodeSphere_Addons
 */

$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();

if ( ! $post_id ) {
	return;
}

$permalink = get_permalink( $post_id );

if ( ! $permalink ) {
	return;
}

$title = get_the_title( $post_id );
$heading = ! empty( $attributes['heading'] ) ? $attributes['heading'] : __( 'Share this post', 'qs-addons' );
$encoded_url = rawurlencode( $permalink );
$encoded_text = rawurlencode( $title );
$twitter_via = (string) apply_filters( 'qs_addons_share_twitter_via', 'QodeSphere' );
$twitter_via = ltrim( trim( $twitter_via ), '@' );
$twitter_via = preg_replace( '/[^A-Za-z0-9_]/', '', $twitter_via );
$twitter_via = substr( $twitter_via, 0, 15 );
$x_share_url = 'https://x.com/share?url=' . $encoded_url . '&text=' . $encoded_text;

if ( '' !== $twitter_via ) {
	$x_share_url .= '&via=' . rawurlencode( $twitter_via );
}

$share_links = array(
	array(
		'label' => __( 'Facebook', 'qs-addons' ),
		'icon' => 'facebook-f',
		'icon_type' => 'brand',
		'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded_url . '&display=popup&ref=plugin&src=share_button',
		'external' => true,
	),
	array(
		'label' => __( 'X/Twitter', 'qs-addons' ),
		'icon' => 'x-twitter',
		'icon_type' => 'brand',
		'url' => $x_share_url,
		'external' => true,
	),
	array(
		'label' => __( 'LinkedIn', 'qs-addons' ),
		'icon' => 'linkedin-in',
		'icon_type' => 'brand',
		'url' => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $encoded_url . '&text=' . $encoded_text,
		'external' => true,
	),
	array(
		'label' => __( 'Email', 'qs-addons' ),
		'icon' => 'mail',
		'icon_type' => 'lucide',
		'url' => 'mailto:?subject=' . rawurlencode( sprintf( __( 'Interesting read: %s', 'qs-addons' ), $title ) ) . '&body=' . rawurlencode( sprintf( __( "I thought you might enjoy this post:\n\n%s", 'qs-addons' ), $permalink ) ),
		'external' => false,
	),
);

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => 'qs-post-share mt-10 border-t border-border-light pt-8',
	)
);
?>
<div <?php echo $wrapper_attrs; ?>>
	<p class="text-sm text-text-muted"><?php echo esc_html( $heading ); ?></p>
	<div class="mt-3 flex flex-wrap gap-2">
		<?php foreach ( $share_links as $share_link ) : ?>
			<?php $target_rel = $share_link['external'] ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>
			<?php $label = esc_html( $share_link['label'] ); ?>
			<a class="qs-btn qs-btn-outline px-4" href="<?php echo esc_url( $share_link['url'] ); ?>" <?php echo $target_rel; ?> aria-label="<?php echo esc_attr( sprintf( __( 'Share on %s', 'qs-addons' ), $label ) ); ?>">
				<?php if ( 'brand' === $share_link['icon_type'] ) : ?>
					<i class="fa-brands fa-<?php echo esc_attr( $share_link['icon'] ); ?> qs-icon h-4 w-4" aria-hidden="true"></i>
				<?php else : ?>
					<i data-lucide="<?php echo esc_attr( $share_link['icon'] ); ?>" class="qs-icon h-4 w-4" aria-hidden="true"></i>
				<?php endif; ?>
				<span><?php echo $label; ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
