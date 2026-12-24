<?php
/**
 * Frequently asked questions.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_faq' );
if ( ! $items ) {
	return;
}
get_template_part( 'template-parts/cta', null, array( 'panel' => true ) );
?>
<section class="section faq" id="faq">
	<div class="container">
		<?php
		devsign_section_head( 'faq', true, true );
		devsign_accordion(
			array_map(
				static function ( $item ) {
					return array( get_the_title( $item ), do_blocks( $item->post_content ) );
				},
				$items
			)
		);
		?>
	</div>
</section>
