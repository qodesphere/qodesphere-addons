<?php
/**
 * REST API endpoints for QS Addons.
 *
 * @package QS_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'rest_api_init', 'qs_addons_register_rest_routes' );
/**
 * Registers REST routes.
 */
function qs_addons_register_rest_routes() {
	register_rest_route(
		'qs-addons/v1',
		'/feedback',
		array(
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => 'qs_addons_create_post_feedback',
			'permission_callback' => 'qs_addons_can_submit_feedback',
			'args' => array(
				'post_id' => array(
					'required' => true,
					'sanitize_callback' => 'absint',
					'validate_callback' => function ( $value ) {
						return absint( $value ) > 0;
					},
				),
				'rating' => array(
					'required' => true,
					'sanitize_callback' => 'sanitize_key',
					'validate_callback' => function ( $value ) {
						return in_array( sanitize_key( $value ), array( 'yes', 'needs_detail' ), true );
					},
				),
				'comment' => array(
					'required' => false,
					'sanitize_callback' => 'sanitize_textarea_field',
				),
			),
		)
	);

	register_rest_route(
		'qs-addons/v1',
		'/newsletter/subscribe',
		array(
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => 'qs_addons_subscribe_newsletter',
			'permission_callback' => 'qs_addons_can_subscribe_newsletter',
			'args' => array(
				'email' => array(
					'required' => true,
					'sanitize_callback' => 'sanitize_email',
					'validate_callback' => function ( $value ) {
						return is_email( $value );
					},
				),
				'first_name' => array(
					'required' => false,
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);

	register_rest_route(
		'qs-addons/v1',
		'/contact/submit',
		array(
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => 'qs_addons_submit_contact_form',
			'permission_callback' => 'qs_addons_can_submit_contact_form',
			'args' => array(
				'name' => array(
					'required' => true,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'email' => array(
					'required' => true,
					'sanitize_callback' => 'sanitize_email',
					'validate_callback' => function ( $value ) {
						return is_email( $value );
					},
				),
				'company' => array(
					'required' => false,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'message' => array(
					'required' => true,
					'sanitize_callback' => 'sanitize_textarea_field',
				),
				'recipient_email' => array(
					'required' => true,
					'sanitize_callback' => 'sanitize_email',
					'validate_callback' => function ( $value ) {
						return is_email( $value );
					},
				),
				'turnstile_token' => array(
					'required' => true,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'hp_field' => array(
					'required' => false,
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);
}

/**
 * Validates whether a feedback request can be submitted.
 *
 * @param WP_REST_Request $request REST request.
 * @return true|WP_Error
 */
function qs_addons_can_submit_feedback( WP_REST_Request $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );

	if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error( 'qs_addons_invalid_nonce', __( 'Invalid request nonce.', 'qs-addons' ), array( 'status' => 403 ) );
	}

	return true;
}

/**
 * Validates whether a newsletter request can be submitted.
 *
 * @param WP_REST_Request $request REST request.
 * @return true|WP_Error
 */
function qs_addons_can_subscribe_newsletter( WP_REST_Request $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );

	if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error( 'qs_addons_invalid_nonce', __( 'Invalid request nonce.', 'qs-addons' ), array( 'status' => 403 ) );
	}

	$ip_hash = qs_addons_get_request_ip_hash();

	if ( ! qs_addons_is_newsletter_rate_limit_ok( $ip_hash ) ) {
		return new WP_Error( 'qs_addons_rate_limited', __( 'Too many requests. Please wait a moment and try again.', 'qs-addons' ), array( 'status' => 429 ) );
	}

	return true;
}

/**
 * Validates whether a contact request can be submitted.
 *
 * @param WP_REST_Request $request REST request.
 * @return true|WP_Error
 */
function qs_addons_can_submit_contact_form( WP_REST_Request $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );

	if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error( 'qs_addons_invalid_nonce', __( 'Invalid request nonce.', 'qs-addons' ), array( 'status' => 403 ) );
	}

	$ip_hash = qs_addons_get_request_ip_hash();

	if ( ! qs_addons_is_contact_rate_limit_ok( $ip_hash ) ) {
		return new WP_Error( 'qs_addons_rate_limited', __( 'Too many contact submissions. Please wait a moment and try again.', 'qs-addons' ), array( 'status' => 429 ) );
	}

	return true;
}

/**
 * Creates a post feedback record.
 *
 * @param WP_REST_Request $request REST request.
 * @return WP_REST_Response|WP_Error
 */
function qs_addons_create_post_feedback( WP_REST_Request $request ) {
	$post_id = absint( $request->get_param( 'post_id' ) );
	$rating = sanitize_key( $request->get_param( 'rating' ) );
	$comment = sanitize_textarea_field( (string) $request->get_param( 'comment' ) );
	$comment = substr( $comment, 0, 1000 );
	$min_comment_length = (int) apply_filters( 'qs_addons_feedback_min_comment_length', 10 );
	if ( $min_comment_length < 1 ) {
		$min_comment_length = 1;
	}
	$comment_length = function_exists( 'mb_strlen' ) ? mb_strlen( trim( $comment ) ) : strlen( trim( $comment ) );

	if ( ! in_array( $rating, array( 'yes', 'needs_detail' ), true ) ) {
		return new WP_Error( 'qs_addons_invalid_rating', __( 'Invalid feedback rating.', 'qs-addons' ), array( 'status' => 400 ) );
	}

	if ( 'needs_detail' === $rating && '' === trim( $comment ) ) {
		return new WP_Error( 'qs_addons_empty_comment', __( 'Please add your feedback before sending.', 'qs-addons' ), array( 'status' => 400 ) );
	}

	if ( 'needs_detail' === $rating && $comment_length < $min_comment_length ) {
		return new WP_Error( 'qs_addons_short_comment', sprintf( __( 'Please enter at least %d characters.', 'qs-addons' ), $min_comment_length ), array( 'status' => 400 ) );
	}

	if ( ! $post_id || 'post' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
		return new WP_Error( 'qs_addons_invalid_post', __( 'Invalid post.', 'qs-addons' ), array( 'status' => 400 ) );
	}

	$ip_hash = qs_addons_get_request_ip_hash();

	if ( ! qs_addons_is_feedback_rate_limit_ok( $ip_hash ) ) {
		return new WP_Error( 'qs_addons_rate_limited', __( 'Too many feedback submissions. Please wait a moment and try again.', 'qs-addons' ), array( 'status' => 429 ) );
	}

	$feedback = qs_addons_save_post_feedback(
		array(
			'post_id' => $post_id,
			'user_id' => get_current_user_id(),
			'rating' => $rating,
			'comment' => $comment,
			'ip_hash' => $ip_hash,
			'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) : '',
		)
	);

	if ( ! $feedback ) {
		return new WP_Error( 'qs_addons_feedback_failed', __( 'Could not save feedback.', 'qs-addons' ), array( 'status' => 500 ) );
	}

	return rest_ensure_response(
		array(
			'id' => $feedback['id'],
			'action' => $feedback['action'],
			'message' => 'updated' === $feedback['action'] ? __( 'Feedback updated.', 'qs-addons' ) : __( 'Feedback received.', 'qs-addons' ),
		)
	);
}

/**
 * Subscribes an email to Mailchimp audience.
 *
 * @param WP_REST_Request $request REST request.
 * @return WP_REST_Response|WP_Error
 */
function qs_addons_subscribe_newsletter( WP_REST_Request $request ) {
	$email = sanitize_email( (string) $request->get_param( 'email' ) );
	$first_name = sanitize_text_field( (string) $request->get_param( 'first_name' ) );

	if ( ! is_email( $email ) ) {
		return new WP_Error( 'qs_addons_invalid_email', __( 'Please provide a valid email address.', 'qs-addons' ), array( 'status' => 400 ) );
	}

	$mailchimp = qs_addons_get_mailchimp_settings();

	if ( empty( $mailchimp['api_key'] ) || empty( $mailchimp['audience_id'] ) || empty( $mailchimp['data_center'] ) ) {
		return new WP_Error( 'qs_addons_mailchimp_not_configured', __( 'Newsletter integration is not configured yet.', 'qs-addons' ), array( 'status' => 500 ) );
	}

	$result = qs_addons_mailchimp_upsert_member( $mailchimp, $email, $first_name );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return rest_ensure_response(
		array(
			'message' => __( 'Subscription successful.', 'qs-addons' ),
			'email' => $email,
		)
	);
}

/**
 * Handles contact form submissions.
 *
 * @param WP_REST_Request $request REST request.
 * @return WP_REST_Response|WP_Error
 */
function qs_addons_submit_contact_form( WP_REST_Request $request ) {
	$name = trim( (string) $request->get_param( 'name' ) );
	$email = sanitize_email( (string) $request->get_param( 'email' ) );
	$company = trim( (string) $request->get_param( 'company' ) );
	$message = trim( (string) $request->get_param( 'message' ) );
	$recipient_email = sanitize_email( (string) $request->get_param( 'recipient_email' ) );
	$turnstile_token = trim( (string) $request->get_param( 'turnstile_token' ) );
	$honeypot = trim( (string) $request->get_param( 'hp_field' ) );

	if ( '' !== $honeypot ) {
		return new WP_Error( 'qs_addons_spam_detected', __( 'Submission rejected.', 'qs-addons' ), array( 'status' => 400 ) );
	}

	if ( '' === $name || '' === $message || ! is_email( $email ) ) {
		return new WP_Error( 'qs_addons_invalid_contact_fields', __( 'Please complete all required fields.', 'qs-addons' ), array( 'status' => 400 ) );
	}

	if ( ! is_email( $recipient_email ) ) {
		return new WP_Error( 'qs_addons_invalid_contact_recipient', __( 'Contact recipient email is invalid.', 'qs-addons' ), array( 'status' => 400 ) );
	}

	$turnstile = qs_addons_get_turnstile_settings();

	if ( empty( $turnstile['secret_key'] ) || empty( $turnstile['site_key'] ) ) {
		return new WP_Error( 'qs_addons_turnstile_not_configured', __( 'Turnstile is not configured.', 'qs-addons' ), array( 'status' => 500 ) );
	}

	if ( '' === $turnstile_token ) {
		return new WP_Error( 'qs_addons_missing_turnstile_token', __( 'Please complete the anti-spam verification.', 'qs-addons' ), array( 'status' => 400 ) );
	}

	$verify_result = qs_addons_verify_turnstile_token( $turnstile_token, $turnstile['secret_key'] );

	if ( is_wp_error( $verify_result ) ) {
		return $verify_result;
	}

	$mail_subject = sprintf( __( '[QodeSphere] New contact form message from %s', 'qs-addons' ), $name );
	$mail_lines = array(
		sprintf( __( 'Name: %s', 'qs-addons' ), $name ),
		sprintf( __( 'Email: %s', 'qs-addons' ), $email ),
		sprintf( __( 'Company: %s', 'qs-addons' ), '' !== $company ? $company : __( 'Not provided', 'qs-addons' ) ),
		'',
		__( 'Message:', 'qs-addons' ),
		$message,
	);

	$mail_headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$from_domain = wp_parse_url( home_url(), PHP_URL_HOST );
	$from_domain = is_string( $from_domain ) ? strtolower( preg_replace( '/^www\./', '', $from_domain ) ) : '';
	$from_email = '';

	if ( '' !== $from_domain ) {
		$from_email = 'no-reply@' . $from_domain;
	}

	if ( is_email( $from_email ) ) {
		$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$mail_headers[] = 'From: ' . $site_name . ' <' . $from_email . '>';
	}

	$mail_error = null;
	$mail_failed_listener = static function ( $wp_error ) use ( &$mail_error ) {
		if ( $wp_error instanceof WP_Error ) {
			$mail_error = $wp_error;
		}
	};

	add_action( 'wp_mail_failed', $mail_failed_listener, 10, 1 );

	$sent = wp_mail( $recipient_email, $mail_subject, implode( "\n", $mail_lines ), $mail_headers );

	remove_action( 'wp_mail_failed', $mail_failed_listener, 10 );

	if ( ! $sent ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			$error_message = $mail_error instanceof WP_Error ? $mail_error->get_error_message() : 'unknown mail transport error';
			error_log( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				sprintf(
					'[QS Addons] Contact mail failed. recipient=%1$s from=%2$s error=%3$s',
					$recipient_email,
					$email,
					$error_message
				)
			);
		}

		return new WP_Error( 'qs_addons_contact_send_failed', __( 'Could not send your message right now. Please try again later.', 'qs-addons' ), array( 'status' => 500 ) );
	}

	return rest_ensure_response(
		array(
			'message' => __( 'Message sent successfully.', 'qs-addons' ),
		)
	);
}

/**
 * Verifies a Cloudflare Turnstile token.
 *
 * @param string $token Turnstile response token.
 * @param string $secret_key Turnstile secret key.
 * @return true|WP_Error
 */
function qs_addons_verify_turnstile_token( $token, $secret_key ) {
	$payload = array(
		'secret' => $secret_key,
		'response' => $token,
	);

	if ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		$remote_addr = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );

		if ( filter_var( $remote_addr, FILTER_VALIDATE_IP ) ) {
			$payload['remoteip'] = $remote_addr;
		}
	}

	$response = wp_remote_post(
		'https://challenges.cloudflare.com/turnstile/v0/siteverify',
		array(
			'timeout' => 15,
			'body' => $payload,
		)
	);

	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'qs_addons_turnstile_request_failed', __( 'Anti-spam verification failed. Please try again.', 'qs-addons' ), array( 'status' => 502 ) );
	}

	$status_code = wp_remote_retrieve_response_code( $response );
	$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	$success = is_array( $body ) && ! empty( $body['success'] );
	$error_codes = array();

	if ( is_array( $body ) && ! empty( $body['error-codes'] ) && is_array( $body['error-codes'] ) ) {
		$error_codes = array_map( 'sanitize_key', $body['error-codes'] );
	}

	if ( 200 !== $status_code || ! $success ) {
		return new WP_Error(
			'qs_addons_turnstile_invalid',
			__( 'Anti-spam verification failed. Please refresh and try again.', 'qs-addons' ),
			array(
				'status' => 400,
				'turnstile_error_codes' => $error_codes,
			)
		);
	}

	return true;
}

/**
 * Creates or updates a Mailchimp list member.
 *
 * @param array  $mailchimp Mailchimp settings.
 * @param string $email Subscriber email.
 * @param string $first_name Subscriber first name.
 * @return array|WP_Error
 */
function qs_addons_mailchimp_upsert_member( $mailchimp, $email, $first_name = '' ) {
	$subscriber_hash = md5( strtolower( trim( $email ) ) );
	$url = sprintf(
		'https://%1$s.api.mailchimp.com/3.0/lists/%2$s/members/%3$s',
		rawurlencode( $mailchimp['data_center'] ),
		rawurlencode( $mailchimp['audience_id'] ),
		rawurlencode( $subscriber_hash )
	);

	$body = array(
		'email_address' => $email,
		'status_if_new' => $mailchimp['default_status'],
		'status' => $mailchimp['default_status'],
		'ip_signup' => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
	);

	if ( '' !== $first_name ) {
		$body['merge_fields'] = array(
			'FNAME' => $first_name,
		);
	}

	$response = wp_remote_request(
		$url,
		array(
			'method' => 'PUT',
			'timeout' => 15,
			'headers' => array(
				'Authorization' => 'Basic ' . base64_encode( 'qs_addons:' . $mailchimp['api_key'] ),
				'Content-Type' => 'application/json',
			),
			'body' => wp_json_encode( $body ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'qs_addons_mailchimp_request_failed', __( 'Unable to contact Mailchimp. Please try again later.', 'qs-addons' ), array( 'status' => 502 ) );
	}

	$status_code = wp_remote_retrieve_response_code( $response );
	$response_body = json_decode( (string) wp_remote_retrieve_body( $response ), true );

	if ( $status_code < 200 || $status_code >= 300 ) {
		$message = __( 'Subscription could not be completed.', 'qs-addons' );

		if ( is_array( $response_body ) && ! empty( $response_body['detail'] ) ) {
			$message = sanitize_text_field( $response_body['detail'] );
		}

		return new WP_Error( 'qs_addons_mailchimp_error', $message, array( 'status' => 400 ) );
	}

	return is_array( $response_body ) ? $response_body : array();
}

/**
 * Returns a privacy-preserving hash for the current request IP.
 *
 * @return string
 */
function qs_addons_get_request_ip_hash() {
	$ip = '';

	if ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		$remote_addr = wp_unslash( $_SERVER['REMOTE_ADDR'] );

		if ( filter_var( $remote_addr, FILTER_VALIDATE_IP ) ) {
			$ip = $remote_addr;
		}
	}

	return hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );
}

/**
 * Checks and updates request rate limits for feedback submissions.
 *
 * @param string $ip_hash Visitor IP hash.
 * @return bool
 */
function qs_addons_is_feedback_rate_limit_ok( $ip_hash ) {
	if ( empty( $ip_hash ) ) {
		return true;
	}

	$window_seconds = MINUTE_IN_SECONDS;
	$max_requests = 8;
	$key = 'qs_fb_rl_' . substr( $ip_hash, 0, 24 );
	$data = get_transient( $key );

	if ( ! is_array( $data ) || empty( $data['start'] ) || empty( $data['count'] ) ) {
		set_transient(
			$key,
			array(
				'start' => time(),
				'count' => 1,
			),
			$window_seconds
		);

		return true;
	}

	if ( ( time() - (int) $data['start'] ) >= $window_seconds ) {
		set_transient(
			$key,
			array(
				'start' => time(),
				'count' => 1,
			),
			$window_seconds
		);

		return true;
	}

	if ( (int) $data['count'] >= $max_requests ) {
		return false;
	}

	$data['count'] = (int) $data['count'] + 1;
	set_transient( $key, $data, max( 1, $window_seconds - ( time() - (int) $data['start'] ) ) );

	return true;
}

/**
 * Checks and updates request rate limits for newsletter submissions.
 *
 * @param string $ip_hash Visitor IP hash.
 * @return bool
 */
function qs_addons_is_newsletter_rate_limit_ok( $ip_hash ) {
	if ( empty( $ip_hash ) ) {
		return true;
	}

	$window_seconds = MINUTE_IN_SECONDS;
	$max_requests = 6;
	$key = 'qs_nl_rl_' . substr( $ip_hash, 0, 24 );
	$data = get_transient( $key );

	if ( ! is_array( $data ) || empty( $data['start'] ) || empty( $data['count'] ) ) {
		set_transient(
			$key,
			array(
				'start' => time(),
				'count' => 1,
			),
			$window_seconds
		);

		return true;
	}

	if ( ( time() - (int) $data['start'] ) >= $window_seconds ) {
		set_transient(
			$key,
			array(
				'start' => time(),
				'count' => 1,
			),
			$window_seconds
		);

		return true;
	}

	if ( (int) $data['count'] >= $max_requests ) {
		return false;
	}

	$data['count'] = (int) $data['count'] + 1;
	set_transient( $key, $data, max( 1, $window_seconds - ( time() - (int) $data['start'] ) ) );

	return true;
}

/**
 * Checks and updates request rate limits for contact submissions.
 *
 * @param string $ip_hash Visitor IP hash.
 * @return bool
 */
function qs_addons_is_contact_rate_limit_ok( $ip_hash ) {
	if ( empty( $ip_hash ) ) {
		return true;
	}

	$window_seconds = MINUTE_IN_SECONDS;
	$max_requests = 5;
	$key = 'qs_cf_rl_' . substr( $ip_hash, 0, 24 );
	$data = get_transient( $key );

	if ( ! is_array( $data ) || empty( $data['start'] ) || empty( $data['count'] ) ) {
		set_transient(
			$key,
			array(
				'start' => time(),
				'count' => 1,
			),
			$window_seconds
		);

		return true;
	}

	if ( ( time() - (int) $data['start'] ) >= $window_seconds ) {
		set_transient(
			$key,
			array(
				'start' => time(),
				'count' => 1,
			),
			$window_seconds
		);

		return true;
	}

	if ( (int) $data['count'] >= $max_requests ) {
		return false;
	}

	$data['count'] = (int) $data['count'] + 1;
	set_transient( $key, $data, max( 1, $window_seconds - ( time() - (int) $data['start'] ) ) );

	return true;
}
