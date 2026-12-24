<?php
/**
 * Services overview: a plain list of links.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_service' );
if ( ! $items ) {
	return;
}
$count = absint( devsign_option( 'services_count' ) );
$items = $count ? array_slice( $items, 0, $count ) : $items;
?>
<section class="section section--tint services" id="services">
	<div class="container">
		<?php devsign_section_head( 'services', true ); ?>
		<ul class="service-list">
			<?php
			foreach ( $items as $item ) {
				get_template_part( 'template-parts/service-row', null, array( 'post' => $item ) );
			}
			?>
		</ul>
		<?php if ( devsign_option( 'services_label2' ) ) : ?>
			<div class="services__buttons">
				<?php devsign_button( devsign_option( 'services_label2' ), get_post_type_archive_link( 'ds_service' ), array( 'class' => 'btn--brand' ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
