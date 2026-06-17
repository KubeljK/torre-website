<?php
/**
 * Simple contact form handler (no plugin required).
 *
 * The form POSTs to admin-post.php with a nonce; we validate, email the site
 * owner via wp_mail(), then redirect back to #kontakt with a status flag.
 * For real delivery on production, configure SMTP (e.g. a mail plugin).
 *
 * @package torre-alpine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function torre_handle_contact() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	if ( ! isset( $_POST['torre_contact_nonce'] ) || ! wp_verify_nonce( $_POST['torre_contact_nonce'], 'torre_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'torre_msg', 'error', $redirect ) . '#kontakt' );
		exit;
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		wp_safe_redirect( add_query_arg( 'torre_msg', 'error', $redirect ) . '#kontakt' );
		exit;
	}

	$to      = torre_opt( 'email', get_option( 'admin_email' ) );
	$subject = sprintf( '[%s] Novo povpraševanje s spletne strani', get_bloginfo( 'name' ) );
	$body    = "Ime: {$name}\nE-pošta: {$email}\nTelefon: {$phone}\n\nSporočilo:\n{$message}\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'torre_msg', 'sent', $redirect ) . '#kontakt' );
	exit;
}
add_action( 'admin_post_nopriv_torre_contact', 'torre_handle_contact' );
add_action( 'admin_post_torre_contact', 'torre_handle_contact' );
