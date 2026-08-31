<?php
/**
 * Author Box Block - Frontend Render
 *
 * @package QodeSphere_Addons
 */

$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();

if ( ! $post_id ) {
	return;
}

$author_id = absint( get_post_field( 'post_author', $post_id ) );

if ( ! $author_id ) {
	return;
}

$author_name = get_the_author_meta( 'display_name', $author_id );

if ( '' === $author_name ) {
	return;
}

$written_by_text = isset( $attributes['writtenByText'] ) ? (string) $attributes['writtenByText'] : __( 'Written by', 'qs-addons' );
$show_written_by = ! isset( $attributes['showWrittenBy'] ) || (bool) $attributes['showWrittenBy'];
$show_role       = ! isset( $attributes['showRole'] ) || (bool) $attributes['showRole'];
$show_avatar     = ! isset( $attributes['showAvatar'] ) || (bool) $attributes['showAvatar'];
$show_linkedin   = ! isset( $attributes['showLinkedIn'] ) || (bool) $attributes['showLinkedIn'];
$show_x          = ! isset( $attributes['showX'] ) || (bool) $attributes['showX'];
$show_facebook   = ! isset( $attributes['showFacebook'] ) || (bool) $attributes['showFacebook'];
$layout          = ! empty( $attributes['layout'] ) ? (string) $attributes['layout'] : 'sidebar';
$is_main_layout  = 'main' === $layout;

$author_role = trim( (string) get_user_meta( $author_id, 'qs_author_role', true ) );
$author_bio  = trim( (string) get_the_author_meta( 'description', $author_id ) );
$avatar_url  = get_avatar_url(
	$author_id,
	array(
		'size' => 160,
	)
);
$heading_id  = wp_unique_id( 'qs-author-box-title-' );

$social_links = array(
	'linkedin' => array(
		'label' => __( 'LinkedIn', 'qs-addons' ),
		'icon'  => 'linkedin-in',
		'url'   => get_the_author_meta( 'qs_linkedin_url', $author_id ),
		'show'  => $show_linkedin,
	),
	'x'        => array(
		'label' => __( 'X', 'qs-addons' ),
		'icon'  => 'x-twitter',
		'url'   => get_the_author_meta( 'qs_x_url', $author_id ),
		'show'  => $show_x,
	),
	'facebook' => array(
		'label' => __( 'Facebook', 'qs-addons' ),
		'icon'  => 'facebook-f',
		'url'   => get_the_author_meta( 'qs_facebook_url', $author_id ),
		'show'  => $show_facebook,
	),
);

$social_links = array_filter(
	$social_links,
	function ( $link ) {
		return ! empty( $link['show'] ) && ! empty( $link['url'] );
	}
);

$class_names = array( 'qs-author-box' );

if ( $is_main_layout ) {
	$class_names[] = 'qs-author-box-main';
}

if ( ! empty( $attributes['className'] ) ) {
	$custom_class_names = preg_split( '/\s+/', (string) $attributes['className'] );

	foreach ( $custom_class_names as $custom_class_name ) {
		$custom_class_name = sanitize_html_class( $custom_class_name );

		if ( '' !== $custom_class_name ) {
			$class_names[] = $custom_class_name;
		}
	}
}

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', array_unique( $class_names ) ),
	)
);
?>
<?php
$render_author_box_details = static function () use ( $author_bio, $social_links, $author_name ) {
	?>
	<?php if ( '' !== $author_bio ) : ?>
		<div class="qs-author-box__bio">
			<?php echo wpautop( wp_kses_post( $author_bio ) ); ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $social_links ) ) : ?>
		<div class="qs-author-box__socials" aria-label="<?php esc_attr_e( 'Author social profiles', 'qs-addons' ); ?>">
			<?php foreach ( $social_links as $social_link ) : ?>
				<a href="<?php echo esc_url( $social_link['url'] ); ?>" class="qs-author-box__social" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( '%1$s on %2$s', 'qs-addons' ), $author_name, $social_link['label'] ) ); ?>">
					<i class="fa-brands fa-<?php echo esc_attr( $social_link['icon'] ); ?> qs-icon h-4 w-4" aria-hidden="true"></i>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php
};
?>
<div <?php echo $wrapper_attrs; ?> aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
	<div class="qs-author-box__header">
		<?php if ( $show_avatar && $avatar_url ) : ?>
			<img src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" class="qs-author-box__avatar">
		<?php endif; ?>

		<div class="qs-author-box__identity">
			<?php if ( $show_written_by && '' !== trim( $written_by_text ) ) : ?>
				<p class="qs-author-box__eyebrow"><?php echo esc_html( $written_by_text ); ?></p>
			<?php endif; ?>

			<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="qs-author-box__name"><?php echo esc_html( $author_name ); ?></h2>

			<?php if ( $show_role && '' !== $author_role ) : ?>
				<p class="qs-author-box__role"><?php echo esc_html( $author_role ); ?></p>
			<?php endif; ?>

			<?php if ( $is_main_layout ) : ?>
				<?php $render_author_box_details(); ?>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( ! $is_main_layout ) : ?>
		<?php $render_author_box_details(); ?>
	<?php endif; ?>
</div>
