<?php
/**
 * Table of Contents Block - Frontend Render
 *
 * @package QodeSphere_Addons
 */

$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();

if ( ! $post_id ) {
	return;
}

$post = get_post( $post_id );

if ( ! $post instanceof WP_Post || empty( $post->post_content ) ) {
	return;
}

$levels = qs_addons_get_supported_toc_levels( isset( $attributes['levels'] ) ? $attributes['levels'] : null );
$counts = array();
$items = array();

$collect_items = static function ( $blocks, $levels, &$counts ) use ( &$collect_items ) {
	$items = array();

	foreach ( $blocks as $parsed_block ) {
		if ( ! empty( $parsed_block['blockName'] ) && 'core/heading' === $parsed_block['blockName'] ) {
			$level = isset( $parsed_block['attrs']['level'] ) ? absint( $parsed_block['attrs']['level'] ) : 2;

			if ( in_array( $level, $levels, true ) ) {
				$html = '';

				if ( ! empty( $parsed_block['innerHTML'] ) ) {
					$html = $parsed_block['innerHTML'];
				} elseif ( ! empty( $parsed_block['innerContent'] ) && is_array( $parsed_block['innerContent'] ) ) {
					$html = implode( '', array_filter( $parsed_block['innerContent'], 'is_string' ) );
				}

				$text = trim( wp_strip_all_tags( html_entity_decode( $html, ENT_QUOTES, get_bloginfo( 'charset' ) ) ) );

				if ( '' !== $text ) {
					if ( ! empty( $parsed_block['attrs']['anchor'] ) ) {
						$id = sanitize_title( $parsed_block['attrs']['anchor'] );
					} else {
						$base = sanitize_title( remove_accents( $text ) );

						if ( '' === $base ) {
							$base = 'section';
						}

						if ( empty( $counts[ $base ] ) ) {
							$counts[ $base ] = 1;
							$id = $base;
						} else {
							$counts[ $base ]++;
							$id = $base . '-' . $counts[ $base ];
						}
					}

					$items[] = array(
						'id' => $id,
						'text' => $text,
						'level' => $level,
					);
				}
			}
		}

		if ( ! empty( $parsed_block['innerBlocks'] ) ) {
			$items = array_merge( $items, $collect_items( $parsed_block['innerBlocks'], $levels, $counts ) );
		}
	}

	return $items;
};

$items = $collect_items( parse_blocks( $post->post_content ), $levels, $counts );

if ( empty( $items ) ) {
	return;
}

$heading = ! empty( $attributes['heading'] ) ? $attributes['heading'] : __( 'On this page', 'qs-addons' );
$wrapper_attrs = get_block_wrapper_attributes( array( 'class' => 'qs-card' ) );
?>
<div <?php echo $wrapper_attrs; ?>>
	<h2 class="text-lg font-semibold text-navy"><?php echo esc_html( $heading ); ?></h2>
	<nav class="mt-4" aria-label="<?php echo esc_attr__( 'Table of contents', 'qs-addons' ); ?>">
		<ul class="space-y-2 text-sm text-text-secondary">
			<?php foreach ( $items as $item ) : ?>
				<?php $item_class = 2 < $item['level'] ? 'toc-depth-' . $item['level'] . ' pl-4' : 'toc-depth-' . $item['level']; ?>
				<li class="<?php echo esc_attr( $item_class ); ?>">
					<a class="hover:text-primary"
						href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
</div>