<?php
/**
 * Services overview on a dark panel.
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
<section class="services" id="services">
	<div class="panel__inner">
		<?php devsign_section_head( 'services', true, true ); ?>
		<ul class="service-cards">
			<?php
			foreach ( $items as $i => $item ) {
				get_template_part( 'template-parts/service-card', null, array( 'post' => $item, 'number' => $i + 1 ) );
			}
			?>
		</ul>
		<?php if ( devsign_option( 'services_label2' ) ) : ?>
			<div class="services__buttons">
				<?php devsign_button( devsign_option( 'services_label2' ), get_post_type_archive_link( 'ds_service' ), array( 'class' => 'btn--brand btn--large', 'icon' => 'arrow-up-right' ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
