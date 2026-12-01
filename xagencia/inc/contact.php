<?php
/**
 * The home page enquiry form: emails the team and keeps a copy under Enquiries.
 *
 * No nonce on purpose: page caching would serve stale nonces and break the form.
 * Spam is held back by a hidden field, a minimum fill time and a per-visitor limit.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_ajax_xa_enquiry', 'xagencia_enquiry' );
add_action( 'wp_ajax_nopriv_xa_enquiry', 'xagencia_enquiry' );

function xagencia_enquiry() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$field = function ( $name, $multi = false ) {
		if ( ! isset( $_POST[ $name ] ) ) {
			return '';
		}
		$value = wp_unslash( $_POST[ $name ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		return $multi ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
	};

	// Hidden field filled, or sent faster than a person could: answer OK, send nothing.
	$started = absint( $field( 'started' ) );
	if ( '' !== $field( 'website_url' ) || ( $started && ( time() * 1000 - $started ) < 3000 ) ) {
		wp_send_json_success();
	}

	$name    = $field( 'name' );
	$email   = sanitize_email( $field( 'email' ) );
	$company = $field( 'company' );
	$phone   = $field( 'phone' );
	$needs   = $field( 'needs' );
	$message = $field( 'message', true );
	// phpcs:enable

	if ( '' === $name || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter your name and a valid email address.', 'xagencia' ) ), 400 );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'xa_enq_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		wp_send_json_error( array( 'message' => __( 'Too many messages from this connection. Please try again later or email us directly.', 'xagencia' ) ), 429 );
	}
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );

	$lines = array_filter(
		array(
			'Name: ' . $name,
			$company ? 'Company: ' . $company : '',
			'Email: ' . $email,
			$phone ? 'Phone: ' . $phone : '',
			$needs ? 'Needs: ' . $needs : '',
			$message ? "\n" . $message : '',
		)
	);
	$body    = implode( "\n", $lines );
	$subject = 'New project enquiry' . ( $company ? ' from ' . $company : ' from ' . $name );

	// Keep a copy in the admin first, so nothing is lost if the email fails.
	wp_insert_post(
		array(
			'post_type'    => 'xa_enquiry',
			'post_status'  => 'private',
			'post_title'   => $subject,
			'post_content' => $body,
		)
	);

	$to   = xa( 'form_to' );
	$to   = is_email( $to ) ? $to : get_option( 'admin_email' );
	$sent = wp_mail(
		$to,
		$subject,
		$body . "\n\n— Sent from the form on " . home_url( '/' ),
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	// The copy is saved either way; tell the visitor it arrived.
	if ( ! $sent ) {
		do_action( 'xagencia_enquiry_mail_failed', $to, $subject );
	}
	wp_send_json_success( array( 'message' => xa( 'form_thanks' ) ) );
}
