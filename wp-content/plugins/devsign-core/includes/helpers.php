<?php
/**
 * Public template API used by the theme.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get a site setting, falling back to its schema default.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function devsign_option( $key ) {
	$saved = get_option( 'devsign_options', array() );
	if ( is_array( $saved ) && array_key_exists( $key, $saved ) ) {
		return $saved[ $key ];
	}
	$fields = devsign_settings_fields();
	return isset( $fields[ $key ]['default'] ) ? $fields[ $key ]['default'] : '';
}

/**
 * Post meta registered by this plugin, with schema default.
 *
 * @param string $key     Field key (without prefix).
 * @param int    $post_id Post ID.
 * @return mixed
 */
function devsign_meta( $key, $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( metadata_exists( 'post', $post_id, '_devsign_' . $key ) ) {
		return get_post_meta( $post_id, '_devsign_' . $key, true );
	}
	$schema = devsign_meta_schema();
	$type   = get_post_type( $post_id );
	return isset( $schema[ $type ][ $key ]['default'] ) ? $schema[ $type ][ $key ]['default'] : '';
}

/**
 * Ordered, published items of a Devsign post type.
 *
 * @param string $post_type Post type.
 * @param int    $limit     Maximum items, -1 for all.
 * @return WP_Post[]
 */
function devsign_items( $post_type, $limit = -1 ) {
	return get_posts(
		array(
			'post_type'        => $post_type,
			'post_status'      => 'publish',
			'numberposts'      => $limit,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'suppress_filters' => false,
		)
	);
}

/**
 * Cities for the reviews globe: label, country, latitude, longitude.
 *
 * @return array<string,array>
 */
function devsign_places() {
	return array(
		'bharatpur'  => array( 'Bharatpur, Nepal', 27.68, 84.43 ),
		'kathmandu'  => array( 'Kathmandu, Nepal', 27.72, 85.32 ),
		'lalitpur'   => array( 'Lalitpur, Nepal', 27.67, 85.32 ),
		'pokhara'    => array( 'Pokhara, Nepal', 28.21, 83.99 ),
		'butwal'     => array( 'Butwal, Nepal', 27.70, 83.45 ),
		'biratnagar' => array( 'Biratnagar, Nepal', 26.45, 87.27 ),
		'nepalgunj'  => array( 'Nepalgunj, Nepal', 28.05, 81.62 ),
		'delhi'      => array( 'New Delhi, India', 28.61, 77.21 ),
		'dubai'      => array( 'Dubai, UAE', 25.20, 55.27 ),
		'doha'       => array( 'Doha, Qatar', 25.29, 51.53 ),
		'singapore'  => array( 'Singapore', 1.35, 103.82 ),
		'tokyo'      => array( 'Tokyo, Japan', 35.68, 139.69 ),
		'sydney'     => array( 'Sydney, Australia', -33.87, 151.21 ),
		'melbourne'  => array( 'Melbourne, Australia', -37.81, 144.96 ),
		'london'     => array( 'London, United Kingdom', 51.51, -0.13 ),
		'new-york'   => array( 'New York, USA', 40.71, -74.01 ),
		'toronto'    => array( 'Toronto, Canada', 43.65, -79.38 ),
	);
}

/**
 * City, country and position of a review.
 *
 * @param int $id Review.
 * @return array Label, country, latitude and longitude; the position is null when it is unknown.
 */
function devsign_review_place( $id ) {
	$places = devsign_places();
	$key    = (string) devsign_meta( 'place', $id );
	if ( isset( $places[ $key ] ) ) {
		list( $label, $lat, $lng ) = $places[ $key ];
	} else {
		$label = (string) devsign_meta( 'city', $id );
		$known = preg_match( '/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', (string) devsign_meta( 'coords', $id ), $m ) && abs( $m[1] ) <= 90 && abs( $m[2] ) <= 180;
		$lat   = $known ? (float) $m[1] : null;
		$lng   = $known ? (float) $m[2] : null;
	}
	$parts = array_map( 'trim', explode( ',', $label ) );
	return array( 'label' => $label, 'country' => end( $parts ), 'lat' => $lat, 'lng' => $lng );
}

/**
 * Whether a job accepts applications: published, not closed and not past its deadline.
 *
 * @param int $id Job.
 * @return bool
 */
function devsign_job_is_open( $id ) {
	$deadline = devsign_meta( 'deadline', $id );
	return 'publish' === get_post_status( $id ) && 'closed' !== devsign_meta( 'vacancy', $id ) && ( ! $deadline || $deadline >= current_time( 'Y-m-d' ) );
}

/**
 * Readable job type.
 *
 * @param int $id Job.
 * @return string
 */
function devsign_job_type( $id ) {
	$type    = (string) devsign_meta( 'type', $id );
	$options = devsign_meta_schema()['ds_job']['type']['options'];
	return isset( $options[ $type ] ) ? $options[ $type ] : $type;
}

/**
 * Resolve a stored link. Site-relative paths work on any domain or subdirectory.
 *
 * @param string $url      Stored URL, "/path/", "#anchor", "mailto:" or "tel:".
 * @param string $fallback Used when empty.
 * @return string
 */
function devsign_url( $url, $fallback = '' ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return $fallback ? devsign_url( $fallback ) : '';
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * URL of the "schedule a meeting" destination.
 *
 * @return string
 */
function devsign_meeting_url() {
	return devsign_url( devsign_option( 'meeting_url' ), '/contact-us/' );
}

/**
 * Convert a phone number to a tel: link.
 *
 * @param string $phone Phone number.
 * @return string
 */
function devsign_tel( $phone ) {
	return 'tel:' . preg_replace( '/(?!^\+)[^0-9]/', '', trim( $phone ) );
}

/**
 * Link for a contact source; an explicit link always wins.
 *
 * @param string $source email, phone, whatsapp or custom.
 * @param string $url    Explicit link.
 * @return string
 */
function devsign_contact_url( $source, $url = '' ) {
	if ( '' !== trim( (string) $url ) ) {
		return devsign_url( $url );
	}
	$email = (string) devsign_option( 'email' );
	$phone = (string) devsign_option( 'phone' );
	if ( 'email' === $source && $email ) {
		return 'mailto:' . $email;
	}
	if ( 'phone' === $source && $phone ) {
		return devsign_tel( $phone );
	}
	if ( 'whatsapp' === $source && $phone ) {
		return 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $phone );
	}
	return '';
}

/**
 * Google Maps embed address for a stored location.
 *
 * @param string $location Address or embed URL.
 * @return string
 */
function devsign_map_url( $location ) {
	$location = trim( (string) $location );
	if ( '' === $location ) {
		return '';
	}
	if ( preg_match( '#^https://#', $location ) ) {
		// Without the place block Google shows only "Open in Maps" instead of a card with name and rating.
		return preg_replace( '/!1m18(!1m12.+?)!3m3!1m2!1s[^!]*!2s[^!]*/', '!1m14$1', $location );
	}
	return 'https://www.google.com/maps?output=embed&t=h&z=15&q=' . rawurlencode( $location );
}

/**
 * Icon library.
 *
 * @return array<string,array<string,string>>
 */
function devsign_icons() {
	static $icons = null;
	if ( null === $icons ) {
		/**
		 * Filter the icon library, e.g. to register additional icons.
		 *
		 * @param array $icons Icons keyed by name.
		 */
		$icons = apply_filters( 'devsign_icons', require DEVSIGN_CORE_DIR . 'includes/icon-data.php' );
	}
	return $icons;
}

/**
 * Inline SVG markup for a library icon. Output is safe to echo.
 *
 * @param string $name  Icon name.
 * @param string $class Extra CSS classes.
 * @param float  $width Stroke width for line icons.
 * @return string
 */
function devsign_icon( $name, $class = '', $width = 1.5 ) {
	$icons = devsign_icons();
	if ( empty( $icons[ $name ] ) ) {
		return '';
	}
	$icon  = $icons[ $name ];
	$paint = 'line' === $icon['type']
		? 'fill="none" stroke="currentColor" stroke-width="' . (float) $width . '" stroke-linecap="round" stroke-linejoin="round"'
		: 'fill="currentColor"';

	return sprintf(
		'<svg class="%s" viewBox="%s" %s aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( trim( 'ds-icon ' . $class ) ),
		esc_attr( $icon['viewbox'] ),
		$paint,
		$icon['body'] // Trusted, bundled markup.
	);
}

/**
 * Icon of a post: featured image when set, otherwise the chosen library icon.
 *
 * @param WP_Post|int $post  Post.
 * @param string      $class CSS class for the wrapper.
 * @return string
 */
function devsign_post_icon( $post, $class = 'media-icon' ) {
	$post = get_post( $post );
	if ( has_post_thumbnail( $post ) ) {
		$html = get_the_post_thumbnail( $post, 'thumbnail', array( 'alt' => get_the_title( $post ) . ' icon', 'aria-hidden' => 'true' ) ); // The title is printed beside it.
	} else {
		$html = devsign_icon( (string) devsign_meta( 'icon', $post->ID ) );
		$class .= ' media-icon--library';
	}
	return $html ? '<span class="' . esc_attr( $class ) . '">' . $html . '</span>' : '';
}

/**
 * Attachment image markup, empty string when missing.
 *
 * @param int    $id    Attachment ID.
 * @param string $size  Image size.
 * @param array  $attrs Attributes.
 * @return string
 */
function devsign_image( $id, $size = 'medium_large', $attrs = array() ) {
	return $id ? wp_get_attachment_image( (int) $id, $size, false, $attrs ) : '';
}

/**
 * Inline HTML allowed in headings and short copy.
 *
 * @param string $text Text.
 * @return string
 */
function devsign_kses( $text ) {
	return wp_kses(
		(string) $text,
		array(
			'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
			'b'      => array(),
			'strong' => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
			'span'   => array( 'class' => true ),
		)
	);
}

/**
 * Heading markup. Words between *stars* become <em>, which the theme colours in some sections.
 *
 * @param string $text Heading.
 * @return string Safe HTML.
 */
function devsign_heading( $text ) {
	return preg_replace( '/\*([^*]+)\*/', '<em>$1</em>', devsign_kses( $text ) );
}

/**
 * Heading as plain text, for attributes and descriptions.
 *
 * @param string $text Heading.
 * @return string
 */
function devsign_plain( $text ) {
	return trim( wp_strip_all_tags( preg_replace( '/\*([^*]+)\*/', '$1', (string) $text ) ) );
}
