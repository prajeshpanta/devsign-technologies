<?php
/**
 * Safe SVG uploads: administrators only, sanitised against an allow-list.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * SVG support.
 */
class Devsign_SVG {

	const ELEMENTS = array( 'svg', 'g', 'defs', 'title', 'desc', 'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'text', 'tspan', 'textpath', 'use', 'symbol', 'image', 'pattern', 'mask', 'clippath', 'marker', 'lineargradient', 'radialgradient', 'stop', 'filter', 'feflood', 'fecolormatrix', 'feoffset', 'fegaussianblur', 'feblend', 'fecomposite', 'femerge', 'femergenode', 'fedropshadow', 'femorphology', 'feturbulence', 'fedisplacementmap' );

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'upload_mimes', array( __CLASS__, 'mimes' ) );
		add_filter( 'wp_check_filetype_and_ext', array( __CLASS__, 'filetype' ), 10, 4 );
		add_filter( 'wp_handle_upload_prefilter', array( __CLASS__, 'on_upload' ) );
		add_filter( 'wp_handle_sideload_prefilter', array( __CLASS__, 'on_upload' ) );
		add_filter( 'wp_generate_attachment_metadata', array( __CLASS__, 'metadata' ), 10, 2 );
	}

	/**
	 * Whether the current user may upload SVG files.
	 */
	private static function allowed() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Allow the SVG mime type.
	 *
	 * @param array $mimes Mimes.
	 */
	public static function mimes( $mimes ) {
		if ( self::allowed() ) {
			$mimes['svg'] = 'image/svg+xml';
		}
		return $mimes;
	}

	/**
	 * Fix type detection, which fails for SVG without an XML prolog.
	 *
	 * @param array  $data     File data.
	 * @param string $file     Path.
	 * @param string $filename Name.
	 * @param array  $mimes    Mimes.
	 */
	public static function filetype( $data, $file, $filename, $mimes ) {
		if ( empty( $data['type'] ) && self::allowed() && preg_match( '/\.svg$/i', $filename ) ) {
			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}
		return $data;
	}

	/**
	 * Sanitise SVG before it is stored; reject when it cannot be parsed.
	 *
	 * @param array $file Upload.
	 */
	public static function on_upload( $file ) {
		if ( ! preg_match( '/\.svg$/i', $file['name'] ) ) {
			return $file;
		}
		$clean = self::sanitize( (string) file_get_contents( $file['tmp_name'] ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! $clean ) {
			$file['error'] = __( 'This SVG could not be read safely and was not uploaded.', 'devsign-core' );
			return $file;
		}
		file_put_contents( $file['tmp_name'], $clean ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$file['size'] = strlen( $clean );
		return $file;
	}

	/**
	 * Sanitise SVG markup.
	 *
	 * @param string $svg Markup.
	 * @return string Clean markup or empty string.
	 */
	public static function sanitize( $svg ) {
		if ( '' === trim( $svg ) || false !== stripos( $svg, '<!ENTITY' ) || ! class_exists( 'DOMDocument' ) ) {
			return '';
		}
		$dom    = new DOMDocument();
		$errors = libxml_use_internal_errors( true );
		$loaded = $dom->loadXML( $svg, LIBXML_NONET | LIBXML_PARSEHUGE );
		libxml_clear_errors();
		libxml_use_internal_errors( $errors );
		if ( ! $loaded || ! $dom->documentElement || 'svg' !== strtolower( $dom->documentElement->localName ) ) {
			return '';
		}
		$xpath = new DOMXPath( $dom );
		foreach ( iterator_to_array( $xpath->query( '//comment() | //processing-instruction()' ) ) as $node ) {
			$node->parentNode->removeChild( $node );
		}
		foreach ( iterator_to_array( $xpath->query( '//*' ) ) as $node ) {
			if ( ! in_array( strtolower( $node->localName ), self::ELEMENTS, true ) ) {
				if ( $node->parentNode ) {
					$node->parentNode->removeChild( $node );
				}
				continue;
			}
			foreach ( iterator_to_array( $node->attributes ) as $attr ) {
				$name  = strtolower( $attr->localName );
				$value = preg_replace( '/[\s\x00-\x1f]+/', '', $attr->value );
				$bad   = 0 === strpos( $name, 'on' )
					|| ( 'href' === $name && ! preg_match( '/^(#|data:image\/(png|jpe?g|gif|webp);base64,)/i', $value ) )
					|| ( 'href' !== $name && preg_match( '/javascript:|expression\(|@import|url\((?![\'"]?#)/i', $value ) );
				if ( $bad ) {
					$node->removeAttributeNode( $attr );
				}
			}
		}
		return (string) $dom->saveXML( $dom->documentElement );
	}

	/**
	 * Store intrinsic dimensions so images do not shift layout.
	 *
	 * @param array $meta Metadata.
	 * @param int   $id   Attachment ID.
	 */
	public static function metadata( $meta, $id ) {
		if ( 'image/svg+xml' !== get_post_mime_type( $id ) ) {
			return $meta;
		}
		$path = get_attached_file( $id );
		$head = $path && is_readable( $path ) ? (string) file_get_contents( $path, false, null, 0, 2000 ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$meta = is_array( $meta ) ? $meta : array();
		if ( preg_match( '/<svg[^>]*\swidth="([\d.]+)(?:px)?"/i', $head, $w ) && preg_match( '/<svg[^>]*\sheight="([\d.]+)(?:px)?"/i', $head, $h ) ) {
			$size = array( $w[1], $h[1] );
		} elseif ( preg_match( '/viewBox="[\d.-]+[\s,]+[\d.-]+[\s,]+([\d.]+)[\s,]+([\d.]+)"/i', $head, $v ) ) {
			$size = array( $v[1], $v[2] );
		} else {
			return $meta;
		}
		$meta['width']  = (int) ceil( $size[0] );
		$meta['height'] = (int) ceil( $size[1] );
		$meta['file']   = _wp_relative_upload_path( $path );
		return $meta;
	}
}
