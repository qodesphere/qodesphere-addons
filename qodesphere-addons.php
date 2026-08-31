<?php
/**
 * Plugin Name: QodeSphere Addons
 * Description: Auxiliary blocks for the QodeSphere theme.
 * Version: 1.0.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author URI: https://qodesphere.com/
 * Author: QodeSphere
 * Text Domain: qs-addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QS_ADDONS_VERSION', '1.0.1' );
define( 'QS_ADDONS_PATH', plugin_dir_path( __FILE__ ) );
define( 'QS_ADDONS_URL', plugin_dir_url( __FILE__ ) );

require_once QS_ADDONS_PATH . 'includes/database.php';
require_once QS_ADDONS_PATH . 'includes/rest-api.php';
require_once QS_ADDONS_PATH . 'includes/admin-feedback.php';
require_once QS_ADDONS_PATH . 'includes/admin-settings.php';
require_once QS_ADDONS_PATH . 'includes/user-profile.php';

register_activation_hook( __FILE__, 'qs_addons_install' );
add_action( 'plugins_loaded', 'qs_addons_maybe_upgrade_database' );

add_action( 'init', 'qs_addons_register_blocks' );
/**
 * Registers plugin blocks.
 */
function qs_addons_register_blocks() {
	$blocks = array(
		'table-of-contents',
		'post-feedback',
		'post-share',
		'author-box',
		'newsletter-signup',
		'brevo-newsletter',
		'contact-form',
		'wordpress-support-form',
	);

	foreach ( $blocks as $block ) {
		$block_path = __DIR__ . '/assets/blocks/' . $block;

		if ( file_exists( $block_path . '/block.json' ) ) {
			register_block_type( $block_path );
		}
	}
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
 * Returns supported heading levels for the table of contents.
 *
 * @param array|null $levels Heading levels.
 * @return array
 */
function qs_addons_get_supported_toc_levels( $levels = null ) {
	if ( ! is_array( $levels ) || empty( $levels ) ) {
		return array( 1, 2, 3, 4, 5, 6 );
	}

	$levels = array_values(
		array_filter(
			array_map( 'absint', $levels ),
			function ( $level ) {
				return 1 <= $level && 6 >= $level;
			}
		)
	);

	return ! empty( $levels ) ? $levels : array( 1, 2, 3, 4, 5, 6 );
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
