<?php
/**
 * Photo gallery: two rows moving in opposite directions. The photos come from Site Settings → Gallery.
 *
 * @package Devsign
 */

$photos = array_values( array_filter( wp_parse_id_list( devsign_option( 'gallery_images' ) ), 'wp_attachment_is_image' ) );
if ( ! $photos ) {
	return;
}
$rows = count( $photos ) > 3 ? array_chunk( $photos, (int) ceil( count( $photos ) / 2 ) ) : array( $photos );
?>
<section class="gallery" id="gallery">
	<div class="container">
		<?php devsign_section_head( 'gallery', true, true ); ?>
	</div>
	<div class="gallery__rows">
		<?php
		foreach ( $rows as $i => $row ) {
			devsign_marquee(
				$row,
				static function ( $id, $first ) {
					$attrs = array( 'class' => 'gallery__photo', 'sizes' => '(max-width:960px) 260px, 400px', 'loading' => 'lazy' );
					return devsign_image( $id, 'large', $first ? $attrs : $attrs + array( 'alt' => '' ) );
				},
				'marquee--photos' . ( $i ? ' marquee--back' : '' ),
				12
			);
		}
		?>
	</div>
</section>
