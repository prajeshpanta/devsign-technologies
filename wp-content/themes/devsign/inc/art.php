<?php
/**
 * Service illustrations, drawn in the brand colours.
 *
 * @package Devsign
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline illustration. Output is static, trusted markup.
 *
 * @param string $name software, mobile, design, ai, shop or cms.
 * @return string Empty for an unknown name.
 */
function devsign_art( $name ) {
	$n = '#002a37';
	$b = '#47a9ec';
	$g = '#50d070';
	$l = '#cfe8fa';
	$m = '#d3f4db';
	$k = '#dfe9ef';
	$r = static function ( $x, $y, $w, $h, $rx, $fill, $more = '' ) {
		return sprintf( '<rect x="%s" y="%s" width="%s" height="%s" rx="%s" fill="%s" %s/>', $x, $y, $w, $h, $rx, $fill, $more );
	};
	$c = static function ( $x, $y, $radius, $fill, $more = '' ) {
		return sprintf( '<circle cx="%s" cy="%s" r="%s" fill="%s" %s/>', $x, $y, $radius, $fill, $more );
	};
	$p = static function ( $d, $stroke, $width = 4, $more = '' ) {
		return sprintf( '<path d="%s" fill="none" stroke="%s" stroke-width="%s" stroke-linecap="round" stroke-linejoin="round" %s/>', $d, $stroke, $width, $more );
	};
	// A soft offset shape stands in for a shadow, so no filter is needed.
	$lift = static function ( $x, $y, $w, $h, $rx ) use ( $r ) {
		return $r( $x + 6, $y + 12, $w, $h, $rx, '#002a37', 'opacity=".1"' );
	};
	$float = static function ( $body, $delay = 0 ) {
		return '<g class="art__float" style="animation-delay:-' . $delay . 's">' . $body . '</g>';
	};
	$window = static function ( $x, $y, $w, $h ) use ( $r, $c, $lift, $n, $b, $g ) {
		return $lift( $x, $y, $w, $h, 16 ) . $r( $x, $y, $w, $h, 16, '#fff' )
			. '<path fill="' . $n . '" d="M' . $x . ' ' . ( $y + 32 ) . 'v-16a16 16 0 0 1 16-16h' . ( $w - 32 ) . 'a16 16 0 0 1 16 16v16z"/>'
			. $c( $x + 20, $y + 16, 4.500, $b ) . $c( $x + 35, $y + 16, 4.500, $g ) . $c( $x + 50, $y + 16, 4.500, '#fff' );
	};
	$mark = static function ( $x, $y, $scale ) use ( $b, $g ) {
		return '<g transform="translate(' . $x . ' ' . $y . ') scale(' . $scale . ')"><path fill="' . $g . '" d="M14 0H141.500L201 93.500 134.500 178Z"/><path fill="' . $b . '" d="M67 80 134.500 178H0Z"/></g>';
	};
	$phone = static function ( $x, $y, $body ) use ( $r, $n ) {
		return $r( $x + 8, $y + 12, 128, 250, 24, $n, 'opacity=".1"' ) . $r( $x, $y, 128, 250, 24, $n ) . $r( $x + 7, $y + 7, 114, 236, 18, '#fff' ) . $r( $x + 44, $y + 13, 40, 8, 4, $n ) . '<g transform="translate(' . ( $x + 7 ) . ' ' . ( $y + 7 ) . ')">' . $body . '</g>';
	};

	switch ( $name ) {
		case 'software':
			$art = $window( 118, 44, 364, 236 ) . $r( 118, 76, 74, 188, 0, '#eef6fb' ) . $r( 118, 250, 74, 30, 16, '#eef6fb' )
				. $r( 132, 92, 46, 10, 5, $b ) . $r( 132, 114, 38, 8, 4, $k ) . $r( 132, 132, 44, 8, 4, $k ) . $r( 132, 150, 32, 8, 4, $k ) . $r( 132, 168, 42, 8, 4, $k )
				. $r( 208, 92, 80, 48, 10, $l ) . $r( 298, 92, 80, 48, 10, $m ) . $r( 388, 92, 80, 48, 10, $n )
				. $r( 218, 102, 30, 7, 3.5, '#fff' ) . $r( 218, 117, 48, 11, 5.5, $b ) . $r( 308, 102, 30, 7, 3.5, '#fff' ) . $r( 308, 117, 40, 11, 5.5, $g ) . $r( 398, 102, 30, 7, 3.5, '#5a7986' ) . $r( 398, 117, 52, 11, 5.5, '#fff' )
				. $r( 208, 154, 170, 108, 10, '#f5f9fb' ) . $r( 224, 214, 18, 36, 5, $l ) . $r( 250, 196, 18, 54, 5, $b ) . $r( 276, 206, 18, 44, 5, $l ) . $r( 302, 182, 18, 68, 5, $g ) . $r( 328, 170, 18, 80, 5, $n )
				. $r( 388, 154, 80, 108, 10, '#f5f9fb' ) . $p( 'M428 184a24 24 0 1 1-24 24', $b, 9 ) . $p( 'M404 208a24 24 0 0 1 24-24', $g, 9 )
				. $float( $lift( 446, 28, 84, 84, 22 ) . $r( 446, 28, 84, 84, 22, $g ) . $p( 'M474 56l-14 14 14 14M502 56l14 14-14 14M493 50l-10 40', $n, 5 ) )
				. $float( $lift( 66, 176, 88, 74, 18 ) . $r( 66, 176, 88, 74, 18, $n ) . $c( 90, 200, 9, $g ) . $p( 'M86 200l3 3 5-6', $n, 2.5 ) . $r( 106, 196, 34, 8, 4, '#fff' ) . $c( 90, 226, 9, $b ) . $p( 'M86 226l3 3 5-6', $n, 2.5 ) . $r( 106, 222, 26, 8, 4, '#7f9aa5' ), 3 );
			break;
		case 'mobile':
			$one = $r( 10, 26, 94, 74, 12, $l ) . $p( 'M10 88l26-26 20 18 18-20 30 28', $b, 5 ) . $c( 82, 46, 8, $g ) . $r( 10, 112, 66, 9, 4.500, $n ) . $r( 10, 128, 88, 7, 3.500, $k ) . $r( 10, 141, 72, 7, 3.500, $k ) . $r( 10, 162, 44, 32, 9, $m ) . $r( 60, 162, 44, 32, 9, $l ) . $r( 10, 204, 94, 22, 11, $g );
			$two = $r( 10, 26, 58, 9, 4.500, $n ) . $r( 10, 42, 40, 7, 3.500, $k ) . $r( 10, 60, 94, 64, 12, $n ) . $p( 'M20 108l18-18 15 10 16-22 24 12', $g, 4 ) . $r( 10, 134, 94, 24, 9, '#f1f6f9' ) . $r( 10, 164, 94, 24, 9, '#f1f6f9' ) . $r( 10, 194, 94, 24, 9, '#f1f6f9' ) . $c( 24, 146, 6, $b ) . $c( 24, 176, 6, $g ) . $c( 24, 206, 6, $b ) . $r( 38, 142, 44, 7, 3.500, $k ) . $r( 38, 172, 52, 7, 3.500, $k ) . $r( 38, 202, 36, 7, 3.500, $k );
			$art = '<g transform="rotate(-8 230 180)">' . $phone( 172, 42, $one ) . '</g><g transform="rotate(8 370 180)">' . $phone( 304, 38, $two ) . '</g>'
				. $float( $lift( 84, 76, 66, 66, 18 ) . $r( 84, 76, 66, 66, 18, $b ) . $p( 'M105 116v-9a12 12 0 0 1 24 0v9l5 5h-34zM113 128a5 5 0 0 0 8 0', '#fff', 4 ) )
				. $float( $lift( 78, 196, 78, 42, 21 ) . $r( 78, 196, 78, 42, 21, $g ) . $c( 134, 217, 15, '#fff' ), 2 )
				. $float( $lift( 462, 66, 64, 64, 18 ) . $r( 462, 66, 64, 64, 18, '#fff' ) . '<path fill="' . $g . '" d="M494 80a17 17 0 0 0-17 17c0 12 17 25 17 25s17-13 17-25a17 17 0 0 0-17-17z"/>' . $c( 494, 97, 6.500, '#fff' ), 4 )
				. $float( $lift( 458, 190, 82, 48, 16 ) . $r( 458, 190, 82, 48, 16, $n ) . $c( 482, 214, 11, $g ) . $p( 'M477 214l4 4 7-8', $n, 3 ) . $r( 500, 205, 28, 7, 3.500, '#fff' ) . $r( 500, 218, 20, 7, 3.500, '#7f9aa5' ), 1 );
			break;
		case 'design':
			$frame = static function ( $x, $y, $fills, $line ) use ( $r, $lift ) {
				return $lift( $x, $y, 120, 180, 16 ) . $r( $x, $y, 120, 180, 16, '#fff', $line ? 'stroke="#9fb7c3" stroke-width="2" stroke-dasharray="6 5"' : '' )
					. $r( $x + 12, $y + 12, 96, 62, 10, $fills[0] ) . $r( $x + 12, $y + 86, 70, 9, 4.5, $fills[1] ) . $r( $x + 12, $y + 103, 94, 7, 3.5, '#dfe9ef' ) . $r( $x + 12, $y + 117, 80, 7, 3.5, '#dfe9ef' ) . $r( $x + 12, $y + 142, 58, 24, 12, $fills[2] );
			};
			$art = $p( 'M150 74C190 20 250 24 296 46M320 44C370 16 430 34 452 80', $n, 2.5, 'stroke-dasharray="3 9"' )
				. '<g transform="rotate(-6 130 170)">' . $frame( 72, 78, array( '#eef3f6', '#c9d6dd', '#dfe9ef' ), true ) . $p( 'M84 90l96 62M180 90l-96 62', '#c9d6dd', 2 ) . '</g>'
				. $frame( 240, 54, array( $l, '#8aa5b1', $l ), false )
				. '<g transform="rotate(6 470 170)">' . $frame( 408, 78, array( $n, $n, $g ), false ) . $mark( 446, 101, .22 ) . '</g>'
				. $float( '<g transform="rotate(-14 230 268)">' . $r( 196, 250, 22, 50, 8, $n ) . '</g><g transform="rotate(4 230 268)">' . $r( 214, 246, 22, 50, 8, $b ) . '</g><g transform="rotate(22 230 268)">' . $r( 232, 246, 22, 50, 8, $g ) . '</g>', 2 )
				. $float( '<path fill="' . $n . '" stroke="#fff" stroke-width="4" stroke-linejoin="round" d="M500 214l44 17-19 8-8 19z"/>' . $r( 528, 256, 52, 22, 11, $b ) . $r( 539, 264, 30, 6, 3, '#fff' ), 1 );
			break;
		case 'ai':
			$art = $p( 'M230 122H158V84H118M230 168H96M230 214H158v36h-40M370 122h72V84h40M370 168h134M370 214h72v36h40', $b, 3, 'class="art__flow" stroke-dasharray="7 8"' )
				. $c( 108, 84, 26, '#fff' ) . $c( 86, 168, 26, '#fff' ) . $c( 108, 250, 26, '#fff' ) . $c( 492, 84, 26, '#fff' ) . $c( 514, 168, 26, '#fff' ) . $c( 492, 250, 26, '#fff' )
				. $p( 'M98 78h20M98 86h20M98 94h12', $b, 4 ) . $p( 'M76 160h20v14h-10l-6 6v-6h-4z', $n, 3.500 ) . $p( 'M98 258v-8M106 258v-16M114 258v-11M122 258v-20', $g, 4 )
				. $p( 'M482 84l7 7 13-14', $g, 5 ) . $p( 'M504 160h20v16h-20zM504 161l10 8 10-8', $b, 3.500 ) . $p( 'M492 240v10l7 5M492 236a14 14 0 1 1-14 14', $n, 3.500 )
				. $r( 236, 106, 140, 140, 32, $n, 'opacity=".12"' ) . $r( 230, 98, 140, 140, 32, $n ) . $r( 246, 114, 108, 108, 22, '#0b4256' ) . $mark( 262, 134, .38 )
				. $float( $lift( 236, 30, 128, 44, 22 ) . $r( 236, 30, 128, 44, 22, $g ) . $c( 262, 52, 6, $n ) . $c( 282, 52, 6, $n ) . $c( 302, 52, 6, $n ) . $r( 318, 48, 30, 8, 4, '#fff' ) )
				. $float( $lift( 246, 262, 108, 34, 17 ) . $r( 246, 262, 108, 34, 17, '#fff' ) . $r( 262, 275, 52, 8, 4, $k ) . $c( 336, 279, 9, $b ), 3 );
			break;
		case 'shop':
			$item = static function ( $x, $y, $fill, $button ) use ( $r ) {
				return $r( $x, $y, 88, 112, 12, '#f5f9fb' ) . $r( $x + 8, $y + 8, 72, 58, 9, $fill ) . $r( $x + 8, $y + 76, 44, 7, 3.5, '#b9cad3' ) . $r( $x + 8, $y + 91, 28, 9, 4.5, '#002a37' ) . '<circle cx="' . ( $x + 71 ) . '" cy="' . ( $y + 94 ) . '" r="9" fill="' . $button . '"/>';
			};
			$awning = '';
			for ( $i = 0; $i < 8; $i++ ) {
				$awning .= '<path fill="' . ( $i % 2 ? '#fff' : $g ) . '" d="M' . ( 134 + $i * 42 ) . ' 44h42v44a21 21 0 0 1-42 0z"/>';
			}
			$art = $lift( 144, 60, 316, 222, 18 ) . $r( 144, 60, 316, 222, 18, '#fff' ) . $r( 140, 56, 336, 60, 10, $n, 'opacity=".1"' ) . $awning . $r( 128, 32, 348, 18, 9, $n )
				. $item( 158, 146, $l, $g ) . $item( 256, 146, $m, $b ) . $item( 354, 146, $l, $g )
				. $p( 'M188 170l12-7h8l12 7-6 10-5-3v20h-14v-20l-5 3z', $b, 3.500 ) . $p( 'M286 190c0-24 28-24 28 0M284 190h6v9h-6zM310 190h6v9h-6z', '#1d8d3e', 3.500 ) . $p( 'M386 172h24l4 26h-32zM392 176a6 6 0 0 0 12 0', $b, 3.500 )
				. $float( $lift( 470, 126, 78, 78, 22 ) . $r( 470, 126, 78, 78, 22, $n ) . $p( 'M487 146h7l7 30h24l6-22h-33', '#fff', 4.500 ) . $c( 505, 187, 4, $g ) . $c( 522, 187, 4, $g ) )
				. $float( $lift( 64, 188, 84, 60, 16 ) . $r( 64, 188, 84, 60, 16, $b ) . $r( 64, 202, 84, 12, 0, $n ) . $r( 76, 226, 30, 9, 4.500, '#fff' ), 3 );
			break;
		case 'cms':
			$art = $window( 96, 50, 270, 226 ) . $r( 112, 98, 100, 12, 6, $n ) . $r( 112, 122, 238, 34, 9, '#f1f6f9' ) . $r( 122, 135, 120, 8, 4, '#b9cad3' ) . $r( 112, 166, 114, 60, 9, $l ) . $p( 'M124 214l20-20 16 12 14-16 30 26', $b, 4 ) . $r( 236, 166, 114, 60, 9, '#f1f6f9' ) . $r( 246, 178, 70, 7, 3.500, '#b9cad3' ) . $r( 246, 192, 90, 7, 3.500, $k ) . $r( 246, 206, 80, 7, 3.500, $k ) . $r( 112, 238, 238, 24, 9, '#fff', 'stroke="' . $b . '" stroke-width="2" stroke-dasharray="6 5"' ) . $p( 'M231 244v12M225 250h12', $b, 3 )
				. $p( 'M374 164h34M398 154l10 10-10 10', $n, 4 )
				. $lift( 420, 66, 118, 200, 18 ) . $r( 420, 66, 118, 200, 18, $n ) . $r( 432, 80, 94, 66, 11, '#0b4256' ) . $mark( 460, 94, .19 ) . $r( 432, 160, 72, 9, 4.500, '#fff' ) . $r( 432, 178, 92, 7, 3.500, '#5a7986' ) . $r( 432, 192, 78, 7, 3.500, '#5a7986' ) . $r( 432, 222, 60, 26, 13, $g )
				. $float( $lift( 296, 28, 106, 42, 21 ) . $r( 296, 28, 106, 42, 21, $g ) . $r( 314, 45, 42, 8, 4, $n ) . $c( 380, 49, 12, $n ) . $p( 'M375 49l4 4 6-7', $g, 2.500 ) )
				. $float( $lift( 50, 160, 62, 62, 17 ) . $r( 50, 160, 62, 62, 17, $b ) . $p( 'M68 204l3-13 20-20 10 10-20 20z', '#fff', 4 ), 3 );
			break;
		default:
			return '';
	}
	return '<svg class="art" viewBox="0 0 600 320" aria-hidden="true" focusable="false">' . $art . '</svg>';
}

/**
 * Visual of a service: own image, bundled illustration or the large icon.
 *
 * @param WP_Post $post Service.
 * @return string
 */
function devsign_service_art( $post ) {
	$html = devsign_image( devsign_meta( 'art_image', $post->ID ), 'large', array( 'alt' => '', 'class' => 'art', 'sizes' => '(max-width:767px) 90vw, 600px' ) );
	$html = $html ? $html : devsign_art( devsign_meta( 'art', $post->ID ) );
	$html = $html ? $html : devsign_post_icon( $post, 'media-icon art-panel__icon' );
	return '<div class="art-panel">' . $html . '</div>';
}
