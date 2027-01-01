<?php
/**
 * Popups: which ones a page gets, the preview, the list in the dashboard, and the move of the first popup out of the
 * Site Settings. The theme prints them (template-parts/popups.php).
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Announcements in front of a page.
 */
class Devsign_Popups {

	const TYPE    = 'ds_popup';
	const PREVIEW = 'popup_preview';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'move_first' ), 20 );
		add_filter( 'manage_' . self::TYPE . '_posts_columns', array( __CLASS__, 'columns' ), 20 );
		add_action( 'manage_' . self::TYPE . '_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_filter( 'post_row_actions', array( __CLASS__, 'row_actions' ), 10, 2 );
		add_action( 'post_submitbox_misc_actions', array( __CLASS__, 'preview_button' ) );
	}

	/**
	 * Popups for the page that is being shown, in the order of the list.
	 *
	 * @return WP_Post[]
	 */
	public static function current() {
		$preview = self::previewed();
		if ( $preview ) {
			return array( $preview );
		}
		if ( ! devsign_option( 'popup_show' ) || is_404() ) {
			return array();
		}
		return array_values( array_filter( devsign_items( self::TYPE ), static fn( $popup ) => self::has_content( $popup ) && ! self::ended( $popup->ID ) && self::belongs_here( $popup->ID ) ) );
	}

	/**
	 * The popup an editor wants to see, also when it is a draft.
	 *
	 * @return WP_Post|null
	 */
	public static function previewed() {
		$id = isset( $_GET[ self::PREVIEW ] ) ? absint( $_GET[ self::PREVIEW ] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification -- only shows something, and only to people who may edit it.
		return $id && self::TYPE === get_post_type( $id ) && current_user_can( 'edit_post', $id ) ? get_post( $id ) : null;
	}

	/**
	 * End of the last day, or 0.
	 *
	 * @param int $id Popup.
	 * @return int Timestamp.
	 */
	public static function end( $id ) {
		$until = (string) devsign_meta( 'until', $id );
		$end   = $until ? date_create_immutable( $until . ' 23:59:59', wp_timezone() ) : false;
		return $end ? $end->getTimestamp() : 0;
	}

	/**
	 * Whether the last day has passed.
	 *
	 * @param int $id Popup.
	 */
	private static function ended( $id ) {
		$end = self::end( $id );
		return $end && $end < time();
	}

	/**
	 * Without a picture and a message there is nothing to show.
	 *
	 * @param WP_Post $popup Popup.
	 */
	private static function has_content( $popup ) {
		return has_post_thumbnail( $popup ) || '' !== trim( $popup->post_excerpt );
	}

	/**
	 * Whether a popup is meant for the page that is being shown.
	 *
	 * @param int $id Popup.
	 */
	private static function belongs_here( $id ) {
		$where = devsign_meta( 'where', $id );
		if ( 'all' === $where ) {
			return true;
		}
		if ( 'pages' !== $where ) {
			return is_front_page();
		}
		$here = self::path( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- only compared.
		return in_array( $here, array_map( array( __CLASS__, 'path' ), preg_split( '/\s+/', trim( (string) devsign_meta( 'pages', $id ) ), -1, PREG_SPLIT_NO_EMPTY ) ), true );
	}

	/**
	 * Path of an address, without slashes at its ends, so that all ways to write it are the same.
	 *
	 * @param string $url Address or path.
	 */
	private static function path( $url ) {
		return strtolower( trim( rawurldecode( (string) wp_parse_url( $url, PHP_URL_PATH ) ), '/' ) );
	}

	/**
	 * List in the dashboard.
	 *
	 * @param array $columns Columns.
	 */
	public static function columns( $columns ) {
		$date = isset( $columns['date'] ) ? $columns['date'] : '';
		unset( $columns['date'] );
		$columns['ds_icon']  = __( 'Image', 'devsign-core' );
		$columns['ds_state'] = __( 'On the website', 'devsign-core' );
		$columns['ds_where'] = __( 'Shown on', 'devsign-core' );
		$columns['ds_until'] = __( 'Last day', 'devsign-core' );
		$columns['date']     = $date;
		return $columns;
	}

	/**
	 * Column output.
	 *
	 * @param string $column Column.
	 * @param int    $id     Popup.
	 */
	public static function column( $column, $id ) {
		if ( 'ds_state' === $column ) {
			echo esc_html( self::state( get_post( $id ) ) );
		} elseif ( 'ds_where' === $column ) {
			$options = devsign_meta_schema()[ self::TYPE ]['where']['options'];
			$where   = devsign_meta( 'where', $id );
			echo esc_html( isset( $options[ $where ] ) ? $options[ $where ] : $where );
		} elseif ( 'ds_until' === $column ) {
			$end = self::end( $id );
			echo esc_html( $end ? wp_date( get_option( 'date_format' ), $end ) : __( 'No end', 'devsign-core' ) );
		}
	}

	/**
	 * Whether visitors see a popup, and the reason if they do not.
	 *
	 * @param WP_Post $popup Popup.
	 */
	private static function state( $popup ) {
		if ( 'future' === $popup->post_status ) {
			return __( 'Starts later', 'devsign-core' );
		}
		if ( 'publish' !== $popup->post_status ) {
			return __( 'Off (draft)', 'devsign-core' );
		}
		if ( ! self::has_content( $popup ) ) {
			return __( 'Off: no image and no message', 'devsign-core' );
		}
		if ( self::ended( $popup->ID ) ) {
			return __( 'Ended', 'devsign-core' );
		}
		return devsign_option( 'popup_show' ) ? __( 'Showing now', 'devsign-core' ) : __( 'Off: all popups are turned off in the Site Settings', 'devsign-core' );
	}

	/**
	 * Address that shows one popup to its editor.
	 *
	 * @param int $id Popup.
	 */
	private static function preview_url( $id ) {
		return add_query_arg( self::PREVIEW, $id, home_url( '/' ) );
	}

	/**
	 * "Preview" in the list.
	 *
	 * @param array   $actions Links.
	 * @param WP_Post $post    Item.
	 */
	public static function row_actions( $actions, $post ) {
		if ( self::TYPE === $post->post_type && 'trash' !== $post->post_status && current_user_can( 'edit_post', $post->ID ) ) {
			$actions['ds_preview'] = '<a href="' . esc_url( self::preview_url( $post->ID ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Preview', 'devsign-core' ) . '</a>';
		}
		return $actions;
	}

	/**
	 * "Preview" in the box with the Publish button, once the popup has been saved.
	 *
	 * @param WP_Post $post Item.
	 */
	public static function preview_button( $post ) {
		if ( self::TYPE === $post->post_type && 'auto-draft' !== $post->post_status ) {
			echo '<div class="misc-pub-section"><a class="button" href="' . esc_url( self::preview_url( $post->ID ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Preview popup', 'devsign-core' ) . '</a><p class="description">' . esc_html__( 'Shows what was saved last. Only you can see it.', 'devsign-core' ) . '</p></div>';
		}
	}

	/**
	 * Once: the popup that used to be kept in the Site Settings becomes the first one of the list.
	 */
	public static function move_first() {
		global $wpdb;
		$done = 'devsign_popups_moved';
		if ( get_option( $done ) || wp_installing() ) {
			return;
		}
		// Only one of several simultaneous visits gets to insert this row and does the work.
		if ( 1 !== $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'yes')", $done, gmdate( 'c' ) ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			return;
		}
		wp_cache_delete( 'alloptions', 'options' );
		wp_cache_delete( 'notoptions', 'options' );

		$old   = (array) get_option( 'devsign_options', array() );
		$image = isset( $old['popup_image'] ) ? absint( $old['popup_image'] ) : 0;
		if ( ! $image || ! wp_attachment_is_image( $image ) ) {
			return;
		}
		$title = isset( $old['popup_title'] ) ? trim( $old['popup_title'] ) : '';
		$id    = wp_insert_post(
			wp_slash(
				array(
					'post_type'   => self::TYPE,
					'post_status' => 'publish',
					'post_title'  => '' !== $title ? $title : __( 'Announcement', 'devsign-core' ),
					'menu_order'  => 1,
				)
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			return;
		}
		set_post_thumbnail( $id, $image );
		$defaults = array( 'link' => '', 'button' => 'Register', 'link2' => '', 'button2' => 'Join Now', 'until' => '' );
		foreach ( $defaults as $key => $default ) {
			update_post_meta( $id, '_devsign_' . $key, wp_slash( isset( $old[ 'popup_' . $key ] ) ? $old[ 'popup_' . $key ] : $default ) );
		}
		do_action( 'litespeed_purge_all' );
	}
}
