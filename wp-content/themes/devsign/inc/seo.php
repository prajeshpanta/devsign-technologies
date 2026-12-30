<?php
/**
 * Basic meta description, Open Graph and structured data.
 * Steps aside when a dedicated SEO plugin is active.
 *
 * @package Devsign
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	static function () {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || is_404() || is_search() ) {
			return;
		}
		$description = '';
		if ( is_front_page() ) {
			$description = devsign_option( 'about_heading' );
		} elseif ( is_page_template( 'page-templates/contact.php' ) ) {
			$description = devsign_option( 'contact_text' );
		} elseif ( is_page_template( 'page-templates/about.php' ) ) {
			$description = devsign_option( 'about_text' );
		} elseif ( is_singular() ) {
			$description = get_the_excerpt( get_queried_object_id() );
		} elseif ( is_post_type_archive( 'ds_service' ) ) {
			$description = devsign_option( 'services_text' );
		} elseif ( is_post_type_archive( 'ds_industry' ) ) {
			$description = devsign_option( 'industries_meta_text' );
		} elseif ( is_post_type_archive( 'ds_project' ) ) {
			$description = devsign_option( 'work_text' );
		} elseif ( is_post_type_archive( 'ds_job' ) ) {
			$description = devsign_option( 'careers_text' );
		} elseif ( is_home() && ! is_front_page() ) {
			$description = devsign_option( 'blog_text' );
		}
		$description = devsign_plain( $description );
		if ( $description ) {
			$description = wp_html_excerpt( $description, 160, '…' );
			echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
			echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
		}
		echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
		if ( is_singular( 'post' ) && has_post_thumbnail() ) {
			echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '">' . "\n";
		}
		if ( is_front_page() ) {
			$data = array(
				'@context'  => 'https://schema.org',
				'@type'     => 'Organization',
				'name'      => get_bloginfo( 'name' ),
				'url'       => home_url( '/' ),
				'logo'      => wp_get_attachment_url( devsign_logo_id() ),
				'email'     => devsign_option( 'email' ),
				'telephone' => devsign_option( 'phone' ),
				'sameAs'    => array_values( array_filter( wp_list_pluck( (array) devsign_option( 'footer_social' ), 'url' ) ) ),
			);
			echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $data ), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . "</script>\n";
		}
	},
	5
);
