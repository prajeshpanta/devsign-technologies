<?php
/**
 * Google check for the contact form: only visitors with a real Google account can send a message.
 * Off until a Client ID is saved in Site Settings.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Verifies the ID tokens issued by the "Continue with Google" button.
 */
class Devsign_Google {

	const CERTS = 'https://www.googleapis.com/oauth2/v1/certs';

	/**
	 * Client ID, or an empty string while it is missing or mistyped.
	 */
	public static function client_id() {
		$id = trim( (string) devsign_option( 'form_google_id' ) );
		return preg_match( '/^[0-9]+(-[a-z0-9]+)?\.apps\.googleusercontent\.com$/', $id ) ? $id : '';
	}

	/**
	 * Check signature, audience, issuer, age and email address of a token.
	 *
	 * @param string $token ID token (JWT).
	 * @return array|WP_Error Claims of the account; error code "google" or, when Google cannot be reached, "failed".
	 */
	public static function verify( $token ) {
		$bad   = new WP_Error( 'google' );
		$parts = explode( '.', $token );
		if ( 3 !== count( $parts ) ) {
			return $bad;
		}
		$head   = json_decode( self::decode( $parts[0] ), true );
		$claims = json_decode( self::decode( $parts[1] ), true );
		if ( ! is_array( $head ) || ! is_array( $claims ) || 'RS256' !== ( $head['alg'] ?? '' ) || ! is_string( $head['kid'] ?? null ) ) {
			return $bad;
		}
		// Cheap checks first, so junk never causes a request to Google.
		if (
			self::client_id() !== ( $claims['aud'] ?? '' )
			|| ! in_array( $claims['iss'] ?? '', array( 'accounts.google.com', 'https://accounts.google.com' ), true )
			|| (int) ( $claims['exp'] ?? 0 ) < time()
			|| (int) ( $claims['iat'] ?? PHP_INT_MAX ) > time() + 5 * MINUTE_IN_SECONDS
			|| ! in_array( $claims['email_verified'] ?? false, array( true, 'true' ), true )
			|| ! is_string( $claims['email'] ?? null ) || ! is_email( $claims['email'] )
			|| ! is_string( $claims['sub'] ?? null ) || '' === $claims['sub']
		) {
			return $bad;
		}
		$certs = self::certs();
		if ( ! $certs ) {
			return new WP_Error( 'failed' );
		}
		if ( ! is_string( $certs[ $head['kid'] ] ?? null ) ) {
			return $bad;
		}
		return 1 === openssl_verify( $parts[0] . '.' . $parts[1], self::decode( $parts[2] ), $certs[ $head['kid'] ], OPENSSL_ALGO_SHA256 ) ? $claims : $bad;
	}

	/**
	 * Google's public certificates, kept for as long as Google allows. New ones are published well before use.
	 */
	private static function certs() {
		$certs = get_transient( 'devsign_google_certs' );
		if ( is_array( $certs ) && $certs ) {
			return $certs;
		}
		$response = wp_remote_get( self::CERTS, array( 'timeout' => 8 ) );
		$certs    = 200 === wp_remote_retrieve_response_code( $response ) ? json_decode( wp_remote_retrieve_body( $response ), true ) : null;
		if ( ! is_array( $certs ) || ! $certs ) {
			return array();
		}
		$age = preg_match( '/max-age=(\d+)/', (string) wp_remote_retrieve_header( $response, 'cache-control' ), $match ) ? (int) $match[1] : HOUR_IN_SECONDS;
		set_transient( 'devsign_google_certs', $certs, max( 5 * MINUTE_IN_SECONDS, min( $age, DAY_IN_SECONDS ) ) );
		return $certs;
	}

	/**
	 * Base64url.
	 *
	 * @param string $text Encoded text.
	 */
	private static function decode( $text ) {
		return (string) base64_decode( strtr( $text, '-_', '+/' ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions -- part of the JWT format.
	}
}
