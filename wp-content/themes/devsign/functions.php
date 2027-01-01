<?php
/**
 * Devsign theme.
 *
 * @package Devsign
 */

defined( 'ABSPATH' ) || exit;

define( 'DEVSIGN_THEME_VERSION', '2.19.0' );

/**
 * The theme needs the Devsign Core plugin. Without it visitors get a short
 * notice instead of a fatal error and administrators are told what to do.
 */
if ( ! function_exists( 'devsign_option' ) ) {
	add_action(
		'admin_notices',
		static function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'The Devsign theme requires the "Devsign Core" plugin. Please activate it.', 'devsign' ) . '</p></div>';
		}
	);
	add_action(
		'template_redirect',
		static function () {
			wp_die( esc_html__( 'This website is being set up. Please check back shortly.', 'devsign' ), '', array( 'response' => 503 ) );
		}
	);
	return;
}

require get_theme_file_path( 'inc/setup.php' );
require get_theme_file_path( 'inc/template-tags.php' );
require get_theme_file_path( 'inc/art.php' );
require get_theme_file_path( 'inc/industries.php' );
require get_theme_file_path( 'inc/seo.php' );
