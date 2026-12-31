<?php
/**
 * Contact form: validation, spam protection, storage and notification.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Leads.
 */
class Devsign_Leads {

	const MAX_PER_HOUR = 5; // Messages per visitor.
	const MAX_EMAILS   = 30; // Notifications per hour for the whole site; further messages are only stored.

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'route' ) );
		add_action( 'send_headers', array( __CLASS__, 'headers' ) );
		add_action( 'admin_post_devsign_contact', array( __CLASS__, 'fallback' ) );
		add_action( 'admin_post_nopriv_devsign_contact', array( __CLASS__, 'fallback' ) );
		add_action( 'add_meta_boxes_ds_lead', array( __CLASS__, 'meta_box' ) );
		add_filter( 'manage_ds_lead_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_ds_lead_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'eraser' ) );
	}

	/**
	 * Private storage; visible to administrators only.
	 */
	public static function register() {
		register_post_type(
			'ds_lead',
			array(
				'labels'        => array(
					'name'          => __( 'Messages', 'devsign-core' ),
					'singular_name' => __( 'Message', 'devsign-core' ),
					'edit_item'     => __( 'Message', 'devsign-core' ),
					'not_found'     => __( 'No messages yet.', 'devsign-core' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'menu_icon'     => 'dashicons-email-alt',
				'menu_position' => 34,
				'supports'      => array( '' ),
				'map_meta_cap'  => false,
				'capabilities'  => self::capabilities(),
			)
		);
	}

	/**
	 * Only administrators handle personal data, and nothing is created by hand.
	 *
	 * @return array<string,string>
	 */
	public static function capabilities() {
		$cap = 'manage_options';
		return array(
			'edit_post'              => $cap,
			'read_post'              => $cap,
			'delete_post'            => $cap,
			'edit_posts'             => $cap,
			'edit_others_posts'      => $cap,
			'delete_posts'           => $cap,
			'delete_others_posts'    => $cap,
			'delete_private_posts'   => $cap,
			'delete_published_posts' => $cap,
			'edit_private_posts'     => $cap,
			'edit_published_posts'   => $cap,
			'publish_posts'          => $cap,
			'read_private_posts'     => $cap,
			'create_posts'           => 'do_not_allow',
		);
	}

	/**
	 * REST endpoint used by the enhanced form.
	 */
	public static function route() {
		register_rest_route(
			'devsign/v1',
			'/contact',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true', // Public form; protected by origin check, honeypot and rate limit.
				'callback'            => static function ( WP_REST_Request $request ) {
					$result = self::process( $request->get_params() );
					if ( is_wp_error( $result ) ) {
						return $result;
					}
					return rest_ensure_response( array( 'message' => devsign_option( 'form_success' ) ) );
				},
			)
		);
	}

	/**
	 * Form submission without JavaScript.
	 */
	public static function fallback() {
		$result = self::process( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification -- public form on cached pages, where a nonce would expire; process() checks the origin instead.
		$back   = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		$state  = is_wp_error( $result ) ? $result->get_error_code() : 'sent';
		wp_safe_redirect( add_query_arg( 'form', $state, remove_query_arg( 'form', $back ) ) . '#contact-form' );
		exit;
	}

	/**
	 * Messages for fallback states.
	 *
	 * @param string $code State.
	 */
	public static function message( $code ) {
		$messages = array(
			'sent'    => devsign_option( 'form_success' ),
			'invalid' => __( 'Please fill in your name, a valid email address and a message.', 'devsign-core' ),
			'limit'   => __( 'Too many messages were sent. Please try again later.', 'devsign-core' ),
			'google'  => __( 'Please confirm your Google account first, then send your message.', 'devsign-core' ),
			'failed'  => __( 'Your message could not be sent. Please email us instead.', 'devsign-core' ),
		);
		return isset( $messages[ $code ] ) ? $messages[ $code ] : '';
	}

	/**
	 * Security headers for the public pages.
	 */
	public static function headers() {
		if ( headers_sent() ) {
			return;
		}
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header_remove( 'X-Powered-By' );
	}

	/**
	 * Whether a browser sent this request from another website. Works on cached pages, unlike a nonce.
	 */
	public static function is_foreign() {
		$server = static function ( $key ) {
			return isset( $_SERVER[ $key ] ) ? sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) ) : '';
		};
		$site   = $server( 'HTTP_SEC_FETCH_SITE' );
		if ( 'same-origin' === $site || 'cross-site' === $site ) {
			return 'cross-site' === $site;
		}
		$from = $server( 'HTTP_ORIGIN' );
		$from = '' === $from ? $server( 'HTTP_REFERER' ) : $from;
		if ( '' === $from ) {
			return false; // Some privacy tools remove both headers.
		}
		$host = static function ( $url ) {
			return preg_replace( '/^www\./', '', strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) ) );
		};
		return ! in_array( $host( $from ), array( $host( home_url() ), $host( site_url() ) ), true );
	}

	/**
	 * Visitor address for the limit. An IPv6 user owns a whole /64 network, so that part counts.
	 */
	public static function visitor() {
		$ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$packed = filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ? inet_pton( $ip ) : false;
		return $packed ? bin2hex( substr( $packed, 0, 8 ) ) : $ip;
	}

	/**
	 * Count one use within the hour. A database lock keeps simultaneous requests from passing together.
	 *
	 * @param string $name Counter name.
	 * @param int    $max  Uses allowed per hour.
	 * @return bool False when the limit is reached.
	 */
	public static function allow( $name, $max ) {
		global $wpdb;
		$key  = 'devsign_form_' . substr( wp_hash( $name ), 0, 20 );
		$lock = $wpdb->prefix . $key;
		if ( '0' === $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 3)', $lock ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			return false;
		}
		$count = (int) get_transient( $key );
		if ( $count < $max ) {
			set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		}
		$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $count < $max;
	}

	/**
	 * Validate, store and notify.
	 *
	 * @param array $input Unslashed input.
	 * @return true|WP_Error
	 */
	private static function process( $input ) {
		if ( self::is_foreign() ) {
			return new WP_Error( 'failed', self::message( 'failed' ), array( 'status' => 403 ) );
		}
		// Cut before cleaning, so a huge request cannot keep the server busy.
		$get = static function ( $key, $max = 200 ) use ( $input ) {
			return isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? mb_substr( substr( $input[ $key ], 0, $max * 4 ), 0, $max ) : '';
		};
		// Honeypot: pretend success so bots do not adapt.
		if ( '' !== $get( 'website' ) ) {
			return true;
		}
		$sender = self::sender( $input );
		if ( is_wp_error( $sender ) ) {
			return $sender;
		}
		$email    = $sender['email'];
		$subject  = sanitize_text_field( $get( 'subject' ) );
		$subjects = array_map( 'sanitize_text_field', wp_list_pluck( (array) devsign_option( 'form_subjects' ), 'text' ) );
		$data     = array(
			'name'    => mb_substr( trim( sanitize_text_field( $get( 'first_name' ) ) . ' ' . sanitize_text_field( $get( 'last_name' ) ) ), 0, 150 ),
			'email'   => sanitize_email( $email ),
			'subject' => in_array( $subject, $subjects, true ) ? $subject : '', // Only subjects offered by the form.
			'message' => mb_substr( trim( sanitize_textarea_field( $get( 'message', 10000 ) ) ), 0, 5000 ),
		);
		if ( '' === trim( $get( 'first_name' ) ) || $email !== $data['email'] || ! is_email( $email ) || '' === $data['message'] ) {
			return new WP_Error( 'invalid', self::message( 'invalid' ), array( 'status' => 422 ) );
		}
		return self::save( $data, $sender['account'] );
	}

	/**
	 * Email address of the sender: the one confirmed by Google when that is switched on, otherwise the typed one.
	 *
	 * @param array $input Unslashed input.
	 * @return array|WP_Error Email, and the Google account or null.
	 */
	public static function sender( $input ) {
		$get = static function ( $key, $max ) use ( $input ) {
			return isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? substr( $input[ $key ], 0, $max ) : '';
		};
		if ( ! Devsign_Google::client_id() ) {
			return array( 'email' => trim( $get( 'email', 200 ) ), 'account' => null );
		}
		$account = Devsign_Google::verify( $get( 'google_token', 4096 ) );
		if ( is_wp_error( $account ) ) {
			$code = $account->get_error_code();
			return new WP_Error( $code, self::message( $code ), array( 'status' => 'google' === $code ? 401 : 503 ) );
		}
		return array( 'email' => $account['email'], 'account' => $account );
	}

	/**
	 * Count, store and notify.
	 *
	 * @param array      $data    Checked name, email, subject and message.
	 * @param array|null $account Confirmed Google account.
	 * @return true|WP_Error
	 */
	public static function save( $data, $account ) {
		if ( ! self::allow( self::visitor(), self::MAX_PER_HOUR ) || ( $account && ! self::allow( 'google-' . $account['sub'], self::MAX_PER_HOUR ) ) ) {
			return new WP_Error( 'limit', self::message( 'limit' ), array( 'status' => 429 ) );
		}

		$id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'ds_lead',
					'post_status'  => 'private',
					'post_title'   => $data['name'],
					'post_content' => $data['message'],
				)
			)
		);
		if ( ! $id ) {
			return new WP_Error( 'failed', self::message( 'failed' ), array( 'status' => 500 ) );
		}
		update_post_meta( $id, '_lead_email', $data['email'] );
		update_post_meta( $id, '_lead_subject', wp_slash( $data['subject'] ) );
		if ( $account ) {
			update_post_meta( $id, '_lead_google', 1 );
		}

		$to   = devsign_option( 'form_recipient' );
		$sent = self::allow( 'all-emails', self::MAX_EMAILS ) && wp_mail(
			$to ? $to : get_option( 'admin_email' ),
			sprintf( '[%s] %s', wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES ), $data['subject'] ? $data['subject'] : __( 'New message', 'devsign-core' ) ),
			sprintf( "%s: %s\n%s: %s\n\n%s", __( 'Name', 'devsign-core' ), $data['name'], __( 'Email', 'devsign-core' ), $data['email'] . ( $account ? ' (' . __( 'confirmed Google account', 'devsign-core' ) . ')' : '' ), $data['message'] ),
			array( 'Reply-To: ' . str_replace( array( '<', '>', ',', '"' ), '', $data['name'] ) . ' <' . $data['email'] . '>' )
		);
		// The message is stored either way; flag failed notifications for the admin.
		update_post_meta( $id, '_lead_mailed', $sent ? 1 : 0 );

		/**
		 * Fires after a contact message has been stored.
		 *
		 * @param int   $id   Message post ID.
		 * @param array $data Name, email, subject, message.
		 */
		do_action( 'devsign_lead_created', $id, $data );
		return true;
	}

	/**
	 * Detail view.
	 */
	public static function meta_box() {
		remove_meta_box( 'submitdiv', 'ds_lead', 'side' );
		remove_meta_box( 'slugdiv', 'ds_lead', 'normal' );
		add_meta_box(
			'ds-lead',
			__( 'Message', 'devsign-core' ),
			static function ( $post ) {
				$email   = get_post_meta( $post->ID, '_lead_email', true );
				$subject = get_post_meta( $post->ID, '_lead_subject', true );
				echo '<p><strong>' . esc_html( $post->post_title ) . '</strong> &lt;<a href="' . esc_url( 'mailto:' . $email . '?subject=' . rawurlencode( 'Re: ' . $subject ) ) . '">' . esc_html( $email ) . '</a>&gt;<br>' . esc_html( get_the_date( '', $post ) . ' ' . get_the_time( '', $post ) ) . '</p>';
				echo '<p><strong>' . esc_html( $subject ) . '</strong></p>' . wp_kses_post( wpautop( esc_html( $post->post_content ) ) );
				echo '<p><a class="button-link-delete" href="' . esc_url( get_delete_post_link( $post->ID ) ) . '">' . esc_html__( 'Move to Trash', 'devsign-core' ) . '</a></p>';
			},
			'ds_lead',
			'normal',
			'high'
		);
	}

	/**
	 * List columns.
	 */
	public static function columns() {
		return array(
			'cb'      => '<input type="checkbox">',
			'title'   => __( 'Name', 'devsign-core' ),
			'email'   => __( 'Email', 'devsign-core' ),
			'subject' => __( 'Subject', 'devsign-core' ),
			'excerpt' => __( 'Message', 'devsign-core' ),
			'mailed'  => __( 'Notification', 'devsign-core' ),
			'date'    => __( 'Date', 'devsign-core' ),
		);
	}

	/**
	 * Column output.
	 *
	 * @param string $column Column.
	 * @param int    $id     Post ID.
	 */
	public static function column( $column, $id ) {
		switch ( $column ) {
			case 'email':
			case 'subject':
				echo esc_html( get_post_meta( $id, '_lead_' . $column, true ) );
				if ( 'email' === $column && get_post_meta( $id, '_lead_google', true ) ) {
					echo '<br><small>' . esc_html__( 'Confirmed Google account', 'devsign-core' ) . '</small>';
				}
				break;
			case 'excerpt':
				echo esc_html( wp_trim_words( get_post_field( 'post_content', $id ), 15 ) );
				break;
			case 'mailed':
				echo get_post_meta( $id, '_lead_mailed', true ) ? esc_html__( 'Sent', 'devsign-core' ) : '<strong>' . esc_html__( 'Email failed', 'devsign-core' ) . '</strong>';
				break;
		}
	}

	/**
	 * Messages by email address.
	 *
	 * @param string $email Email.
	 */
	private static function by_email( $email ) {
		return get_posts( array( 'post_type' => 'ds_lead', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_lead_email', 'meta_value' => $email ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	/**
	 * WordPress privacy export.
	 *
	 * @param array $items Exporters.
	 */
	public static function exporter( $items ) {
		$items['devsign-core'] = array(
			'exporter_friendly_name' => __( 'Contact form messages', 'devsign-core' ),
			'callback'               => static function ( $email ) {
				$out = array();
				foreach ( self::by_email( $email ) as $post ) {
					$out[] = array(
						'group_id'    => 'devsign-messages',
						'group_label' => __( 'Contact form messages', 'devsign-core' ),
						'item_id'     => 'message-' . $post->ID,
						'data'        => array(
							array( 'name' => __( 'Name', 'devsign-core' ), 'value' => $post->post_title ),
							array( 'name' => __( 'Date', 'devsign-core' ), 'value' => $post->post_date ),
							array( 'name' => __( 'Message', 'devsign-core' ), 'value' => $post->post_content ),
						),
					);
				}
				return array( 'data' => $out, 'done' => true );
			},
		);
		return $items;
	}

	/**
	 * WordPress privacy erasure.
	 *
	 * @param array $items Erasers.
	 */
	public static function eraser( $items ) {
		$items['devsign-core'] = array(
			'eraser_friendly_name' => __( 'Contact form messages', 'devsign-core' ),
			'callback'             => static function ( $email ) {
				$posts = self::by_email( $email );
				foreach ( $posts as $post ) {
					wp_delete_post( $post->ID, true );
				}
				return array( 'items_removed' => count( $posts ), 'items_retained' => false, 'messages' => array(), 'done' => true );
			},
		);
		return $items;
	}
}
