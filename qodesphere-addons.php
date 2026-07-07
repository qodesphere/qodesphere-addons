<?php
/**
 * Plugin Name: QodeSphere Addons
 * Description: Auxiliary blocks for the QodeSphere theme.
 * Version: 0.1.1
 * Author: QodeSphere
 * Text Domain: qs-addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QS_ADDONS_VERSION', '0.1.1' );
define( 'QS_ADDONS_PATH', plugin_dir_path( __FILE__ ) );
define( 'QS_ADDONS_URL', plugin_dir_url( __FILE__ ) );

require_once QS_ADDONS_PATH . 'includes/database.php';
require_once QS_ADDONS_PATH . 'includes/rest-api.php';
require_once QS_ADDONS_PATH . 'includes/admin-feedback.php';
require_once QS_ADDONS_PATH . 'includes/admin-settings.php';

register_activation_hook( __FILE__, 'qs_addons_install' );
add_action( 'plugins_loaded', 'qs_addons_maybe_upgrade_database' );

add_action( 'init', 'qs_addons_register_blocks' );
/**
 * Registers plugin blocks.
 */
function qs_addons_register_blocks() {
	register_block_type(
		__DIR__ . '/blocks/table-of-contents',
		array(
			'render_callback' => 'qs_addons_render_table_of_contents_block',
		)
	);

	register_block_type(
		__DIR__ . '/blocks/post-feedback',
		array(
			'render_callback' => 'qs_addons_render_post_feedback_block',
		)
	);

	register_block_type(
		__DIR__ . '/blocks/post-share',
		array(
			'render_callback' => 'qs_addons_render_post_share_block',
		)
	);

	register_block_type(
		__DIR__ . '/blocks/newsletter-signup',
		array(
			'render_callback' => 'qs_addons_render_newsletter_signup_block',
		)
	);

	register_block_type(
		__DIR__ . '/blocks/contact-form',
		array(
			'render_callback' => 'qs_addons_render_contact_form_block',
		)
	);
}

/**
 * Renders the newsletter signup block.
 *
 * @param array  $attributes Block attributes.
 * @param string $content    Saved block content.
 * @return string
 */
function qs_addons_render_newsletter_signup_block( $attributes, $content ) {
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

	$html = '<div ' . $wrapper_attrs . '>';
	$html .= '<form class="flex gap-2" data-qs-newsletter-form>';
	$html .= '<input type="email" class="qs-input border-border-strong bg-background text-text-primary placeholder:text-text-muted focus:border-primary" required data-qs-newsletter-email placeholder="' . esc_attr( $placeholder ) . '" />';
	$html .= '<button type="submit" class="qs-btn qs-btn-primary px-4" data-qs-newsletter-submit>' . esc_html( $button_label ) . '</button>';
	$html .= '</form>';
	$html .= '<p class="mt-3 hidden text-sm" data-qs-newsletter-status aria-live="polite"></p>';
	$html .= '</div>';

	return $html;
}

/**
 * Renders the contact form block.
 *
 * @param array  $attributes Block attributes.
 * @param string $content Saved block content.
 * @return string
 */
function qs_addons_render_contact_form_block( $attributes, $content ) {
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

	$html = '<div ' . $wrapper_attrs . '>';
	$html .= '<h2 class="qs-h2 text-3xl">' . esc_html( $form_title ) . '</h2>';
	$html .= '<p class="qs-small mt-3">' . esc_html( $form_description ) . '</p>';
	$html .= '<form class="mt-6 qs-stack" style="--qs-stack-space: 0.875rem;" data-qs-contact-form>';
	$html .= '<div class="grid gap-3 md:grid-cols-2">';
	$html .= '<div>';
	$html .= '<label class="mb-2 block text-sm font-medium text-text-primary">' . esc_html( $name_label ) . '</label>';
	$html .= '<input type="text" class="qs-input" placeholder="' . esc_attr( $name_placeholder ) . '" required data-qs-contact-name />';
	$html .= '</div>';
	$html .= '<div>';
	$html .= '<label class="mb-2 block text-sm font-medium text-text-primary">' . esc_html( $email_label ) . '</label>';
	$html .= '<input type="email" class="qs-input" placeholder="' . esc_attr( $email_placeholder ) . '" required data-qs-contact-email />';
	$html .= '</div>';
	$html .= '</div>';
	$html .= '<div>';
	$html .= '<label class="mb-2 block text-sm font-medium text-text-primary">' . esc_html( $company_label ) . '</label>';
	$html .= '<input type="text" class="qs-input" placeholder="' . esc_attr( $company_placeholder ) . '" data-qs-contact-company />';
	$html .= '</div>';
	$html .= '<div>';
	$html .= '<label class="mb-2 block text-sm font-medium text-text-primary">' . esc_html( $message_label ) . '</label>';
	$html .= '<textarea class="qs-input" rows="6" placeholder="' . esc_attr( $message_placeholder ) . '" required data-qs-contact-message></textarea>';
	$html .= '</div>';

	if ( ! empty( $site_key ) ) {
		$html .= '<div data-qs-turnstile-widget></div>';
		$html .= '<input type="hidden" value="" data-qs-turnstile-token />';
		$html .= '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';
	} else {
		$html .= '<p class="text-sm text-text-muted">' . esc_html__( 'Turnstile is not configured yet. Add your keys in QodeSphere Addons Settings.', 'qs-addons' ) . '</p>';
	}

	$html .= '<input type="text" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" data-qs-contact-hp />';
	$html .= '<div class="flex flex-wrap gap-3 pt-2">';
	$html .= '<button type="submit" class="qs-btn qs-btn-primary">' . esc_html( $submit_button_text ) . '</button>';

	if ( ! empty( $book_call_url ) ) {
		$html .= '<a href="' . esc_url( $book_call_url ) . '" target="_blank" rel="noopener noreferrer" class="qs-btn qs-btn-outline">' . esc_html( $book_call_button_text ) . '</a>';
	} else {
		$html .= '<button type="button" class="qs-btn qs-btn-outline" disabled>' . esc_html( $book_call_button_text ) . '</button>';
	}

	$html .= '</div>';
	$html .= '</form>';
	$html .= '<p class="mt-3 hidden text-sm" data-qs-contact-status aria-live="polite"></p>';
	$html .= '</div>';

	return $html;
}

/**
 * Renders the post share block.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Saved block content.
 * @param WP_Block $block      Block instance.
 * @return string
 */
function qs_addons_render_post_share_block( $attributes, $content, $block ) {
	$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$permalink = get_permalink( $post_id );

	if ( ! $permalink ) {
		return '';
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
			'icon' => 'facebook',
			'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded_url . '&display=popup&ref=plugin&src=share_button',
			'external' => true,
		),
		array(
			'label' => __( 'X/Twitter', 'qs-addons' ),
			'icon' => 'x-twitter',
			'url' => $x_share_url,
			'external' => true,
		),
		array(
			'label' => __( 'LinkedIn', 'qs-addons' ),
			'icon' => 'linkedin',
			'url' => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $encoded_url . '&text=' . $encoded_text,
			'external' => true,
		),
		array(
			'label' => __( 'Email', 'qs-addons' ),
			'icon' => 'mail',
			'url' => 'mailto:?subject=' . rawurlencode( sprintf( __( 'Interesting read: %s', 'qs-addons' ), $title ) ) . '&body=' . rawurlencode( sprintf( __( "I thought you might enjoy this post:\n\n%s", 'qs-addons' ), $permalink ) ),
			'external' => false,
		),
	);

	$wrapper_attrs = get_block_wrapper_attributes(
		array(
			'class' => 'qs-post-share mt-10 border-t border-border-light pt-8',
		)
	);

	$html = '<div ' . $wrapper_attrs . '>';
	$html .= '<p class="text-sm text-text-muted">' . esc_html( $heading ) . '</p>';
	$html .= '<div class="mt-3 flex flex-wrap gap-2">';

	foreach ( $share_links as $share_link ) {
		$target_rel = $share_link['external'] ? ' target="_blank" rel="noopener noreferrer"' : '';
		$label = esc_html( $share_link['label'] );

		$html .= '<a class="qs-btn qs-btn-outline px-4" href="' . esc_url( $share_link['url'] ) . '"' . $target_rel . ' aria-label="' . esc_attr( sprintf( __( 'Share on %s', 'qs-addons' ), $label ) ) . '">';
		$html .= '<svg class="qs-icon h-4 w-4" aria-hidden="true"><use href="#qs-icon-' . esc_attr( $share_link['icon'] ) . '"></use></svg>';
		$html .= '<span>' . $label . '</span>';
		$html .= '</a>';
	}

	$html .= '</div>';
	$html .= '</div>';

	return $html;
}

/**
 * Renders the post feedback block.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Saved block content.
 * @param WP_Block $block      Block instance.
 * @return string
 */
function qs_addons_render_post_feedback_block( $attributes, $content, $block ) {
	$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();

	if ( ! $post_id ) {
		return '';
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

	$html = '<div ' . $wrapper_attrs . '>';
	$html .= '<p class="text-sm text-text-muted">' . esc_html( $heading ) . '</p>';
	$html .= '<div class="mt-3 flex flex-wrap gap-2" data-qs-feedback-actions>';
	$html .= '<button type="button" class="qs-btn qs-btn-outline" data-qs-feedback-rating="yes">' . esc_html__( 'Yes', 'qs-addons' ) . '</button>';
	$html .= '<button type="button" class="qs-btn qs-btn-outline" data-qs-feedback-rating="needs_detail">' . esc_html__( 'Needs More Detail', 'qs-addons' ) . '</button>';
	$html .= '</div>';
	$html .= '<form class="mt-4 hidden" data-qs-feedback-form>';
	$html .= '<label class="block text-sm font-medium text-text-primary" for="qs-feedback-comment-' . esc_attr( $post_id ) . '">' . esc_html( $details_label ) . '</label>';
	$html .= '<textarea id="qs-feedback-comment-' . esc_attr( $post_id ) . '" class="qs-input mt-2 min-h-32 resize-y" maxlength="1000" minlength="' . esc_attr( $min_comment_length ) . '" required data-qs-feedback-comment></textarea>';
	$html .= '<div class="mt-3 flex flex-wrap gap-2">';
	$html .= '<button type="submit" class="qs-btn qs-btn-primary">' . esc_html__( 'Send Feedback', 'qs-addons' ) . '</button>';
	$html .= '<button type="button" class="qs-btn qs-btn-outline" data-qs-feedback-cancel>' . esc_html__( 'Cancel', 'qs-addons' ) . '</button>';
	$html .= '</div>';
	$html .= '</form>';
	$html .= '<p class="mt-3 hidden text-sm text-text-muted" data-qs-feedback-status aria-live="polite"></p>';
	$html .= '</div>';

	return $html;
}

add_filter( 'the_content', 'qs_addons_add_ids_to_post_content_headings', 20 );
/**
 * Adds stable IDs to post content headings so the table of contents links work.
 *
 * @param string $content Post content HTML.
 * @return string
 */
function qs_addons_add_ids_to_post_content_headings( $content ) {
	if ( is_admin() || ! is_singular() || empty( $content ) ) {
		return $content;
	}

	$levels = qs_addons_get_supported_toc_levels();
	$counts = array();

	return preg_replace_callback(
		'/<h([1-6])([^>]*)>(.*?)<\/h\1>/is',
		function ( $matches ) use ( $levels, &$counts ) {
			$level = absint( $matches[1] );

			if ( ! in_array( $level, $levels, true ) || preg_match( '/\sid\s*=/i', $matches[2] ) ) {
				return $matches[0];
			}

			$text = trim( wp_strip_all_tags( html_entity_decode( $matches[3], ENT_QUOTES, get_bloginfo( 'charset' ) ) ) );

			if ( '' === $text ) {
				return $matches[0];
			}

			$id = qs_addons_get_unique_heading_id( qs_addons_slugify_heading( $text ), $counts );

			return '<h' . $level . ' id="' . esc_attr( $id ) . '"' . $matches[2] . '>' . $matches[3] . '</h' . $level . '>';
		},
		$content
	);
}

/**
 * Renders the table of contents block.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Saved block content.
 * @param WP_Block $block      Block instance.
 * @return string
 */
function qs_addons_render_table_of_contents_block( $attributes, $content, $block ) {
	$post_id = ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$post = get_post( $post_id );

	if ( ! $post instanceof WP_Post || empty( $post->post_content ) ) {
		return '';
	}

	$levels = qs_addons_get_supported_toc_levels( isset( $attributes['levels'] ) ? $attributes['levels'] : null );
	$counts = array();
	$items = qs_addons_collect_toc_items( parse_blocks( $post->post_content ), $levels, $counts );

	if ( empty( $items ) ) {
		return '';
	}

	$heading = ! empty( $attributes['heading'] ) ? $attributes['heading'] : __( 'On this page', 'qs-addons' );
	$wrapper_attrs = get_block_wrapper_attributes( array( 'class' => 'qs-card' ) );
	$html = '<div ' . $wrapper_attrs . '>';

	$html .= '<h2 class="text-lg font-semibold text-navy">' . esc_html( $heading ) . '</h2>';
	$html .= '<nav class="mt-4" aria-label="' . esc_attr__( 'Table of contents', 'qs-addons' ) . '">';
	$html .= '<ul class="space-y-2 text-sm text-text-secondary">';

	foreach ( $items as $item ) {
		$item_class = 2 < $item['level'] ? 'toc-depth-' . $item['level'] . ' pl-4' : 'toc-depth-' . $item['level'];

		$html .= '<li class="' . esc_attr( $item_class ) . '">';
		$html .= '<a class="hover:text-primary" href="#' . esc_attr( $item['id'] ) . '">' . esc_html( $item['text'] ) . '</a>';
		$html .= '</li>';
	}

	$html .= '</ul>';
	$html .= '</nav>';
	$html .= '</div>';

	return $html;
}

/**
 * Returns supported heading levels for the table of contents.
 *
 * @param array|null $levels Heading levels.
 * @return array
 */
function qs_addons_get_supported_toc_levels( $levels = null ) {
	if ( ! is_array( $levels ) || empty( $levels ) ) {
		return array( 2, 3 );
	}

	$levels = array_values(
		array_filter(
			array_map( 'absint', $levels ),
			function ( $level ) {
				return 1 <= $level && 6 >= $level;
			}
		)
	);

	return ! empty( $levels ) ? $levels : array( 2, 3 );
}

/**
 * Collects heading data from parsed blocks.
 *
 * @param array $blocks Parsed blocks.
 * @param array $levels Supported heading levels.
 * @param array $counts Slug counters.
 * @return array
 */
function qs_addons_collect_toc_items( $blocks, $levels, &$counts ) {
	$items = array();

	foreach ( $blocks as $block ) {
		if ( ! empty( $block['blockName'] ) && 'core/heading' === $block['blockName'] ) {
			$level = isset( $block['attrs']['level'] ) ? absint( $block['attrs']['level'] ) : 2;

			if ( in_array( $level, $levels, true ) ) {
				$text = qs_addons_get_heading_text_from_block( $block );

				if ( '' !== $text ) {
					$id = ! empty( $block['attrs']['anchor'] )
						? sanitize_title( $block['attrs']['anchor'] )
						: qs_addons_get_unique_heading_id( qs_addons_slugify_heading( $text ), $counts );

					$items[] = array(
						'id' => $id,
						'text' => $text,
						'level' => $level,
					);
				}
			}
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$items = array_merge( $items, qs_addons_collect_toc_items( $block['innerBlocks'], $levels, $counts ) );
		}
	}

	return $items;
}

/**
 * Extracts plain heading text from a parsed heading block.
 *
 * @param array $block Parsed block data.
 * @return string
 */
function qs_addons_get_heading_text_from_block( $block ) {
	$html = '';

	if ( ! empty( $block['innerHTML'] ) ) {
		$html = $block['innerHTML'];
	} elseif ( ! empty( $block['innerContent'] ) && is_array( $block['innerContent'] ) ) {
		$html = implode( '', array_filter( $block['innerContent'], 'is_string' ) );
	}

	return trim( wp_strip_all_tags( html_entity_decode( $html, ENT_QUOTES, get_bloginfo( 'charset' ) ) ) );
}

/**
 * Converts heading text into an anchor-friendly slug.
 *
 * @param string $text Heading text.
 * @return string
 */
function qs_addons_slugify_heading( $text ) {
	$slug = sanitize_title( remove_accents( $text ) );

	return '' !== $slug ? $slug : 'section';
}

/**
 * Returns a unique heading ID based on the current heading sequence.
 *
 * @param string $base   Base slug.
 * @param array  $counts Slug counters.
 * @return string
 */
function qs_addons_get_unique_heading_id( $base, &$counts ) {
	if ( empty( $counts[ $base ] ) ) {
		$counts[ $base ] = 1;

		return $base;
	}

	$counts[ $base ]++;

	return $base . '-' . $counts[ $base ];
}
