<?php
/**
 * Admin reports for QS Addons feedback.
 *
 * @package QS_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'qs_addons_register_admin_menu' );
add_action( 'admin_init', 'qs_addons_maybe_export_feedback_csv' );
/**
 * Registers plugin admin pages.
 */
function qs_addons_register_admin_menu() {
	add_menu_page(
		__( 'QS Addons', 'qs-addons' ),
		__( 'QS Addons', 'qs-addons' ),
		'manage_options',
		'qs-addons-feedback',
		'qs_addons_render_feedback_admin_page',
		'dashicons-feedback',
		58
	);
}

/**
 * Renders the feedback report page.
 */
function qs_addons_render_feedback_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$summary = qs_addons_get_feedback_summary();
	$recent  = qs_addons_get_recent_feedback();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Post Feedback', 'qs-addons' ); ?></h1>
		<p>
			<a class="button button-secondary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=qs-addons-feedback&qs_addons_export=feedback_csv' ), 'qs_addons_export_feedback_csv' ) ); ?>">
				<?php esc_html_e( 'Export CSV', 'qs-addons' ); ?>
			</a>
		</p>

		<h2><?php esc_html_e( 'Summary by post', 'qs-addons' ); ?></h2>
		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Post', 'qs-addons' ); ?></th>
					<th><?php esc_html_e( 'Total', 'qs-addons' ); ?></th>
					<th><?php esc_html_e( 'Useful', 'qs-addons' ); ?></th>
					<th><?php esc_html_e( 'Needs detail', 'qs-addons' ); ?></th>
					<th><?php esc_html_e( 'Positive rate', 'qs-addons' ); ?></th>
					<th><?php esc_html_e( 'Last feedback', 'qs-addons' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $summary ) ) : ?>
					<tr>
						<td colspan="6"><?php esc_html_e( 'No feedback has been recorded yet.', 'qs-addons' ); ?></td>
					</tr>
				<?php else : ?>
					<?php foreach ( $summary as $row ) : ?>
						<?php
						$total         = absint( $row['total'] );
						$yes_count     = absint( $row['yes_count'] );
						$positive_rate = $total ? round( ( $yes_count / $total ) * 100 ) : 0;
						?>
						<tr>
							<td>
								<a href="<?php echo esc_url( get_edit_post_link( absint( $row['post_id'] ) ) ); ?>">
									<?php echo esc_html( get_the_title( absint( $row['post_id'] ) ) ); ?>
								</a>
							</td>
							<td><?php echo esc_html( $total ); ?></td>
							<td><?php echo esc_html( $yes_count ); ?></td>
							<td><?php echo esc_html( absint( $row['needs_detail_count'] ) ); ?></td>
							<td><?php echo esc_html( $positive_rate ); ?>%</td>
							<td><?php echo esc_html( $row['last_feedback'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<h2 style="margin-top: 2rem;"><?php esc_html_e( 'Recent feedback', 'qs-addons' ); ?></h2>
		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Date', 'qs-addons' ); ?></th>
					<th><?php esc_html_e( 'Post', 'qs-addons' ); ?></th>
					<th><?php esc_html_e( 'Rating', 'qs-addons' ); ?></th>
					<th><?php esc_html_e( 'Comment', 'qs-addons' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $recent ) ) : ?>
					<tr>
						<td colspan="4"><?php esc_html_e( 'No recent feedback.', 'qs-addons' ); ?></td>
					</tr>
				<?php else : ?>
					<?php foreach ( $recent as $row ) : ?>
						<?php $feedback_date = ! empty( $row['updated_at'] ) ? $row['updated_at'] : $row['created_at']; ?>
						<tr>
							<td><?php echo esc_html( $feedback_date ); ?></td>
							<td>
								<a href="<?php echo esc_url( get_edit_post_link( absint( $row['post_id'] ) ) ); ?>">
									<?php echo esc_html( get_the_title( absint( $row['post_id'] ) ) ); ?>
								</a>
							</td>
							<td><?php echo esc_html( 'yes' === $row['rating'] ? __( 'Useful', 'qs-addons' ) : __( 'Needs detail', 'qs-addons' ) ); ?></td>
							<td><?php echo esc_html( $row['comment'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Exports all feedback rows as CSV.
 */
function qs_addons_maybe_export_feedback_csv() {
	$export_action = ! empty( $_GET['qs_addons_export'] ) ? sanitize_key( wp_unslash( $_GET['qs_addons_export'] ) ) : '';

	if ( 'feedback_csv' !== $export_action ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to export feedback.', 'qs-addons' ) );
	}

	check_admin_referer( 'qs_addons_export_feedback_csv' );

	$rows = qs_addons_get_feedback_export_rows();

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=qs-post-feedback-' . gmdate( 'Y-m-d' ) . '.csv' );

	$output = fopen( 'php://output', 'w' );

	fputcsv( $output, array( 'id', 'post_id', 'post_title', 'rating', 'comment', 'created_at', 'updated_at' ) );

	foreach ( $rows as $row ) {
		fputcsv(
			$output,
			array(
				$row['id'],
				$row['post_id'],
				get_the_title( absint( $row['post_id'] ) ),
				$row['rating'],
				$row['comment'],
				$row['created_at'],
				$row['updated_at'],
			)
		);
	}

	fclose( $output );
	exit;
}
