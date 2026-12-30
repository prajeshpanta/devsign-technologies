<?php
/**
 * Theme supports, menus and assets.
 *
 * @package Devsign
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'devsign', get_theme_file_path( 'languages' ) );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
		add_editor_style( 'assets/css/editor.css' );
		register_nav_menus(
			array(
				'primary'  => __( 'Header', 'devsign' ),
				'footer-1' => __( 'Footer column 1', 'devsign' ),
				'footer-2' => __( 'Footer column 2', 'devsign' ),
				'footer-3' => __( 'Footer column 3 (optional)', 'devsign' ),
				'footer-legal' => __( 'Footer bottom links', 'devsign' ),
			)
		);
		$GLOBALS['content_width'] = 860;
	}
);

/**
 * Version string that changes whenever the file does.
 *
 * @param string $file Path relative to the theme.
 * @return string
 */
function devsign_asset_version( $file ) {
	$path = get_theme_file_path( $file );
	return DEVSIGN_THEME_VERSION . '.' . ( file_exists( $path ) ? filemtime( $path ) : 0 );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		$defer = array( 'in_footer' => true, 'strategy' => 'defer' );
		wp_enqueue_style( 'devsign', get_theme_file_uri( 'assets/css/main.css' ), array(), devsign_asset_version( 'assets/css/main.css' ) );
		wp_add_inline_style( 'devsign', devsign_color_css() );

		wp_enqueue_script( 'devsign', get_theme_file_uri( 'assets/js/main.js' ), array(), devsign_asset_version( 'assets/js/main.js' ), $defer );
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * Brand colours from Site Settings as CSS variables.
 *
 * @return string
 */
function devsign_color_css() {
	$css = '';
	$colors = array(
		'primary'     => 'color_primary',
		'accent'      => 'color_accent',
		'green'       => 'color_green',
		'eyebrow'     => 'color_eyebrow',
		'tagline'     => 'hero_tagline_color',
		'word-from'   => 'hero_word_from',
		'word-to'     => 'hero_word_to',
		'dark'        => 'color_dark',
		'header-bg'   => 'header_bg',
		'header-text' => 'header_text',
		'header-hover' => 'header_hover',
		'button'      => 'button_color',
		'cta'         => 'cta_bg',
		'footer'      => 'footer_bg',
		'footer-glow' => 'footer_glow',
	);
	foreach ( $colors as $name => $key ) {
		$value = sanitize_hex_color( devsign_option( $key ) );
		if ( $value ) {
			$css .= '--' . $name . ':' . $value . ';';
		}
	}
	return ':root{' . $css . '}';
}

add_action(
	'wp_head',
	static function () {
		foreach ( array( 'urbanist', 'figtree' ) as $font ) {
			echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( "assets/fonts/{$font}-latin-wght-normal.woff2" ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
		echo "<script>document.documentElement.classList.add('js')</script>\n";
	},
	2
);

/**
 * Highlight the right menu item: core marks the blog page as parent of every
 * post type, and does not mark an archive as parent of its single pages.
 */
add_filter(
	'nav_menu_css_class',
	static function ( $classes, $item ) {
		if ( (int) get_option( 'page_for_posts' ) === (int) $item->object_id && 'page' === $item->object && ! is_home() && ! is_singular( 'post' ) && ! is_category() && ! is_tag() && ! is_author() && ! is_date() ) {
			$classes = array_diff( $classes, array( 'current_page_parent' ) );
		}
		if ( 'post_type_archive' === $item->type && is_singular( $item->object ) ) {
			$classes[] = 'current-menu-ancestor';
		}
		return $classes;
	},
	10,
	2
);

/**
 * Menu links to pages that are not published yet would be dead ends; they appear on publishing.
 */
add_filter(
	'wp_nav_menu_objects',
	static function ( $items ) {
		return array_filter(
			$items,
			static function ( $item ) {
				return 'post_type' !== $item->type || 'publish' === get_post_status( $item->object_id );
			}
		);
	}
);

/**
 * List the services under the Services item of the header menu, unless the menu already has its own sub-items there.
 */
add_filter(
	'wp_nav_menu_objects',
	static function ( $items, $args ) {
		if ( 'primary' !== $args->theme_location || ! devsign_option( 'header_services' ) ) {
			return $items;
		}
		$parents = wp_list_pluck( $items, 'menu_item_parent' );
		foreach ( $items as $item ) {
			if ( 'post_type_archive' !== $item->type || 'ds_service' !== $item->object || in_array( (string) $item->ID, array_map( 'strval', $parents ), true ) ) {
				continue;
			}
			$item->classes[] = 'menu-item-has-children';
			$item->classes[] = 'has-services';
			if ( devsign_option( 'header_services_title' ) || devsign_option( 'header_services_text' ) ) {
				$items[] = (object) array(
					'ID'               => 9000000,
					'db_id'            => 9000000,
					'menu_item_parent' => (string) $item->ID,
					'object_id'        => 0,
					'object'           => 'devsign_intro',
					'type'             => 'custom',
					'title'            => devsign_option( 'header_services_title' ),
					'url'              => $item->url,
					'target'           => '',
					'attr_title'       => '',
					'description'      => '',
					'xfn'              => '',
					'classes'          => array( 'nav-intro' ),
					'current'          => false,
					'menu_order'       => 999,
				);
			}
			foreach ( devsign_items( 'ds_service' ) as $i => $service ) {
				$current = get_queried_object_id() === $service->ID && is_singular( 'ds_service' );
				$items[] = (object) array(
					'ID'               => 9000000 + $service->ID,
					'db_id'            => 9000000 + $service->ID,
					'menu_item_parent' => (string) $item->ID,
					'object_id'        => $service->ID,
					'object'           => 'ds_service',
					'type'             => 'post_type',
					'title'            => get_the_title( $service ),
					'url'              => get_permalink( $service ),
					'target'           => '',
					'attr_title'       => '',
					'description'      => '',
					'xfn'              => '',
					'classes'          => $current ? array( 'menu-item', 'current-menu-item' ) : array( 'menu-item' ),
					'current'          => $current,
					'menu_order'       => 1000 + $i,
				);
			}
		}
		return $items;
	},
	20,
	2
);

// Introduction beside the services in the header menu.
add_filter(
	'walker_nav_menu_start_el',
	static function ( $html, $item ) {
		if ( 'devsign_intro' !== $item->object ) {
			return $html;
		}
		$title = devsign_option( 'header_services_title' );
		$text  = devsign_option( 'header_services_text' );
		$label = devsign_option( 'header_services_label' );
		return ( $title ? '<p class="nav-intro__title">' . esc_html( $title ) . '</p>' : '' )
			. ( $text ? '<p class="nav-intro__text">' . devsign_kses( $text ) . '</p>' : '' )
			. ( $label ? '<a class="nav-intro__link" href="' . esc_url( $item->url ) . '">' . esc_html( $label ) . devsign_icon( 'arrow-right' ) . '</a>' : '' );
	},
	10,
	2
);

// Icon, name and short text of each service in the header menu.
add_filter(
	'nav_menu_item_title',
	static function ( $title, $item ) {
		if ( $item->ID <= 9000000 || 'ds_service' !== $item->object ) {
			return $title;
		}
		$service = get_post( $item->object_id );
		$icons   = array(
			'software' => 'line-monitor-code',
			'mobile'   => 'line-smartphone',
			'design'   => 'line-pen-tool',
			'ai'       => 'line-brain-circuit',
			'shop'     => 'line-shopping-cart',
			'cms'      => 'line-code-xml',
			'web'      => 'line-layout-template',
			'security' => 'line-shield-check',
			'cloud'    => 'line-cloud',
			'brand'    => 'line-palette',
			'email'    => 'mail-outline',
			'marketing' => 'line-megaphone',
		);
		$art     = devsign_meta( 'art', $service->ID );
		$icon    = devsign_meta( 'menu_icon', $service->ID );
		$icon    = $icon ? $icon : ( isset( $icons[ $art ] ) ? $icons[ $art ] : '' );
		$text    = devsign_meta( 'menu_text', $service->ID );
		$text    = $text ? $text : wp_strip_all_tags( $service->post_excerpt );
		return ( $icon ? '<span class="nav-icon">' . devsign_icon( $icon ) . '</span>' : devsign_post_icon( $service->ID, 'media-icon nav-icon' ) )
			. '<span class="nav-copy"><span class="nav-name">' . $title . '</span>'
			. ( trim( $text ) ? '<span class="nav-text">' . esc_html( $text ) . '</span>' : '' ) . '</span>';
	},
	10,
	2
);

/**
 * Devsign mark in the browser tab, until a site icon is chosen under Settings → General.
 */
$devsign_tab_icon = static function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_theme_file_uri( 'assets/img/icon.svg' ) ) . '">' . "\n";
	}
};
add_action( 'wp_head', $devsign_tab_icon );
add_action( 'admin_head', $devsign_tab_icon );
add_action( 'login_head', $devsign_tab_icon );

// Emoji scripts are not used by the design.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// main.js fetches pages ahead itself; WordPress's own prefetching would request them twice.
add_filter( 'wp_speculation_rules_configuration', '__return_null' );
