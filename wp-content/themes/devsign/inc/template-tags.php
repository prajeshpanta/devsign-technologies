<?php
/**
 * Reusable markup helpers.
 *
 * @package Devsign
 */

defined( 'ABSPATH' ) || exit;

/**
 * Button.
 *
 * @param string $label Label.
 * @param string $url   URL.
 * @param array  $args  class, icon.
 */
function devsign_button( $label, $url, $args = array() ) {
	if ( '' === (string) $label || '' === (string) $url ) {
		return;
	}
	$args = wp_parse_args( $args, array( 'class' => '', 'icon' => '', 'quote' => null ) );
	printf(
		'<a class="btn %s" href="%s"%s%s><span>%s</span>%s</a>',
		esc_attr( $args['class'] ),
		esc_url( $url ),
		devsign_link_attrs( $url ), // phpcs:ignore WordPress.Security.EscapeOutput -- static strings.
		null !== $args['quote'] && devsign_option( 'request_show' ) ? ' data-quote-open="' . esc_attr( $args['quote'] ) . '" aria-haspopup="dialog"' : '',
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
	$logo = devsign_image( devsign_option( 'footer_logo' ), 'full', array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager', 'fetchpriority' => 'high' ) );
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
 * Footer column with the first entries of a type; the heading leads to the overview of all.
 *
 * @param string $type  Post type.
 * @param string $title Heading; empty hides the column.
 */
function devsign_footer_items( $type, $title ) {
	$count = absint( devsign_option( 'footer_count' ) );
	$items = $title ? devsign_items( $type, $count ? $count : -1 ) : array();
	if ( ! $items ) {
		return;
	}
	$url = get_post_type_archive_link( $type );
	echo '<nav class="footer-menu footer-menu--' . esc_attr( $type ) . '" aria-label="' . esc_attr( $title ) . '"><h2 class="footer-menu__title">' . ( $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a>' : esc_html( $title ) ) . '</h2><ul class="footer-menu__list">';
	foreach ( $items as $item ) {
		echo '<li><a href="' . esc_url( get_permalink( $item ) ) . '">' . esc_html( html_entity_decode( get_the_title( $item ), ENT_QUOTES, 'UTF-8' ) ) . '</a></li>';
	}
	echo '</ul></nav>';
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
		$inner = ( $icon ? '<span class="footer-contacts__icon">' . $icon . '</span>' : '' ) . '<span class="footer-contacts__text"><strong>' . str_replace( '@', '@<wbr>', esc_html( $text ) ) . '</strong>' . ( empty( $item['note'] ) ? '' : '<small>' . esc_html( $item['note'] ) . '</small>' ) . '</span>';
		$html .= '<li>' . ( $url ? '<a href="' . esc_url( $url ) . '"' . devsign_link_attrs( $url ) . '>' . $inner . '</a>' : '<span>' . $inner . '</span>' ) . '</li>';
	}
	echo $html ? '<ul class="footer-contacts">' . $html . '</ul>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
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
 * Small line of text above a heading.
 *
 * @param string $text Text.
 */
function devsign_eyebrow( $text ) {
	echo '' === (string) $text ? '' : '<p class="eyebrow">' . esc_html( $text ) . '</p>';
}

/**
 * Small title in a rounded label with an icon.
 *
 * @param string $text Text.
 * @param string $icon Icon name.
 * @param string $url  Optional link.
 */
function devsign_label( $text, $icon, $url = '' ) {
	if ( '' === (string) $text ) {
		return;
	}
	$inner = devsign_icon( $icon ) . '<span>' . esc_html( $text ) . '</span>';
	echo $url ? '<a class="label" href="' . esc_url( $url ) . '">' . $inner . '</a>' : '<p class="label">' . $inner . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Small title of a section, when these are switched on in Site Settings.
 *
 * @param string $key Settings prefix.
 */
function devsign_section_eyebrow( $key ) {
	if ( devsign_option( 'eyebrows_show' ) ) {
		devsign_eyebrow( devsign_option( $key . '_eyebrow' ) );
	}
}

/**
 * Section heading: small title, headline and text beside or below it.
 *
 * @param string $key    Settings prefix, e.g. "services" for services_heading.
 * @param bool   $center Centre everything.
 * @param bool   $label  Always show the small title, in its rounded label.
 */
function devsign_section_head( $key, $center = false, $label = false ) {
	$text = devsign_option( $key . '_text' );
	echo '<div class="section-head' . ( $center ? ' section-head--center' : '' ) . '"><div>';
	if ( $label ) {
		devsign_label( devsign_option( $key . '_eyebrow' ), devsign_option( $key . '_icon' ) );
	} else {
		devsign_section_eyebrow( $key );
	}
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
 * Page header: label with icon, headline, text and button, all centred.
 *
 * @param array $args badge, icon, badge_url, title, text, label, url, stats (number, suffix, label).
 */
function devsign_page_hero( $args ) {
	$args = wp_parse_args( $args, array( 'badge' => '', 'icon' => '', 'badge_url' => '', 'title' => '', 'text' => '', 'label' => '', 'url' => '', 'stats' => array() ) );
	echo '<header class="page-hero"><div class="container">';
	devsign_label( $args['badge'], $args['icon'], $args['badge_url'] );
	// Page and post titles carry no *stars*, so their last word gets the brand colours.
	$title = $args['title'];
	if ( ! preg_match( '/[*<]/', $title ) ) {
		$title = preg_replace( '/(\S+)\s*$/u', '*$1*', $title );
	}
	echo '<h1 class="page-hero__title">' . devsign_heading( $title ) . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( $args['text'] ) {
		echo '<div class="page-hero__text">' . devsign_kses( $args['text'] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	devsign_button( $args['label'], $args['url'], array( 'class' => 'btn--brand', 'icon' => 'arrow-up-right' ) );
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
	$name   = devsign_logo_name( $item );
	// Without $alt the name is printed beside the logo, so screen readers skip the picture; search engines still get its text.
	$text = $alt ? array( 'alt' => $alt ) : array( 'alt' => trim( $name . ' logo' ), 'aria-hidden' => 'true' );
	return has_post_thumbnail( $item )
		? get_the_post_thumbnail( $item, 'medium', $text + array( 'style' => '--h:' . ( $height ? $height : 44 ) . 'px', 'loading' => 'eager', 'sizes' => '210px' ) )
		: ( $alt ? '<span class="logo-name">' . esc_html( $alt ) . '</span>' : '' );
}

/**
 * Screenshot in a browser window.
 *
 * @param int    $image Attachment ID.
 * @param string $url   Website; its name is shown in the address bar.
 * @param string $sizes Sizes attribute.
 * @param bool   $first Whether it is visible at once, so it is not loaded late.
 * @return string Empty without an image.
 */
function devsign_browser( $image, $url, $sizes, $first = false ) {
	$html = devsign_image( $image, 'full', array( 'class' => 'work-browser__img', 'sizes' => $sizes, 'loading' => $first ? 'eager' : 'lazy' ) );
	$host = preg_replace( '/^www\./', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
	return $html ? '<span class="work-browser"><span class="work-browser__bar" aria-hidden="true"><i></i><i></i><i></i><b>' . esc_html( $host ) . '</b></span>' . $html . '</span>' : '';
}

/**
 * Endless moving strip. The list is repeated so that it fills wide screens; copies are hidden from assistive technology.
 *
 * @param array     $items  Items, passed to $render one by one.
 * @param callable  $render Returns the markup of one item; the second argument is true for the first, real list.
 * @param string    $class  CSS class.
 * @param int       $fill   Items needed to fill a wide screen.
 */
function devsign_marquee( $items, $render, $class, $fill = 20 ) {
	if ( ! $items ) {
		return;
	}
	$copies = max( 2, (int) ceil( $fill / count( $items ) ) );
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

/**
 * Blog topics with at least one article, without the WordPress default "Uncategorized".
 *
 * @return WP_Term[]
 */
function devsign_topic_list() {
	return array_filter(
		get_categories(),
		static function ( $term ) {
			return 'uncategorized' !== $term->slug;
		}
	);
}

/**
 * First topic of the current article.
 *
 * @return WP_Term|null
 */
function devsign_post_topic() {
	foreach ( (array) get_the_category() as $term ) {
		if ( 'uncategorized' !== $term->slug ) {
			return $term;
		}
	}
	return null;
}

/**
 * Minutes needed to read the current article, at about 200 words a minute.
 *
 * @return int
 */
function devsign_reading_time() {
	return max( 1, (int) round( count( preg_split( '/\s+/u', trim( wp_strip_all_tags( get_the_content() ) ) ) ) / 200 ) );
}

/**
 * Links to the blog topics, with the number of articles in each.
 */
function devsign_topics() {
	$topics = devsign_topic_list();
	if ( ! $topics ) {
		return;
	}
	$blog  = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' );
	$links = array( array( __( 'All articles', 'devsign' ), $blog, wp_count_posts()->publish, is_home() ) );
	foreach ( $topics as $term ) {
		$links[] = array( $term->name, get_category_link( $term ), $term->count, is_category( $term->term_id ) );
	}
	echo '<nav class="topics" aria-labelledby="topics-title"><h2 class="topics__title" id="topics-title">' . esc_html__( 'What would you like to read about?', 'devsign' ) . '</h2><ul class="topics__list">';
	foreach ( $links as $link ) {
		printf( '<li><a class="topic" href="%s"%s>%s <span class="topic__count">%d</span></a></li>', esc_url( $link[1] ), $link[3] ? ' aria-current="page"' : '', esc_html( $link[0] ), (int) $link[2] );
	}
	echo '</ul></nav>';
}
