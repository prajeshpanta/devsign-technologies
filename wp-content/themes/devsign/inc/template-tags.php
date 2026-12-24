<?php
/**
 * Reusable markup helpers.
 *
 * @package Devsign
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pill button with a round icon.
 *
 * @param string $label Label.
 * @param string $url   URL.
 * @param array  $args  class, icon.
 */
function devsign_button( $label, $url, $args = array() ) {
	if ( '' === (string) $label || '' === (string) $url ) {
		return;
	}
	$args = wp_parse_args( $args, array( 'class' => '', 'icon' => 'arrow-up-right' ) );
	printf(
		'<a class="btn %s" href="%s"%s><span>%s</span>%s</a>',
		esc_attr( $args['class'] ),
		esc_url( $url ),
		devsign_link_attrs( $url ), // phpcs:ignore WordPress.Security.EscapeOutput -- static strings.
		esc_html( $label ),
		$args['icon'] ? '<span class="btn__icon">' . devsign_icon( $args['icon'] ) . '</span>' : '' // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/**
 * Open external web links in a new tab.
 *
 * @param string $url URL.
 * @return string
 */
function devsign_link_attrs( $url ) {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	return $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host ? ' target="_blank" rel="noopener"' : '';
}

/**
 * Social icon list.
 *
 * @param array  $items Items: icon, label, url.
 * @param string $class CSS class.
 */
function devsign_social( $items, $class ) {
	if ( ! $items ) {
		return;
	}
	echo '<ul class="social ' . esc_attr( $class ) . '">';
	foreach ( $items as $item ) {
		$icon = devsign_icon( $item['icon'] );
		if ( ! $icon ) {
			continue;
		}
		$url = devsign_url( $item['url'] );
		echo '<li>';
		if ( $url ) {
			printf( '<a href="%s" aria-label="%s" target="_blank" rel="noopener">%s</a>', esc_url( $url ), esc_attr( $item['label'] ), $icon ); // phpcs:ignore WordPress.Security.EscapeOutput
		} else {
			echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Logo attachment: Site Settings first, then the Customizer logo.
 *
 * @return int
 */
function devsign_logo_id() {
	$id = (int) devsign_option( 'header_logo' );
	return $id ? $id : (int) get_theme_mod( 'custom_logo' );
}

/**
 * Is a colour dark enough to need light text?
 *
 * @param string $hex Colour, #rrggbb.
 * @return bool
 */
function devsign_is_dark( $hex ) {
	$hex = ltrim( (string) sanitize_hex_color( $hex ), '#' );
	if ( 6 !== strlen( $hex ) ) {
		return false;
	}
	list( $r, $g, $b ) = array_map( 'hexdec', str_split( $hex, 2 ) );
	return 0.299 * $r + 0.587 * $g + 0.114 * $b < 140;
}

/**
 * Site logo, or the site name when none is set.
 */
function devsign_logo() {
	$width = (int) devsign_option( 'header_logo_width' );
	$id    = (int) devsign_option( 'header_logo' );
	if ( ! $id ) {
		$id = devsign_is_dark( devsign_option( 'header_bg' ) ) ? (int) devsign_option( 'footer_logo' ) : 0;
		$id = $id ? $id : devsign_logo_id();
	}
	$logo  = devsign_image( $id, 'full', array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager', 'class' => 'site-logo', 'style' => 'width:' . ( $width ? $width : 150 ) . 'px' ) );
	printf( '<a class="site-brand" href="%s" rel="home">%s</a>', esc_url( home_url( '/' ) ), $logo ? $logo : esc_html( get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Light logo for dark areas (footer, mobile menu), or the site name when none is set.
 *
 * @param string $class      Image class.
 * @param string $link_class Link class.
 */
function devsign_footer_logo( $class, $link_class = 'site-nav__brand' ) {
	$width = (int) devsign_option( 'footer_logo_width' );
	$logo  = devsign_image( devsign_option( 'footer_logo' ), 'full', array( 'class' => $class, 'alt' => get_bloginfo( 'name' ), 'style' => 'width:' . ( $width ? $width : 210 ) . 'px' ) );
	printf( '<a class="%s" href="%s">%s</a>', esc_attr( $link_class ), esc_url( home_url( '/' ) ), $logo ? $logo : esc_html( get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Logo screen while the website opens. main.js removes it; CSS does so if the script never arrives.
 */
function devsign_loader() {
	if ( ! devsign_option( 'loader_show' ) || is_customize_preview() ) {
		return;
	}
	$logo = devsign_image( devsign_option( 'footer_logo' ), 'full', array( 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high' ) );
	echo '<div class="loader" aria-hidden="true"><div class="loader__logo">' . ( $logo ? $logo : esc_html( get_bloginfo( 'name' ) ) ) . '</div><span class="loader__line"></span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Social links that have an address.
 *
 * @return array
 */
function devsign_footer_social() {
	return array_filter(
		(array) devsign_option( 'footer_social' ),
		static function ( $item ) {
			return ! empty( $item['url'] );
		}
	);
}

/**
 * Footer menu column; the menu name is the heading.
 *
 * @param string $location Menu location.
 */
function devsign_footer_menu( $location ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}
	$name = wp_get_nav_menu_name( $location );
	echo '<nav class="footer-menu footer-menu--' . esc_attr( $location ) . '" aria-label="' . esc_attr( $name ) . '"><h2 class="footer-menu__title">' . esc_html( $name ) . '</h2>';
	wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'depth' => 1, 'menu_class' => 'footer-menu__list' ) );
	echo '</nav>';
}

/**
 * Footer contact lines.
 */
function devsign_footer_contacts() {
	$html = '';
	foreach ( (array) devsign_option( 'footer_contacts' ) as $item ) {
		$text = 'custom' === $item['source'] ? $item['text'] : devsign_option( $item['source'] );
		if ( '' === (string) $text ) {
			continue;
		}
		$url   = devsign_contact_url( $item['source'], $item['url'] );
		$icon  = devsign_icon( $item['icon'] );
		$inner = ( $icon ? '<span class="footer-contacts__icon">' . $icon . '</span>' : '' ) . '<span class="footer-contacts__text">' . esc_html( $text ) . '</span>';
		$html .= '<li>' . ( $url ? '<a href="' . esc_url( $url ) . '"' . devsign_link_attrs( $url ) . '>' . $inner . '</a>' : '<span>' . $inner . '</span>' ) . '</li>';
	}
	echo $html ? '<ul class="footer-contacts">' . $html . '</ul>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
}

/**
 * Location map in the footer.
 */
function devsign_footer_map() {
	$src = devsign_option( 'footer_map_show' ) ? devsign_map_url( devsign_option( 'footer_map' ) ) : '';
	if ( ! $src ) {
		return;
	}
	$title = devsign_option( 'footer_map_title' );
	echo '<div class="footer-map' . ( devsign_option( 'footer_map_gray' ) ? ' footer-map--gray' : '' ) . '">';
	if ( $title ) {
		echo '<h2 class="footer-menu__title">' . esc_html( $title ) . '</h2>';
	}
	printf(
		'<iframe src="%s" title="%s" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>',
		esc_url( $src ),
		esc_attr( $title ? $title : __( 'Map', 'devsign' ) )
	);
}

/**
 * Floating contact buttons and "back to top".
 */
function devsign_floating_buttons() {
	$html = '';
	foreach ( (array) devsign_option( 'float_buttons' ) as $item ) {
		$url  = devsign_contact_url( $item['source'], $item['url'] );
		$icon = devsign_icon( $item['icon'] );
		if ( ! $url || ! $icon ) {
			continue;
		}
		$color = sanitize_hex_color( $item['color'] );
		$html .= sprintf(
			'<a class="float-btn" href="%s"%s%s aria-label="%s">%s</a>',
			esc_url( $url ),
			devsign_link_attrs( $url ),
			$color ? ' style="background-color:' . esc_attr( $color ) . '"' : '',
			esc_attr( $item['label'] ? $item['label'] : $url ),
			$icon
		);
	}
	if ( devsign_option( 'float_top' ) ) {
		$html = '<button class="float-btn float-btn--top" type="button" data-to-top aria-label="' . esc_attr__( 'Back to top', 'devsign' ) . '">' . devsign_icon( 'chevron-up' ) . '</button>' . $html;
	}
	echo $html ? '<div class="floating">' . $html . '</div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
}

/**
 * Eyebrow: the small pill with an icon above a heading.
 *
 * @param string $text  Text.
 * @param string $icon  Icon name.
 * @param string $tag   HTML tag.
 * @param string $class Extra class.
 */
function devsign_eyebrow( $text, $icon = '', $tag = 'p', $class = '' ) {
	if ( '' === (string) $text ) {
		return;
	}
	printf(
		'<%1$s class="%2$s">%3$s<span>%4$s</span></%1$s>',
		tag_escape( $tag ),
		esc_attr( trim( 'eyebrow ' . $class ) ),
		$icon ? devsign_icon( $icon ) : '', // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( $text )
	);
}

/**
 * Section heading: small title, headline and text beside or below it.
 *
 * @param string $key    Settings prefix, e.g. "services" for services_heading.
 * @param bool   $center Centre everything.
 */
function devsign_section_head( $key, $center = false ) {
	$text = devsign_option( $key . '_text' );
	echo '<div class="section-head' . ( $center ? ' section-head--center' : '' ) . '" data-reveal><div>';
	devsign_eyebrow( devsign_option( $key . '_eyebrow' ), devsign_option( $key . '_icon' ) );
	echo '<h2 class="headline">' . devsign_heading( devsign_option( $key . '_heading' ) ) . '</h2></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( $text ) {
		echo '<div class="section-head__text">' . devsign_kses( $text ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
}

/**
 * Questions of which one is open at a time.
 *
 * @param array $items List of question and answer pairs.
 */
function devsign_accordion( $items ) {
	echo '<div class="accordion">';
	foreach ( $items as $i => $item ) {
		printf(
			'<details class="accordion__item" name="faq"%s><summary class="accordion__title"><h3>%s</h3><span class="accordion__icon">%s</span></summary><div class="accordion__content">%s</div></details>',
			$i ? '' : ' open',
			esc_html( $item[0] ),
			devsign_icon( 'chevron-right', '', 2 ), // phpcs:ignore WordPress.Security.EscapeOutput
			wp_kses_post( wpautop( $item[1] ) )
		);
	}
	echo '</div>';
}

/**
 * Page introduction used by all inner pages.
 *
 * @param array $args badge, icon, title, mark, text, parent (label => URL), label, url, class, crumbs, stats (number, suffix, label).
 */
function devsign_page_hero( $args ) {
	$args = wp_parse_args( $args, array( 'badge' => '', 'icon' => '', 'title' => '', 'mark' => '', 'text' => '', 'parent' => array(), 'label' => '', 'url' => '', 'class' => '', 'crumbs' => true, 'stats' => array() ) );
	echo '<header class="page-hero ' . esc_attr( $args['class'] ) . '"><div class="container">';
	if ( $args['crumbs'] ) {
		echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'devsign' ) . '"><ol>';
		foreach ( array( __( 'Home', 'devsign' ) => home_url( '/' ) ) + $args['parent'] as $label => $url ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '<li aria-current="page">' . esc_html( devsign_plain( trim( $args['title'] . ' ' . $args['mark'] ) ) ) . '</li></ol></nav>';
	}
	devsign_eyebrow( $args['badge'], $args['icon'] );
	echo '<h1 class="page-hero__title">' . devsign_heading( $args['title'] ) . ( $args['mark'] ? ' <em>' . esc_html( $args['mark'] ) . '</em>' : '' ) . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( $args['text'] ) {
		echo '<div class="page-hero__text">' . devsign_kses( $args['text'] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	devsign_button( $args['label'], $args['url'], array( 'class' => 'btn--brand' ) );
	if ( $args['stats'] ) {
		echo '<ul class="hero-stats">';
		foreach ( $args['stats'] as $stat ) {
			printf( '<li><strong><span data-count="%1$s">%1$s</span>%2$s</strong><span>%3$s</span></li>', esc_attr( $stat['number'] ), esc_html( $stat['suffix'] ), esc_html( $stat['label'] ) );
		}
		echo '</ul>';
	}
	echo '</div></header>';
}

/**
 * Name of a logo, empty while it still has the placeholder title.
 *
 * @param WP_Post $item Item.
 * @return string
 */
function devsign_logo_name( $item ) {
	return false === strpos( $item->post_title, '(rename me)' ) ? get_the_title( $item ) : '';
}

/**
 * Logo image, or the name when no logo is set.
 *
 * @param WP_Post $item Item.
 * @param string  $alt  Alternative text.
 * @return string
 */
function devsign_logo_image( $item, $alt = '' ) {
	$height = (int) devsign_meta( 'height', $item->ID );
	return has_post_thumbnail( $item )
		? get_the_post_thumbnail( $item, 'medium', array( 'alt' => $alt, 'style' => '--h:' . ( $height ? $height : 44 ) . 'px', 'loading' => 'eager', 'sizes' => '210px' ) )
		: ( $alt ? '<span class="logo-name">' . esc_html( $alt ) . '</span>' : '' );
}

/**
 * Endless moving strip. The list is repeated so that it fills wide screens; copies are hidden from assistive technology.
 *
 * @param WP_Post[] $items  Items.
 * @param callable  $render Returns the markup of one item; the second argument is true for the first, real list.
 * @param string    $class  CSS class.
 */
function devsign_marquee( $items, $render, $class ) {
	if ( ! $items ) {
		return;
	}
	$copies = max( 2, (int) ceil( 20 / count( $items ) ) );
	printf( '<div class="marquee %s" style="--copies:%d;--time:%ds">', esc_attr( $class ), (int) $copies, count( $items ) * 5 );
	echo '<div class="marquee__track">';
	for ( $i = 0; $i < $copies; $i++ ) {
		echo '<ul class="marquee__list"' . ( $i ? ' aria-hidden="true"' : '' ) . '>';
		foreach ( $items as $item ) {
			echo '<li>' . $render( $item, ! $i ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
	}
	echo '</div></div>';
}

/**
 * Pagination.
 */
function devsign_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => devsign_icon( 'arrow-left' ) . '<span class="screen-reader-text">' . __( 'Previous', 'devsign' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . __( 'Next', 'devsign' ) . '</span>' . devsign_icon( 'arrow-right' ),
		)
	);
}
