<?php
/**
 * Lets Rank Math read the complete page while a page or service is edited.
 * Their text is in settings and custom fields, so the editor alone looks almost empty to its analysis.
 *
 * @package Devsign_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rank Math integration.
 */
class Devsign_SEO {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ), 99 );
	}

	/**
	 * Load the script on the edit screens of published pages and services.
	 *
	 * @param string $hook Admin page.
	 */
	public static function enqueue( $hook ) {
		$post = get_post();
		if ( 'post.php' !== $hook || ! defined( 'RANK_MATH_VERSION' ) || ! $post || 'publish' !== $post->post_status || ! in_array( $post->post_type, array( 'page', 'ds_service' ), true ) ) {
			return;
		}
		wp_enqueue_script( 'devsign-seo', DEVSIGN_CORE_URL . 'assets/seo.js', array( 'wp-hooks', 'rank-math-analyzer' ), DEVSIGN_CORE_VERSION, true );
		wp_localize_script( 'devsign-seo', 'devsignSeo', array( 'url' => get_permalink( $post ) ) );
	}
}
