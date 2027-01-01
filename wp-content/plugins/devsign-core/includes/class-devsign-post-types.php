<?php
/**
 * Post types, meta boxes and drag-and-drop ordering.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Content types.
 */
class Devsign_Post_Types {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save' ), 10, 2 );
		add_action( 'wp_after_insert_post', array( __CLASS__, 'refresh' ), 10, 4 );
		add_action( 'pre_get_posts', array( __CLASS__, 'order' ) );
		add_action( 'wp_ajax_devsign_order', array( __CLASS__, 'ajax_order' ) );
		add_filter( 'wp_insert_post_data', array( __CLASS__, 'append_new' ), 10, 2 );
		foreach ( array_keys( devsign_post_types() ) as $type ) {
			add_filter( "manage_{$type}_posts_columns", array( __CLASS__, 'columns' ) );
			add_action( "manage_{$type}_posts_custom_column", array( __CLASS__, 'column' ), 10, 2 );
		}
	}

	/**
	 * Register all post types.
	 */
	public static function register() {
		$position = 26;
		foreach ( devsign_post_types() as $type => $def ) {
			$public = ! empty( $def['public'] );
			register_post_type(
				$type,
				array(
					'labels'              => array(
						'name'          => $def['many'],
						'singular_name' => $def['one'],
						/* translators: %s: item name. */
						'add_new_item'  => sprintf( __( 'Add %s', 'devsign-core' ), $def['one'] ),
						/* translators: %s: item name. */
						'edit_item'     => sprintf( __( 'Edit %s', 'devsign-core' ), $def['one'] ),
						/* translators: %s: item name. */
						'search_items'  => sprintf( __( 'Search %s', 'devsign-core' ), $def['many'] ),
						'not_found'     => __( 'Nothing here yet.', 'devsign-core' ),
						'all_items'     => $def['many'],
					),
					'public'              => $public,
					'publicly_queryable'  => $public,
					'exclude_from_search' => ! $public,
					'show_ui'             => true,
					'show_in_nav_menus'   => $public,
					// The block editor hides the fields in a closed bar, so types that live from their fields use the classic one.
					'show_in_rest'        => $public && empty( $def['classic'] ),
					'menu_icon'           => $def['icon'],
					'menu_position'       => $position++,
					'supports'            => $def['supports'],
					'has_archive'         => $public ? $def['slug'] : false,
					'rewrite'             => $public ? array( 'slug' => $def['slug'], 'with_front' => false ) : false,
				)
			);
		}
	}

	/**
	 * Register meta boxes.
	 *
	 * @param string $post_type Post type.
	 */
	public static function meta_boxes( $post_type ) {
		$types = devsign_post_types();
		if ( isset( $types[ $post_type ] ) ) {
			add_meta_box( 'devsign-details', __( 'Display options', 'devsign-core' ), array( __CLASS__, 'render' ), $post_type, 'normal', 'high' );
		}
	}

	/**
	 * Render the meta box.
	 *
	 * @param WP_Post $post Post.
	 */
	public static function render( $post ) {
		$schema = devsign_meta_schema();
		wp_nonce_field( 'devsign_meta', 'devsign_meta_nonce' );
		echo '<p class="ds-hint">' . esc_html( devsign_post_types()[ $post->post_type ]['hint'] ) . '</p>';
		foreach ( isset( $schema[ $post->post_type ] ) ? $schema[ $post->post_type ] : array() as $key => $field ) {
			if ( 'menu_icon' === $key || 'card_icon' === $key ) {
				$field['auto'] = self::shown_icon( $post ); // Shown while nothing is chosen.
			}
			Devsign_Fields::row( 'devsign_meta[' . $key . ']', $field, devsign_meta( $key, $post->ID ) );
		}
	}

	/**
	 * Save meta box fields.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post.
	 */
	public static function save( $post_id, $post ) {
		$schema = devsign_meta_schema();
		if ( empty( $schema[ $post->post_type ] )
			|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			|| wp_is_post_revision( $post_id )
			|| ! isset( $_POST['devsign_meta_nonce'], $_POST['devsign_meta'] )
			|| ! wp_verify_nonce( sanitize_key( $_POST['devsign_meta_nonce'] ), 'devsign_meta' )
			|| ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$data = (array) wp_unslash( $_POST['devsign_meta'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised per field below.
		foreach ( $schema[ $post->post_type ] as $key => $field ) {
			$value = Devsign_Fields::sanitize( $field, isset( $data[ $key ] ) ? $data[ $key ] : '' );
			update_post_meta( $post_id, '_devsign_' . $key, wp_slash( $value ) );
		}
	}

	/**
	 * Clear saved pages after a visible item changes. Items appear on other pages (team members on About us),
	 * and LiteSpeed Cache only clears the address of the item itself.
	 *
	 * @param int          $post_id Post ID.
	 * @param WP_Post      $post    Post.
	 * @param bool         $update  Whether an existing post was updated.
	 * @param WP_Post|null $before  Post before the update.
	 */
	public static function refresh( $post_id, $post, $update, $before ) {
		if ( isset( devsign_post_types()[ $post->post_type ] ) && ( 'publish' === $post->post_status || ( $before && 'publish' === $before->post_status ) ) ) {
			do_action( 'litespeed_purge_all' );
		}
	}

	/**
	 * Add new items at the end of the list instead of the top.
	 *
	 * @param array $data    Post data.
	 * @param array $postarr Raw data.
	 */
	public static function append_new( $data, $postarr ) {
		if ( isset( devsign_post_types()[ $data['post_type'] ] ) && empty( $postarr['ID'] ) && empty( $data['menu_order'] ) ) {
			global $wpdb;
			$data['menu_order'] = 1 + (int) $wpdb->get_var( $wpdb->prepare( "SELECT MAX(menu_order) FROM {$wpdb->posts} WHERE post_type = %s", $data['post_type'] ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		return $data;
	}

	/**
	 * Order lists by menu order; hide closed and expired jobs on the front end.
	 *
	 * @param WP_Query $query Query.
	 */
	public static function order( $query ) {
		$type = $query->get( 'post_type' );
		if ( ! $query->is_main_query() || ! is_string( $type ) || ! isset( devsign_post_types()[ $type ] ) || $query->is_singular() ) {
			return;
		}
		if ( ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
		}
		if ( is_admin() ) {
			return;
		}
		$query->set( 'posts_per_page', -1 );
		if ( 'ds_job' === $type ) {
			$query->set(
				'meta_query',
				array(
					array(
						'relation' => 'OR',
						array( 'key' => '_devsign_deadline', 'compare' => 'NOT EXISTS' ),
						array( 'key' => '_devsign_deadline', 'value' => '' ),
						array( 'key' => '_devsign_deadline', 'value' => current_time( 'Y-m-d' ), 'compare' => '>=', 'type' => 'DATE' ),
					),
					array(
						'relation' => 'OR',
						array( 'key' => '_devsign_vacancy', 'compare' => 'NOT EXISTS' ),
						array( 'key' => '_devsign_vacancy', 'value' => 'closed', 'compare' => '!=' ),
					),
				)
			);
		}
	}

	/**
	 * Persist drag-and-drop order.
	 */
	public static function ajax_order() {
		check_ajax_referer( 'devsign_order', 'nonce' );
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_send_json_error( null, 403 );
		}
		$ids   = isset( $_POST['ids'] ) ? array_filter( array_map( 'absint', (array) $_POST['ids'] ) ) : array();
		$start = isset( $_POST['start'] ) ? absint( $_POST['start'] ) : 0;
		foreach ( array_values( $ids ) as $i => $id ) {
			if ( isset( devsign_post_types()[ get_post_type( $id ) ] ) && current_user_can( 'edit_post', $id ) ) {
				global $wpdb;
				$wpdb->update( $wpdb->posts, array( 'menu_order' => $start + $i + 1 ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $id );
			}
		}
		do_action( 'litespeed_purge_all' ); // Saved pages show the old order.
		wp_send_json_success();
	}

	/**
	 * Admin list columns.
	 *
	 * @param array $columns Columns.
	 */
	public static function columns( $columns ) {
		$cb = isset( $columns['cb'] ) ? $columns['cb'] : '';
		unset( $columns['cb'] );
		return array(
			'cb'        => $cb,
			'ds_handle' => '<span class="screen-reader-text">' . esc_html__( 'Order', 'devsign-core' ) . '</span>',
			'ds_icon'   => __( 'Icon', 'devsign-core' ),
		) + $columns;
	}

	/**
	 * The library icon the website shows for a service or an industry. The theme chooses it.
	 *
	 * @param WP_Post $post Item.
	 * @return string Icon name, empty when the item shows its picture.
	 */
	private static function shown_icon( $post ) {
		if ( 'ds_service' === $post->post_type && function_exists( 'devsign_service_icon' ) ) {
			return (string) devsign_service_icon( $post->ID );
		}
		if ( 'ds_industry' === $post->post_type && function_exists( 'devsign_industry_icon' ) ) {
			return (string) devsign_industry_icon( $post );
		}
		return '';
	}

	/**
	 * Column output.
	 *
	 * @param string $column Column.
	 * @param int    $id     Post ID.
	 */
	public static function column( $column, $id ) {
		if ( 'ds_handle' === $column ) {
			echo '<span class="dashicons dashicons-menu ds-drag" title="' . esc_attr__( 'Drag to reorder', 'devsign-core' ) . '"></span>';
		} elseif ( 'ds_icon' === $column ) {
			$icon = self::shown_icon( get_post( $id ) );
			echo $icon ? '<span class="ds-thumb">' . devsign_icon( $icon ) . '</span>' : devsign_post_icon( $id, 'ds-thumb' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper.
		}
	}
}
