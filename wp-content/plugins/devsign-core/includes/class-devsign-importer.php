<?php
/**
 * One-click starter content: recreates the current website content.
 *
 * Runs only when an administrator asks for it, never overwrites existing items.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Importer.
 */
class Devsign_Importer {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_post_devsign_import', array( __CLASS__, 'handle' ) );
	}

	/**
	 * Offer the import on the settings screen until it has run.
	 */
	public static function notice() {
		if ( get_option( 'devsign_imported' ) ) {
			return;
		}
		echo '<div class="notice notice-info"><p>' . esc_html__( 'Import the starter content (services, solutions, logos, FAQs, pages and menus)? This also sets the home page, site logo and menus. Existing items with the same address are kept.', 'devsign-core' ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="devsign_import">';
		wp_nonce_field( 'devsign_import' );
		submit_button( __( 'Import starter content', 'devsign-core' ), 'secondary' );
		echo '</form></div>';
	}

	/**
	 * Admin request.
	 */
	public static function handle() {
		check_admin_referer( 'devsign_import' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'devsign-core' ), 403 );
		}
		self::run();
		wp_safe_redirect( admin_url( 'admin.php?page=devsign-settings&saved=1' ) );
		exit;
	}

	/**
	 * Copy a bundled image into the media library once.
	 *
	 * @param string $file  File name in seed/images.
	 * @param string $title Title / alternative text.
	 * @return int Attachment ID or 0.
	 */
	private static function media( $file, $title ) {
		$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_devsign_seed', 'meta_value' => $file ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $found ) {
			return (int) $found[0];
		}
		$source = DEVSIGN_CORE_DIR . 'seed/images/' . $file;
		if ( ! is_readable( $source ) ) {
			return 0;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$tmp = wp_tempnam( $file );
		copy( $source, $tmp );
		$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $title );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			return 0;
		}
		update_post_meta( $id, '_devsign_seed', $file );
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
		return (int) $id;
	}

	/**
	 * Create a post unless one with the same slug exists.
	 *
	 * @param array  $post  Post data.
	 * @param string $image Seed image.
	 * @param array  $meta  Devsign meta.
	 * @return int
	 */
	private static function post( $post, $image = '', $meta = array() ) {
		$slug  = isset( $post['post_name'] ) ? $post['post_name'] : sanitize_title( $post['post_title'] );
		$found = get_posts( array( 'post_type' => $post['post_type'], 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $found ) {
			return (int) $found[0];
		}
		$id = (int) wp_insert_post( wp_slash( $post + array( 'post_status' => 'publish', 'post_name' => $slug ) ) );
		if ( $id && $image ) {
			set_post_thumbnail( $id, self::media( $image, $post['post_title'] ) );
		}
		foreach ( $meta as $key => $value ) {
			update_post_meta( $id, '_devsign_' . $key, wp_slash( $value ) );
		}
		return $id;
	}

	/**
	 * Create a menu and assign it to a theme location that is still free.
	 *
	 * @param string $location Location.
	 * @param string $name     Menu name.
	 * @param array  $items    Items: title => url | post ID | archive post type.
	 */
	private static function menu( $location, $name, $items ) {
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			return;
		}
		$existing = wp_get_nav_menu_object( $name );
		$menu_id  = $existing ? $existing->term_id : wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}
		if ( ! $existing ) {
			foreach ( $items as $title => $target ) {
				$args = array( 'menu-item-title' => $title, 'menu-item-status' => 'publish' );
				if ( is_int( $target ) ) {
					$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => get_post_type( $target ), 'menu-item-object-id' => $target );
				} elseif ( post_type_exists( $target ) ) {
					$args += array( 'menu-item-type' => 'post_type_archive', 'menu-item-object' => $target );
				} else {
					$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => $target );
				}
				wp_update_nav_menu_item( $menu_id, 0, $args );
			}
		}
		$locations[ $location ] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Run the import.
	 */
	public static function run() {
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 180 );
		}
		$content = require DEVSIGN_CORE_DIR . 'seed/content.php';

		foreach ( $content['items'] as $type => $items ) {
			foreach ( array_values( $items ) as $order => $item ) {
				self::post(
					array(
						'post_type'    => $type,
						'post_title'   => $item['title'],
						'post_excerpt' => isset( $item['excerpt'] ) ? $item['excerpt'] : '',
						'post_content' => isset( $item['content'] ) ? $item['content'] : '',
						'menu_order'   => $order + 1,
					),
					isset( $item['image'] ) ? $item['image'] : '',
					isset( $item['meta'] ) ? $item['meta'] : array()
				);
			}
		}

		$pages = array();
		foreach ( $content['pages'] as $slug => $page ) {
			$pages[ $slug ] = self::post( array( 'post_type' => 'page', 'post_title' => $page['title'], 'post_name' => $slug ) );
			if ( ! empty( $page['template'] ) && ! get_page_template_slug( $pages[ $slug ] ) ) {
				update_post_meta( $pages[ $slug ], '_wp_page_template', $page['template'] );
			}
		}
		if ( 'page' !== get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $pages['home'] );
			update_option( 'page_for_posts', $pages['blog'] );
		}

		// Images referenced by settings; only fill what is still empty.
		$options = get_option( 'devsign_options', array() );
		$options = is_array( $options ) ? $options : array();
		foreach ( $content['images'] as $key => $image ) {
			if ( empty( $options[ $key ] ) ) {
				$options[ $key ] = self::media( $image[0], $image[1] );
			}
		}
		update_option( 'devsign_options', $options );
		if ( ! get_theme_mod( 'custom_logo' ) ) {
			set_theme_mod( 'custom_logo', self::media( 'logo.svg', 'Devsign Technologies' ) );
		}

		$main = array(
			'About Us'     => $pages['about-us'],
			'Our Services' => 'ds_service',
			'Academy'      => 'https://devsignacademy.com',
			'Blog'         => $pages['blog'],
			'Career'       => 'ds_job',
			'Contact Us'   => $pages['contact-us'],
		);
		$services = array();
		foreach ( $content['footer_services'] as $label => $title ) {
			$match              = $title ? get_posts( array( 'post_type' => 'ds_service', 'name' => sanitize_title( $title ), 'numberposts' => 1, 'fields' => 'ids' ) ) : array();
			$services[ $label ] = $match ? (int) $match[0] : 'ds_service';
		}
		self::menu( 'primary', 'Primary', $main );
		self::menu( 'footer-1', 'Services', $services );
		self::menu( 'footer-2', 'Company', $main );

		// Legal pages start with a placeholder; the real text has to come from the site owner.
		$legal   = array();
		$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $privacy && get_post( $privacy ) ) {
			$legal['Privacy Policy'] = $privacy;
		}
		foreach ( array( 'terms-of-service' => 'Terms of Service', 'cookie-policy' => 'Cookie Policy' ) as $slug => $title ) {
			$legal[ $title ] = self::post(
				array(
					'post_type'    => 'page',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => "<!-- wp:paragraph -->\n<p>This page is being prepared. Please contact us if you have any questions.</p>\n<!-- /wp:paragraph -->",
				)
			);
		}
		self::menu( 'footer-legal', 'Legal', $legal );

		update_option( 'devsign_imported', time(), false );
		flush_rewrite_rules();
	}
}
