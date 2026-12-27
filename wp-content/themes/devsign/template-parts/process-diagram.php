<?php
/**
 * SVG diagram generated from the process steps.
 *
 * The steps are placed evenly on a ring, whatever their number.
 * With "active" set, only that step and the way to the next one are highlighted.
 *
 * @package Devsign
 */

$steps = $args['steps'];
$active = $args['active'] ?? null;
$total = count( $steps );
$nodes = array();
for ( $i = 0; $i < $total; $i++ ) {
	$angle   = -M_PI / 2 + 2 * M_PI * $i / $total;
	$nodes[] = array( 288 + 215 * cos( $angle ), 274 + 205 * sin( $angle ) );
}
$radius = $total > 7 ? 38 : 51;
$center = array( array_sum( array_column( $nodes, 0 ) ) / $total, array_sum( array_column( $nodes, 1 ) ) / $total );
$points = static function ( $list ) {
	return implode(
		' ',
		array_map(
			static function ( $p ) {
				return round( $p[0], 1 ) . ',' . round( $p[1], 1 );
			},
			$list
		)
	);
};
?>
<svg class="diagram<?php echo null === $active ? '' : ' diagram--step'; ?>" viewBox="0 0 576 548" focusable="false">
	<?php if ( $total > 2 ) : ?>
		<polygon class="diagram__shape" points="<?php echo esc_attr( $points( $nodes ) ); ?>"/>
	<?php endif; ?>
	<?php
	for ( $i = 0; $total > 1 && $i < $total; $i++ ) {
		$from = $nodes[ $i ];
		$to   = $nodes[ ( $i + 1 ) % $total ];
		$len  = hypot( $to[0] - $from[0], $to[1] - $from[1] );
		$unit = array( ( $to[0] - $from[0] ) / $len, ( $to[1] - $from[1] ) / $len );
		// Shift the connector outwards, away from the centre of the shape.
		$normal = array( -$unit[1], $unit[0] );
		$mid    = array( ( $from[0] + $to[0] ) / 2 - $center[0], ( $from[1] + $to[1] ) / 2 - $center[1] );
		$sign   = $normal[0] * $mid[0] + $normal[1] * $mid[1] < 0 ? -1 : 1;
		$shift  = 14;
		$gap    = $radius + 3;
		$start  = array( $from[0] + $unit[0] * $gap + $normal[0] * $sign * $shift, $from[1] + $unit[1] * $gap + $normal[1] * $sign * $shift );
		$end    = array( $to[0] - $unit[0] * $gap + $normal[0] * $sign * $shift, $to[1] - $unit[1] * $gap + $normal[1] * $sign * $shift );
		$path = sprintf( 'M%.1f %.1fL%.1f %.1f', $start[0], $start[1], $end[0], $end[1] );
		printf( '<path class="diagram__line diagram__line--%s" d="%s"/>', 0 === $i % 4 ? 'blue' : 'green', esc_attr( $path ) );
		if ( null !== $active && $i !== $active ) {
			continue;
		}
		printf( '<path class="diagram__arrow" d="m-7-6 6 6-6 6M0-6l6 6-6 6" style="offset-path:path(\'%s\');animation-delay:%ss"/>', esc_attr( $path ), esc_attr( null === $active ? $i * 0.25 : 0 ) );
	}
	foreach ( $nodes as $i => $node ) {
		$size = $radius * 0.86;
		$on   = $i === $active;
		printf( '<circle class="diagram__node%s" cx="%.1f" cy="%.1f" r="%d"/>', $on ? ' diagram__node--active' : ( $i === $total - 1 ? ' diagram__node--green' : '' ), $node[0], $node[1], (int) $radius ); // phpcs:ignore WordPress.Security.EscapeOutput
		printf( '<svg class="diagram__icon%s" x="%.1f" y="%.1f" width="%.1f" height="%.1f">%s</svg>', $on ? ' diagram__icon--active' : '', $node[0] - $size / 2, $node[1] - $size / 2, $size, $size, devsign_icon( devsign_meta( 'icon', $steps[ $i ]->ID ), '', 1.1 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	?>
</svg>
