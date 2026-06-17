<?php
/**
 * Simple contact form handler (no plugin required).
 *
 * The form POSTs to admin-post.php with a nonce; we validate and email the site
 * owner via wp_mail(). For AJAX (fetch) submissions we return JSON so the page
 * never reloads; for plain POST (no-JS fallback) we redirect to #kontakt with a
 * status flag. For reliable delivery on production, configure SMTP.
 *
 * @package torre-alpine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is the current request an AJAX/fetch submission?
 */
function torre_contact_is_ajax() {
	if ( isset( $_POST['ajax'] ) && '1' === $_POST['ajax'] ) {
		return true;
	}
	return isset( $_SERVER['HTTP_X_REQUESTED_WITH'] )
		&& 'xmlhttprequest' === strtolower( $_SERVER['HTTP_X_REQUESTED_WITH'] );
}

/**
 * Respond either as JSON (AJAX) or via a redirect (no-JS fallback).
 */
function torre_contact_respond( $ok, $message ) {
	if ( torre_contact_is_ajax() ) {
		if ( $ok ) {
			wp_send_json_success( array( 'message' => $message ) );
		}
		wp_send_json_error( array( 'message' => $message ) );
	}
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'torre_msg', $ok ? 'sent' : 'error', $redirect ) . '#kontakt' );
	exit;
}

function torre_handle_contact() {
	if ( ! isset( $_POST['torre_contact_nonce'] ) || ! wp_verify_nonce( $_POST['torre_contact_nonce'], 'torre_contact' ) ) {
		torre_contact_respond( false, __( 'Varnostno preverjanje ni uspelo. Osvežite stran in poskusite znova.', 'torre-alpine' ) );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$consent = ! empty( $_POST['consent'] );

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		torre_contact_respond( false, __( 'Preverite polja in poskusite znova.', 'torre-alpine' ) );
	}
	if ( ! $consent ) {
		torre_contact_respond( false, __( 'Za pošiljanje morate potrditi soglasje s politiko zasebnosti.', 'torre-alpine' ) );
	}

	$to      = torre_opt( 'email', get_option( 'admin_email' ) );
	$subject = sprintf( '[%s] Novo povpraševanje s spletne strani', get_bloginfo( 'name' ) );
	$body    = "Ime: {$name}\nE-pošta: {$email}\nTelefon: {$phone}\n\nSporočilo:\n{$message}\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	wp_mail( $to, $subject, $body, $headers );

	torre_contact_respond( true, __( 'Hvala! Vaše sporočilo je bilo poslano. Odgovorili vam bomo v najkrajšem možnem času.', 'torre-alpine' ) );
}
add_action( 'admin_post_nopriv_torre_contact', 'torre_handle_contact' );
add_action( 'admin_post_torre_contact', 'torre_handle_contact' );
