<?php
/**
 * Link previews without personal names, and the complete page text for Rank Math.
 * The text of pages and services is in settings and custom fields, so the editor alone looks almost empty to its analysis.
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
		add_filter( 'oembed_response_data', array( __CLASS__, 'preview_data' ), 20 );
		add_filter( 'rank_math/opengraph/slack_enhanced_data', array( __CLASS__, 'preview_labels' ) );
		add_filter( 'rank_math/frontend/title', array( __CLASS__, 'industries_title' ) );
		add_filter( 'rank_math/frontend/description', array( __CLASS__, 'industries_text' ) );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'industries_title' ), 5 );
	}

	/**
	 * Page title of the Industries page from Site Settings.
	 *
	 * @param string $title Title.
	 * @return string
	 */
	public static function industries_title( $title ) {
		$own = is_post_type_archive( 'ds_industry' ) ? devsign_option( 'industries_meta_title' ) : '';
		return $own ? $own : $title;
	}

	/**
	 * Description of the Industries page from Site Settings.
	 *
	 * @param string $text Description.
	 * @return string
	 */
	public static function industries_text( $text ) {
		$own = is_post_type_archive( 'ds_industry' ) ? devsign_option( 'industries_meta_text' ) : '';
		return $own ? $own : $text;
	}

	/**
	 * Chat apps print the author of a shared page above its title. Show the company only.
	 *
	 * @param array $data Data for the link preview.
	 * @return array
	 */
	public static function preview_data( $data ) {
		unset( $data['author_name'], $data['author_url'] );
		return $data;
	}

	/**
	 * Remove the "Written by" line Rank Math adds for link previews.
	 *
	 * @param array $data Label and value pairs.
	 * @return array
	 */
	public static function preview_labels( $data ) {
		unset( $data[ __( 'Written by', 'seo-by-rank-math' ) ] ); // phpcs:ignore WordPress.WP.I18n.TextDomainMismatch
		return is_singular( 'post' ) ? $data : array();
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
