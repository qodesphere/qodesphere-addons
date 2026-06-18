<?php
/**
 * Database helpers for QS Addons.
 *
 * @package QS_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the post feedback table name.
 *
 * @return string
 */
function qs_addons_get_feedback_table_name() {
	global $wpdb;

	return $wpdb->prefix . 'qs_post_feedback';
}

/**
 * Installs or updates plugin database tables.
 */
function qs_addons_install() {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$table_name      = qs_addons_get_feedback_table_name();
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE {$table_name} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		post_id bigint(20) unsigned NOT NULL,
		user_id bigint(20) unsigned DEFAULT NULL,
		rating varchar(24) NOT NULL,
		comment text NULL,
		ip_hash char(64) DEFAULT NULL,
		user_agent varchar(255) DEFAULT NULL,
		created_at datetime NOT NULL,
		updated_at datetime DEFAULT NULL,
		PRIMARY KEY  (id),
		KEY post_id (post_id),
		KEY rating (rating),
		KEY created_at (created_at),
		KEY updated_at (updated_at)
	) {$charset_collate};";

	dbDelta( $sql );

	update_option( 'qs_addons_db_version', QS_ADDONS_VERSION );
}

/**
 * Keeps the database schema current when the plugin version changes.
 */
function qs_addons_maybe_upgrade_database() {
	if ( get_option( 'qs_addons_db_version' ) !== QS_ADDONS_VERSION ) {
		qs_addons_install();
	}
}

/**
 * Inserts or updates a feedback row for the current visitor identity.
 *
 * @param array $data Feedback data.
 * @return array|false
 */
function qs_addons_save_post_feedback( $data ) {
	global $wpdb;

	$table_name = qs_addons_get_feedback_table_name();
	$post_id    = absint( $data['post_id'] );
	$user_id    = ! empty( $data['user_id'] ) ? absint( $data['user_id'] ) : 0;
	$ip_hash    = ! empty( $data['ip_hash'] ) ? sanitize_text_field( $data['ip_hash'] ) : '';
	$now        = current_time( 'mysql' );
	$existing   = qs_addons_find_existing_feedback_id( $post_id, $user_id, $ip_hash );

	$row = array(
		'post_id'    => $post_id,
		'user_id'    => $user_id ? $user_id : null,
		'rating'     => sanitize_key( $data['rating'] ),
		'comment'    => ! empty( $data['comment'] ) ? sanitize_textarea_field( $data['comment'] ) : null,
		'ip_hash'    => $ip_hash ? $ip_hash : null,
		'user_agent' => ! empty( $data['user_agent'] ) ? substr( sanitize_text_field( $data['user_agent'] ), 0, 255 ) : null,
	);

	if ( $existing ) {
		$row['updated_at'] = $now;

		$updated = $wpdb->update(
			$table_name,
			$row,
			array( 'id' => $existing ),
			array( '%d', '%d', '%s', '%s', '%s', '%s', '%s' ),
			array( '%d' )
		);

		return false !== $updated
			? array(
				'id'     => (int) $existing,
				'action' => 'updated',
			)
			: false;
	}

	$row['created_at'] = $now;
	$row['updated_at'] = null;

	$inserted = $wpdb->insert(
		$table_name,
		$row,
		array( '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	return $inserted
		? array(
			'id'     => (int) $wpdb->insert_id,
			'action' => 'created',
		)
		: false;
}

/**
 * Finds an existing feedback row for the current identity.
 *
 * Logged-in users get one row per post. Anonymous visitors get one row per post
 * within a rolling seven-day window for the same IP hash.
 *
 * @param int    $post_id Post ID.
 * @param int    $user_id User ID.
 * @param string $ip_hash Visitor IP hash.
 * @return int
 */
function qs_addons_find_existing_feedback_id( $post_id, $user_id, $ip_hash ) {
	global $wpdb;

	$table_name = qs_addons_get_feedback_table_name();

	if ( $user_id ) {
		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM {$table_name}
				WHERE post_id = %d AND user_id = %d
				ORDER BY id DESC
				LIMIT 1",
				$post_id,
				$user_id
			)
		);
	}

	if ( ! $ip_hash ) {
		return 0;
	}

	$since = date( 'Y-m-d H:i:s', current_time( 'timestamp' ) - ( 7 * DAY_IN_SECONDS ) );

	return (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT id FROM {$table_name}
			WHERE post_id = %d
				AND user_id IS NULL
				AND ip_hash = %s
				AND COALESCE(updated_at, created_at) >= %s
			ORDER BY id DESC
			LIMIT 1",
			$post_id,
			$ip_hash,
			$since
		)
	);
}

/**
 * Returns aggregate feedback data by post.
 *
 * @param int $limit Number of rows.
 * @return array
 */
function qs_addons_get_feedback_summary( $limit = 50 ) {
	global $wpdb;

	$table_name = qs_addons_get_feedback_table_name();
	$limit      = absint( $limit );

	return $wpdb->get_results(
		$wpdb->prepare(
			"SELECT post_id,
				COUNT(*) AS total,
				SUM(CASE WHEN rating = 'yes' THEN 1 ELSE 0 END) AS yes_count,
				SUM(CASE WHEN rating = 'needs_detail' THEN 1 ELSE 0 END) AS needs_detail_count,
				MAX(COALESCE(updated_at, created_at)) AS last_feedback
			FROM {$table_name}
			GROUP BY post_id
			ORDER BY last_feedback DESC
			LIMIT %d",
			$limit
		),
		ARRAY_A
	);
}

/**
 * Returns recent feedback rows.
 *
 * @param int $limit Number of rows.
 * @return array
 */
function qs_addons_get_recent_feedback( $limit = 20 ) {
	global $wpdb;

	$table_name = qs_addons_get_feedback_table_name();
	$limit      = absint( $limit );

	return $wpdb->get_results(
		$wpdb->prepare(
			"SELECT id, post_id, rating, comment, created_at, updated_at
			FROM {$table_name}
			ORDER BY COALESCE(updated_at, created_at) DESC
			LIMIT %d",
			$limit
		),
		ARRAY_A
	);
}

/**
 * Returns feedback rows for CSV export.
 *
 * @return array
 */
function qs_addons_get_feedback_export_rows() {
	global $wpdb;

	$table_name = qs_addons_get_feedback_table_name();

	return $wpdb->get_results(
		"SELECT id, post_id, rating, comment, created_at, updated_at
		FROM {$table_name}
		ORDER BY COALESCE(updated_at, created_at) DESC",
		ARRAY_A
	);
}
