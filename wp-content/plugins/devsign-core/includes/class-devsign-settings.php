<?php
/**
 * Site settings screen.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings.
 */
class Devsign_Settings {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_devsign_save_settings', array( __CLASS__, 'save' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( DEVSIGN_CORE_FILE ), array( __CLASS__, 'action_link' ) );
	}

	/**
	 * Admin menu.
	 */
	public static function menu() {
		add_menu_page( __( 'Site Settings', 'devsign-core' ), __( 'Site Settings', 'devsign-core' ), 'manage_options', 'devsign-settings', array( __CLASS__, 'page' ), 'dashicons-admin-customizer', 25 );
	}

	/**
	 * Link from the plugins screen.
	 *
	 * @param array $links Links.
	 */
	public static function action_link( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=devsign-settings' ) ) . '">' . esc_html__( 'Settings', 'devsign-core' ) . '</a>' );
		return $links;
	}

	/**
	 * Current tab.
	 *
	 * @param string $tab Requested tab.
	 */
	private static function tab( $tab ) {
		$schema = devsign_settings_schema();
		return isset( $schema[ $tab ] ) ? $tab : 'general';
	}

	/**
	 * Render the screen.
	 */
	public static function page() {
		// phpcs:disable WordPress.Security.NonceVerification -- read-only navigation.
		$tab   = self::tab( isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'general' );
		$saved = isset( $_GET['saved'] );
		// phpcs:enable
		$schema = devsign_settings_schema();
		echo '<div class="wrap ds-settings"><h1>' . esc_html__( 'Site Settings', 'devsign-core' ) . '</h1>';
		if ( $saved ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved.', 'devsign-core' ) . '</p></div>';
		}
		Devsign_Importer::notice();
		echo '<nav class="nav-tab-wrapper">';
		foreach ( $schema as $key => $def ) {
			printf(
				'<a class="nav-tab%s" href="%s">%s</a>',
				$key === $tab ? ' nav-tab-active' : '',
				esc_url( admin_url( 'admin.php?page=devsign-settings&tab=' . $key ) ),
				esc_html( $def['label'] )
			);
		}
		echo '</nav><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="devsign_save_settings"><input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';
		wp_nonce_field( 'devsign_settings' );
		if ( ! empty( $schema[ $tab ]['menus'] ) ) {
			self::menus( $tab );
		}
		foreach ( $schema[ $tab ]['fields'] as $key => $field ) {
			Devsign_Fields::row( 'devsign[' . $key . ']', $field, devsign_option( $key ) );
		}
		submit_button();
		echo '</form></div>';
	}

	/**
	 * Direct links to the menus shown in the header or footer.
	 *
	 * @param string $tab Current tab.
	 */
	private static function menus( $tab ) {
		$assigned = get_nav_menu_locations();
		echo '<div class="ds-field"><span class="ds-field__label">' . esc_html__( 'Link menus', 'devsign-core' ) . '</span><div class="ds-field__control"><ul class="ds-menus">';
		foreach ( get_registered_nav_menus() as $location => $label ) {
			if ( ( 'header' === $tab ) !== ( 'primary' === $location ) ) {
				continue;
			}
			$menu = empty( $assigned[ $location ] ) ? false : wp_get_nav_menu_object( $assigned[ $location ] );
			printf(
				'<li><span>%s</span> <a class="button" href="%s">%s</a></li>',
				esc_html( $label ),
				esc_url( $menu ? admin_url( 'nav-menus.php?action=edit&menu=' . $menu->term_id ) : admin_url( 'nav-menus.php?action=locations' ) ),
				/* translators: %s: menu name. */
				esc_html( $menu ? sprintf( __( 'Edit “%s”', 'devsign-core' ), $menu->name ) : __( 'Choose a menu', 'devsign-core' ) )
			);
		}
		echo '</ul>';
		if ( 'footer' === $tab ) {
			echo '<p class="description">' . esc_html__( 'The menu name is the column heading. Columns without a menu are not shown.', 'devsign-core' ) . '</p>';
		}
		echo '</div></div>';
	}

	/**
	 * Save one tab. Other tabs are left untouched.
	 */
	public static function save() {
		check_admin_referer( 'devsign_settings' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'devsign-core' ), 403 );
		}
		$tab     = self::tab( isset( $_POST['tab'] ) ? sanitize_key( $_POST['tab'] ) : '' );
		$data    = isset( $_POST['devsign'] ) ? (array) wp_unslash( $_POST['devsign'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised per field.
		$options = get_option( 'devsign_options', array() );
		$options = is_array( $options ) ? $options : array();
		foreach ( devsign_settings_schema()[ $tab ]['fields'] as $key => $field ) {
			// A missing key means the form was truncated (max_input_vars); keep the old value.
			if ( array_key_exists( $key, $data ) ) {
				$options[ $key ] = Devsign_Fields::sanitize( $field, $data[ $key ] );
			}
		}
		update_option( 'devsign_options', $options );
		do_action( 'litespeed_purge_all' ); // Saved pages contain these settings.
		wp_safe_redirect( admin_url( 'admin.php?page=devsign-settings&saved=1&tab=' . $tab ) );
		exit;
	}
}
