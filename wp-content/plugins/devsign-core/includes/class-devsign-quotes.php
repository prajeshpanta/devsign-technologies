<?php
/**
 * Quote requests from the popup. Stored and sent like the messages of the contact form.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Quote requests.
 */
class Devsign_Quotes {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'route' ) );
	}

	/**
	 * REST endpoint of the popup.
	 */
	public static function route() {
		register_rest_route(
			'devsign/v1',
			'/quote',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true', // Public form; protected by origin check, honeypot and rate limit.
				'callback'            => static function ( WP_REST_Request $request ) {
					$result = self::process( $request->get_params() );
					return is_wp_error( $result ) ? $result : rest_ensure_response( array( 'message' => devsign_option( 'request_success' ) ) );
				},
			)
		);
	}

	/**
	 * Choices of the form. Only these are accepted.
	 *
	 * @param string $field services, budgets, times or search.
	 * @return string[]
	 */
	public static function choices( $field ) {
		if ( 'services' === $field ) {
			$list = array();
			foreach ( get_posts( array( 'post_type' => 'ds_service', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $post ) {
				$list[] = html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' );
			}
			$list[] = __( 'Something else', 'devsign-core' );
			return $list;
		}
		if ( 'search' === $field ) {
			return array( __( 'Extremely important', 'devsign-core' ), __( 'Very important', 'devsign-core' ), __( 'Moderately important', 'devsign-core' ), __( 'Not important', 'devsign-core' ) );
		}
		return array_values( array_filter( array_map( 'sanitize_text_field', wp_list_pluck( (array) devsign_option( 'request_' . $field ), 'text' ) ) ) );
	}

	/**
	 * Validate and store.
	 *
	 * @param array $input Unslashed input.
	 * @return true|WP_Error
	 */
	private static function process( $input ) {
		if ( Devsign_Leads::is_foreign() || ! devsign_option( 'request_show' ) ) {
			return new WP_Error( 'failed', Devsign_Leads::message( 'failed' ), array( 'status' => 403 ) );
		}
		// Cut before cleaning, so a huge request cannot keep the server busy.
		$get = static function ( $key, $max = 150 ) use ( $input ) {
			return isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? mb_substr( substr( $input[ $key ], 0, $max * 4 ), 0, $max ) : '';
		};
		$line = static function ( $key ) use ( $get ) {
			return trim( sanitize_text_field( $get( $key ) ) );
		};
		// Honeypot: pretend success so bots do not adapt.
		if ( '' !== $get( 'website' ) ) {
			return true;
		}
		$sender = Devsign_Leads::sender( $input );
		if ( is_wp_error( $sender ) ) {
			return $sender;
		}
		$pick = static function ( $key, $field ) use ( $line ) {
			return in_array( $line( $key ), self::choices( $field ), true ) ? $line( $key ) : '';
		};
		$phone = trim( preg_replace( '/[^0-9+ ()\-]/', '', $get( 'phone', 30 ) ) );
		$count = strlen( preg_replace( '/\D/', '', $phone ) );
		$phone = $count < 7 || $count > 15 ? '' : ( '+' === $phone[0] ? $phone : '+977 ' . $phone );
		$email = sanitize_email( $sender['email'] );
		$about = mb_substr( trim( sanitize_textarea_field( $get( 'about', 3000 ) ) ), 0, 3000 );
		$needs = array(
			__( 'Service', 'devsign-core' )             => $pick( 'service', 'services' ),
			__( 'Budget', 'devsign-core' )              => $pick( 'budget', 'budgets' ),
			__( 'Wanted within', 'devsign-core' )       => $pick( 'time', 'times' ),
			__( 'Search visibility', 'devsign-core' )   => $pick( 'search', 'search' ),
		);
		if ( '' === $line( 'full_name' ) || $email !== $sender['email'] || ! is_email( $email ) || '' === $phone || mb_strlen( $about ) < 10 || in_array( '', $needs, true ) || ! $get( 'consent' ) ) {
			return new WP_Error( 'invalid', __( 'Please check your details: something is missing or not valid.', 'devsign-core' ), array( 'status' => 422 ) );
		}
		$yes  = static function ( $key ) use ( $get ) {
			return $get( $key ) ? __( 'Yes', 'devsign-core' ) : __( 'No', 'devsign-core' );
		};
		$rows = array(
			__( 'Phone', 'devsign-core' )   => $phone,
			__( 'Company', 'devsign-core' ) => $line( 'company' ),
			__( 'Website', 'devsign-core' ) => $line( 'site_address' ),
		) + $needs + array(
			__( 'Has a logo or brand material', 'devsign-core' ) => $yes( 'logo' ),
			__( 'Needs hosting and business email', 'devsign-core' ) => $yes( 'hosting' ),
			__( 'Agreed to be contacted', 'devsign-core' ) => $yes( 'consent' ),
		);
		$text = '';
		foreach ( array_filter( $rows, 'strlen' ) as $name => $value ) {
			$text .= $name . ': ' . $value . "\n";
		}
		return Devsign_Leads::save(
			array(
				'name'    => $line( 'full_name' ),
				'email'   => $email,
				/* translators: %s: name of a service. */
				'subject' => sprintf( __( 'Quote request: %s', 'devsign-core' ), $pick( 'service', 'services' ) ),
				'message' => $text . "\n" . __( 'About the project', 'devsign-core' ) . ":\n" . $about,
			),
			$sender['account']
		);
	}
}
