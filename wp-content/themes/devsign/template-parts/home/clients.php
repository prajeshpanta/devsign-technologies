<?php
/**
 * Trusted by: client logos in a moving strip. Logos: Clients; titles: Site Settings → Section titles.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_client' );
if ( ! $items ) {
	return;
}
?>
<section class="section clients" id="clients">
	<div class="container">
		<?php devsign_section_head( 'clients', true, true ); ?>
		<?php
		devsign_marquee(
			$items,
			static function ( $item, $real ) {
				$image = devsign_logo_image( $item, get_the_title( $item ) );
				$url   = devsign_url( devsign_meta( 'url', $item->ID ) );
				return $url ? '<a href="' . esc_url( $url ) . '"' . devsign_link_attrs( $url ) . ( $real ? '' : ' tabindex="-1"' ) . '>' . $image . '</a>' : $image;
			},
			'marquee--clients'
		);
		?>
	</div>
</section>
