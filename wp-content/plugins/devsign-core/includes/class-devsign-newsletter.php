<?php
/**
 * Newsletter form in the footer: stores email addresses. Sending is done with a newsletter tool; the list can be downloaded.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Newsletter.
 */
class Devsign_Newsletter {

	const TYPE     = 'ds_subscriber';
	const PER_HOUR = 5; // Sign-ups per visitor.
	const ALL_HOUR = 200; // Sign-ups for the whole site.

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'route' ) );
		add_action( 'admin_post_devsign_newsletter', array( __CLASS__, 'fallback' ) );
		add_action( 'admin_post_nopriv_devsign_newsletter', array( __CLASS__, 'fallback' ) );
		add_action( 'admin_post_devsign_subscribers', array( __CLASS__, 'download' ) );
		add_action( 'manage_posts_extra_tablenav', array( __CLASS__, 'button' ) );
		add_filter( 'manage_' . self::TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_filter( 'post_row_actions', array( __CLASS__, 'actions' ), 10, 2 );
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'eraser' ) );
	}

	/**
	 * Private storage below Messages; visible to administrators only.
	 */
	public static function register() {
		register_post_type(
			self::TYPE,
			array(
				'labels'       => array(
					'name'          => __( 'Newsletter', 'devsign-core' ),
					'singular_name' => __( 'Subscriber', 'devsign-core' ),
					'search_items'  => __( 'Search addresses', 'devsign-core' ),
					'not_found'     => __( 'No subscribers yet.', 'devsign-core' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'edit.php?post_type=ds_lead',
				'supports'     => array( '' ),
				'map_meta_cap' => false,
				'capabilities' => Devsign_Leads::capabilities(),
			)
		);
	}

	/**
	 * REST endpoint used by the enhanced form.
	 */
	public static function route() {
		register_rest_route(
			'devsign/v1',
			'/newsletter',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true', // Public form; protected by origin check, honeypot and rate limit.
				'callback'            => static function ( WP_REST_Request $request ) {
					$state  = self::process( $request->get_params() );
					$status = array( 'invalid' => 422, 'limit' => 429, 'failed' => 500 );
					return 'sent' === $state ? rest_ensure_response( array( 'message' => self::message( $state ) ) ) : new WP_Error( $state, self::message( $state ), array( 'status' => $status[ $state ] ) );
				},
			)
		);
	}

	/**
	 * Form submission without JavaScript.
	 */
	public static function fallback() {
		$state = self::process( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification -- public form on cached pages, where a nonce would expire; process() checks the origin instead.
		$back  = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		wp_safe_redirect( add_query_arg( 'news', $state, remove_query_arg( 'news', $back ) ) . '#newsletter' );
		exit;
	}

	/**
	 * Message for a result.
	 *
	 * @param string $state Result.
	 * @return string
	 */
	public static function message( $state ) {
		$messages = array(
			'sent'    => devsign_option( 'newsletter_success' ),
			'invalid' => __( 'Please enter a valid email address.', 'devsign-core' ),
			'limit'   => __( 'Too many sign-ups. Please try again later.', 'devsign-core' ),
			'failed'  => __( 'That did not work. Please try again later.', 'devsign-core' ),
		);
		return isset( $messages[ $state ] ) ? $messages[ $state ] : '';
	}

	/**
	 * Validate and store.
	 *
	 * @param array $input Unslashed input.
	 * @return string Result: sent, invalid, limit or failed.
	 */
	private static function process( $input ) {
		if ( Devsign_Leads::is_foreign() || ! devsign_option( 'newsletter_show' ) ) {
			return 'failed';
		}
		// Honeypot: pretend success so bots do not adapt.
		if ( ! empty( $input['website'] ) ) {
			return 'sent';
		}
		$typed = isset( $input['email'] ) && is_string( $input['email'] ) ? strtolower( trim( substr( $input['email'], 0, 200 ) ) ) : '';
		$email = sanitize_email( $typed );
		if ( '' === $email || $email !== $typed || strlen( $email ) > 150 || ! is_email( $email ) ) {
			return 'invalid';
		}
		if ( ! Devsign_Leads::allow( 'news-' . Devsign_Leads::visitor(), self::PER_HOUR ) || ! Devsign_Leads::allow( 'news-all', self::ALL_HOUR ) ) {
			return 'limit';
		}
		// A known address gets the same answer, so nobody can find out who is on the list.
		if ( self::by_email( $email ) ) {
			return 'sent';
		}
		$id = wp_insert_post( wp_slash( array( 'post_type' => self::TYPE, 'post_status' => 'private', 'post_title' => $email ) ) );
		return $id ? 'sent' : 'failed';
	}

	/**
	 * Entries of an address.
	 *
	 * @param string $email Email.
	 * @return WP_Post[]
	 */
	private static function by_email( $email ) {
		return get_posts( array( 'post_type' => self::TYPE, 'post_status' => 'private', 'numberposts' => -1, 'title' => strtolower( trim( $email ) ) ) );
	}

	/**
	 * List columns.
	 */
	public static function columns() {
		return array( 'cb' => '<input type="checkbox">', 'title' => __( 'Email', 'devsign-core' ), 'date' => __( 'Signed up', 'devsign-core' ) );
	}

	/**
	 * Only deleting makes sense for an address.
	 *
	 * @param array   $actions Row actions.
	 * @param WP_Post $post    Entry.
	 * @return array
	 */
	public static function actions( $actions, $post ) {
		return self::TYPE === $post->post_type ? array_intersect_key( $actions, array_flip( array( 'trash', 'untrash', 'delete' ) ) ) : $actions;
	}

	/**
	 * Download button above the list.
	 *
	 * @param string $which Position.
	 */
	public static function button( $which ) {
		$screen = get_current_screen();
		if ( 'top' === $which && $screen && 'edit-' . self::TYPE === $screen->id && current_user_can( 'manage_options' ) ) {
			echo '<div class="alignleft actions"><a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=devsign_subscribers' ), 'devsign_subscribers' ) ) . '">' . esc_html__( 'Download list (CSV)', 'devsign-core' ) . '</a></div>';
		}
	}

	/**
	 * CSV file with all addresses.
	 */
	public static function download() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'devsign-core' ), 403 );
		}
		check_admin_referer( 'devsign_subscribers' );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="newsletter-' . wp_date( 'Y-m-d' ) . '.csv"' );
		echo "Email,Date\r\n";
		foreach ( get_posts( array( 'post_type' => self::TYPE, 'post_status' => 'private', 'numberposts' => -1 ) ) as $post ) {
			// A leading sign would be read as a formula by spreadsheet programs.
			$email = preg_match( '/^[=+\-@]/', $post->post_title ) ? "'" . $post->post_title : $post->post_title;
			echo '"' . str_replace( '"', '""', $email ) . '",' . get_the_date( 'Y-m-d', $post ) . "\r\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- CSV.
		}
		exit;
	}

	/**
	 * WordPress privacy export.
	 *
	 * @param array $items Exporters.
	 */
	public static function exporter( $items ) {
		$items['devsign-newsletter'] = array(
			'exporter_friendly_name' => __( 'Newsletter', 'devsign-core' ),
			'callback'               => static function ( $email ) {
				$out = array();
				foreach ( self::by_email( $email ) as $post ) {
					$out[] = array(
						'group_id'    => 'devsign-newsletter',
						'group_label' => __( 'Newsletter', 'devsign-core' ),
						'item_id'     => 'subscriber-' . $post->ID,
						'data'        => array(
							array( 'name' => __( 'Email', 'devsign-core' ), 'value' => $post->post_title ),
							array( 'name' => __( 'Signed up', 'devsign-core' ), 'value' => $post->post_date ),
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
		$items['devsign-newsletter'] = array(
			'eraser_friendly_name' => __( 'Newsletter', 'devsign-core' ),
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
