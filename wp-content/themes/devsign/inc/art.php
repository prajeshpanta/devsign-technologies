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
 * @param string $name One of the options of the "Card illustration" field.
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
				. '<g transform="rotate(6 470 170)">' . $frame( 408, 78, array( $n, $n, $g ), false ) . '</g>'
				. $float( '<g transform="rotate(-14 230 268)">' . $r( 196, 250, 22, 50, 8, $n ) . '</g><g transform="rotate(4 230 268)">' . $r( 214, 246, 22, 50, 8, $b ) . '</g><g transform="rotate(22 230 268)">' . $r( 232, 246, 22, 50, 8, $g ) . '</g>', 2 )
				. $float( '<path fill="' . $n . '" stroke="#fff" stroke-width="4" stroke-linejoin="round" d="M500 214l44 17-19 8-8 19z"/>' . $r( 528, 256, 52, 22, 11, $b ) . $r( 539, 264, 30, 6, 3, '#fff' ), 1 );
			break;
		case 'ai':
			$art = $p( 'M230 122H158V84H118M230 168H96M230 214H158v36h-40M370 122h72V84h40M370 168h134M370 214h72v36h40', $b, 3, 'class="art__flow" stroke-dasharray="7 8"' )
				. $c( 108, 84, 26, '#fff' ) . $c( 86, 168, 26, '#fff' ) . $c( 108, 250, 26, '#fff' ) . $c( 492, 84, 26, '#fff' ) . $c( 514, 168, 26, '#fff' ) . $c( 492, 250, 26, '#fff' )
				. $p( 'M98 78h20M98 86h20M98 94h12', $b, 4 ) . $p( 'M76 160h20v14h-10l-6 6v-6h-4z', $n, 3.500 ) . $p( 'M98 258v-8M106 258v-16M114 258v-11M122 258v-20', $g, 4 )
				. $p( 'M482 84l7 7 13-14', $g, 5 ) . $p( 'M504 160h20v16h-20zM504 161l10 8 10-8', $b, 3.500 ) . $p( 'M492 240v10l7 5M492 236a14 14 0 1 1-14 14', $n, 3.500 )
				. $r( 236, 106, 140, 140, 32, $n, 'opacity=".12"' ) . $r( 230, 98, 140, 140, 32, $n ) . $r( 246, 114, 108, 108, 22, '#0b4256' ) . $p( 'M268 192l20-48 20 48M275 176h26M330 144v48', $g, 8 )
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
				. $lift( 420, 66, 118, 200, 18 ) . $r( 420, 66, 118, 200, 18, $n ) . $r( 432, 80, 94, 66, 11, '#0b4256' ) . $r( 432, 160, 72, 9, 4.500, '#fff' ) . $r( 432, 178, 92, 7, 3.500, '#5a7986' ) . $r( 432, 192, 78, 7, 3.500, '#5a7986' ) . $r( 432, 222, 60, 26, 13, $g )
				. $float( $lift( 296, 28, 106, 42, 21 ) . $r( 296, 28, 106, 42, 21, $g ) . $r( 314, 45, 42, 8, 4, $n ) . $c( 380, 49, 12, $n ) . $p( 'M375 49l4 4 6-7', $g, 2.500 ) )
				. $float( $lift( 50, 160, 62, 62, 17 ) . $r( 50, 160, 62, 62, 17, $b ) . $p( 'M68 204l3-13 20-20 10 10-20 20z', '#fff', 4 ), 3 );
			break;
		case 'web':
			$art = $window( 106, 40, 388, 240 ) . $r( 126, 92, 150, 15, 7.5, $n ) . $r( 126, 115, 112, 15, 7.5, $b ) . $r( 126, 142, 138, 7, 3.5, $k ) . $r( 126, 156, 116, 7, 3.5, $k ) . $r( 126, 176, 74, 22, 11, $g )
				. $r( 304, 90, 172, 108, 13, $l ) . $c( 444, 114, 11, $g ) . $p( 'M306 186l46-46 32 28 28-32 62 50', $b, 5 )
				. $r( 126, 214, 108, 50, 11, '#f1f6f9' ) . $r( 246, 214, 108, 50, 11, $m ) . $r( 366, 214, 110, 50, 11, '#f1f6f9' ) . $c( 145, 239, 8, $b ) . $r( 160, 235, 56, 8, 4, $k ) . $c( 265, 239, 8, $n ) . $r( 280, 235, 56, 8, 4, '#fff' ) . $c( 385, 239, 8, $g ) . $r( 400, 235, 58, 8, 4, $k )
				. $float( $lift( 56, 164, 76, 76, 21 ) . $r( 56, 164, 76, 76, 21, $g ) . $c( 94, 202, 22, 'none', 'stroke="' . $n . '" stroke-width="4"' ) . $p( 'M72 202h44M94 180c-14 13-14 31 0 44M94 180c14 13 14 31 0 44', $n, 3.5 ) )
				. $float( $lift( 414, 20, 132, 46, 23 ) . $r( 414, 20, 132, 46, 23, $n ) . $c( 438, 41, 7.5, 'none', 'stroke="' . $g . '" stroke-width="3.5"' ) . $p( 'M444 47l6 6', $g, 3.5 ) . $r( 462, 39, 62, 8, 4, '#5a7986' ), 3 )
				. $float( '<path fill="' . $n . '" stroke="#fff" stroke-width="4" stroke-linejoin="round" d="M474 222l46 18-20 9-9 20z"/>', 2 );
			break;
		case 'security':
			$art = $c( 300, 160, 142, 'none', 'stroke="#fff" stroke-width="2" opacity=".9"' ) . $p( 'M178 88H118M176 160H78M184 232h-66M422 88h60M424 160h98M416 232h66', $b, 3, 'class="art__flow" stroke-dasharray="7 8"' )
				. '<path fill="' . $n . '" opacity=".1" d="M308 42l102 34v80c0 66-42 108-102 132-60-24-102-66-102-132V76z"/><path fill="' . $n . '" d="M300 30l102 34v80c0 66-42 108-102 132-60-24-102-66-102-132V64z"/><path fill="#0b4256" d="M300 52l82 27v66c0 53-34 87-82 107z"/>'
				. $c( 300, 150, 46, $g ) . $p( 'M279 151l15 15 28-32', $n, 8 )
				. $float( $lift( 60, 56, 78, 78, 21 ) . $r( 60, 56, 78, 78, 21, $b ) . $r( 80, 92, 38, 28, 7, '#fff' ) . $p( 'M87 92v-8a12 12 0 0 1 24 0v8', '#fff', 5 ) . $c( 99, 105, 4, $n ) )
				. $float( $lift( 52, 206, 118, 48, 16 ) . $r( 52, 206, 118, 48, 16, '#fff' ) . $c( 76, 230, 6, $n ) . $c( 98, 230, 6, $n ) . $c( 120, 230, 6, $n ) . $c( 144, 230, 9, $g ), 3 )
				. $float( $lift( 458, 58, 90, 60, 17 ) . $r( 458, 58, 90, 60, 17, '#fff' ) . $p( 'M474 92h12l7-16 12 28 8-12h18', $b, 4 ), 2 )
				. $float( $lift( 442, 200, 112, 58, 17 ) . $r( 442, 200, 112, 58, 17, $g ) . $c( 466, 229, 11, $n ) . $p( 'M461 229l4 4 7-8', $g, 3 ) . $r( 486, 219, 48, 8, 4, '#fff' ) . $r( 486, 233, 34, 8, 4, $n ), 4 );
			break;
		case 'cloud':
			$rack = static function ( $y, $dot ) use ( $r, $c, $k ) {
				return $r( 196, $y, 208, 36, 11, '#fff' ) . $c( 216, $y + 18, 6, $dot ) . $c( 234, $y + 18, 6, '#cfe8fa' ) . $r( 298, $y + 14, 90, 8, 4, $k );
			};
			$art = $c( 236, 100, 42, $n, 'opacity=".1"' ) . $c( 242, 92, 42, '#fff' ) . $c( 304, 72, 56, '#fff' ) . $c( 366, 94, 40, '#fff' ) . $r( 206, 86, 194, 48, 24, '#fff' )
				. $p( 'M284 96l20-20 20 20M304 78v38', $b, 8 )
				. $p( 'M250 140v30M300 140v30M350 140v30', $b, 3, 'class="art__flow" stroke-dasharray="7 8"' )
				. $lift( 184, 170, 232, 126, 20 ) . $r( 184, 170, 232, 126, 20, $n ) . $rack( 178, $g ) . $rack( 216, $g ) . $rack( 254, $b )
				. $float( $lift( 64, 128, 92, 92, 24 ) . $r( 64, 128, 92, 92, 24, $g ) . $p( 'M88 186a24 24 0 1 1 44 0M110 178l12-16', $n, 6 ) . $c( 110, 179, 6, $n ) )
				. $float( $lift( 442, 58, 104, 76, 18 ) . $r( 442, 58, 104, 76, 18, $b ) . $r( 458, 100, 13, 20, 4, '#fff' ) . $r( 478, 90, 13, 30, 4, '#fff' ) . $r( 498, 80, 13, 40, 4, '#fff' ) . $r( 518, 70, 13, 50, 4, $n ), 2 )
				. $float( $lift( 452, 200, 100, 46, 23 ) . $r( 452, 200, 100, 46, 23, '#fff' ) . $c( 476, 223, 10, $g ) . $p( 'M471 223l4 4 6-8', $n, 3 ) . $r( 494, 219, 42, 8, 4, $k ), 4 );
			break;
		case 'brand':
			$mark = static function ( $x, $y, $size, $one, $two ) {
				return '<g transform="translate(' . $x . ' ' . $y . ') scale(' . $size . ')"><path fill="' . $one . '" d="M0 40L20 6l20 34z"/><circle cx="46" cy="16" r="14" fill="' . $two . '"/></g>';
			};
			$art = '<g transform="rotate(-5 200 160)">' . $lift( 116, 34, 176, 246, 14 ) . $r( 116, 34, 176, 246, 14, '#fff' ) . $mark( 136, 54, .8, $b, $g ) . $r( 136, 112, 90, 11, 5.5, $n ) . $r( 136, 136, 136, 7, 3.5, $k ) . $r( 136, 151, 124, 7, 3.5, $k ) . $r( 136, 166, 132, 7, 3.5, $k ) . $r( 136, 190, 136, 56, 10, $l ) . '</g>'
				. '<g transform="rotate(5 390 130)">' . $lift( 288, 64, 212, 124, 16 ) . $r( 288, 64, 212, 124, 16, $n ) . $mark( 352, 88, 1.3, $b, $g ) . $r( 346, 156, 94, 9, 4.5, '#fff' ) . '</g>'
				. $lift( 300, 214, 208, 58, 17 ) . $r( 300, 214, 208, 58, 17, '#fff' ) . $c( 330, 243, 15, $n ) . $c( 367, 243, 15, $b ) . $c( 404, 243, 15, $g ) . $c( 441, 243, 15, $l ) . $c( 478, 243, 15, $m )
				. $float( $lift( 54, 178, 72, 72, 20 ) . $r( 54, 178, 72, 72, 20, $g ) . $p( 'M74 228l14-36h4l14 36M80 216h20', $n, 5.5 ) )
				. $float( $lift( 492, 40, 64, 64, 18 ) . $r( 492, 40, 64, 64, 18, $b ) . $p( 'M510 88l3-13 20-20 10 10-20 20z', '#fff', 4 ), 3 );
			break;
		case 'email':
			$art = $lift( 170, 104, 260, 172, 20 ) . '<path fill="#0b4256" d="M170 132L300 44l130 88v60H170z"/>' . $r( 200, 60, 200, 150, 13, '#fff' ) . $r( 220, 80, 74, 11, 5.5, $n ) . $r( 220, 104, 160, 7, 3.5, $k ) . $r( 220, 119, 144, 7, 3.5, $k ) . $r( 220, 134, 152, 7, 3.5, $k )
				. '<path fill="' . $n . '" d="M170 132l130 84 130-84v124a20 20 0 0 1-20 20H190a20 20 0 0 1-20-20z"/>' . $p( 'M182 266l86-70M418 266l-86-70', '#0b4256', 5 )
				. $float( $lift( 66, 74, 84, 84, 23 ) . $r( 66, 74, 84, 84, 23, $b ) . $c( 108, 116, 10, 'none', 'stroke="#fff" stroke-width="5"' ) . $p( 'M118 106v13a8 8 0 0 0 15-3 25 25 0 1 0-10 20', '#fff', 5 ) )
				. $float( $lift( 62, 206, 92, 44, 22 ) . $r( 62, 206, 92, 44, 22, '#fff' ) . $c( 84, 228, 9, $g ) . $r( 101, 224, 38, 8, 4, $k ), 3 )
				. $float( $lift( 446, 60, 104, 50, 17 ) . $r( 446, 60, 104, 50, 17, '#fff' ) . $c( 470, 85, 11, $l ) . $r( 489, 75, 44, 7, 3.5, $n ) . $r( 489, 88, 32, 7, 3.5, $k ), 2 )
				. $float( $lift( 454, 176, 76, 76, 21 ) . $r( 454, 176, 76, 76, 21, $g ) . '<path fill="' . $n . '" d="M492 190l22 8v16c0 14-9 21-22 26-13-5-22-12-22-26v-16z"/>' . $p( 'M483 214l7 7 12-14', $g, 4 ), 4 );
			break;
		case 'marketing':
			$art = $window( 128, 40, 344, 236 ) . $r( 146, 90, 92, 46, 10, $l ) . $r( 254, 90, 92, 46, 10, $m ) . $r( 362, 90, 92, 46, 10, $n ) . $r( 157, 101, 36, 7, 3.5, '#fff' ) . $r( 157, 115, 58, 10, 5, $b ) . $r( 265, 101, 36, 7, 3.5, '#fff' ) . $r( 265, 115, 46, 10, 5, $g ) . $r( 373, 101, 36, 7, 3.5, '#5a7986' ) . $r( 373, 115, 62, 10, 5, '#fff' )
				. $r( 146, 150, 308, 110, 12, '#f5f9fb' ) . '<path fill="' . $l . '" opacity=".7" d="M162 236l52-20 50 8 58-36 50 6 66-32v84H162z"/>' . $p( 'M162 236l52-20 50 8 58-36 50 6 66-32', $b, 5 ) . $c( 438, 162, 8, $g )
				. $float( $lift( 60, 118, 94, 94, 25 ) . $r( 60, 118, 94, 94, 25, $g ) . '<path fill="' . $n . '" d="M82 156h14l30-15v48l-30-15H82a4 4 0 0 1-4-4v-10a4 4 0 0 1 4-4z"/>' . $p( 'M92 178l5 14M135 157c4 5 4 11 0 16', $n, 5 ) )
				. $float( $lift( 440, 26, 108, 46, 23 ) . $r( 440, 26, 108, 46, 23, $b ) . '<path fill="#fff" d="M465 60c-9-6-13-10-13-15a7 7 0 0 1 13-4 7 7 0 0 1 13 4c0 5-4 9-13 15z"/>' . $r( 488, 45, 42, 8, 4, '#fff' ), 2 )
				. $float( $lift( 462, 184, 78, 78, 39 ) . $c( 501, 223, 39, '#fff' ) . $c( 501, 223, 25, $n ) . $c( 501, 223, 14, '#fff' ) . $c( 501, 223, 6, $g ), 4 );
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
	$html = devsign_image( devsign_meta( 'art_image', $post->ID ), 'large', array( 'alt' => get_the_title( $post ), 'aria-hidden' => 'true', 'class' => 'art', 'sizes' => '(max-width:767px) 90vw, 600px' ) );
	$html = $html ? $html : devsign_art( devsign_meta( 'art', $post->ID ) );
	$html = $html ? $html : devsign_post_icon( $post, 'media-icon art-panel__icon' );
	return '<span class="art-panel">' . $html . '</span>';
}

/**
 * Line icon of a service: the one chosen for the menu, or the one that belongs to its illustration.
 *
 * @param int $id Service.
 * @return string Icon name, empty when there is none.
 */
function devsign_service_icon( $id ) {
	$icons = array(
		'software'  => 'line-monitor-code',
		'mobile'    => 'line-smartphone',
		'design'    => 'line-pen-tool',
		'ai'        => 'line-brain-circuit',
		'shop'      => 'line-shopping-cart',
		'cms'       => 'line-code-xml',
		'web'       => 'line-layout-template',
		'security'  => 'line-shield-check',
		'cloud'     => 'line-cloud',
		'brand'     => 'line-palette',
		'email'     => 'mail-outline',
		'marketing' => 'line-megaphone',
	);
	$own = devsign_meta( 'menu_icon', $id );
	$art = devsign_meta( 'art', $id );
	return $own ? $own : ( isset( $icons[ $art ] ) ? $icons[ $art ] : '' );
}
