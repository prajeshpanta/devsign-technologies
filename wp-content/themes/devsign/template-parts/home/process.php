<?php
/**
 * Working process. Numbers and the animated diagram follow the step order.
 * The home page shows one large card per step, other pages the compact list.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_step' );
if ( ! $items ) {
	return;
}
if ( is_front_page() ) {
	get_template_part( 'template-parts/process-cards', null, array( 'steps' => $items ) );
	return;
}
$custom = devsign_image( devsign_option( 'process_image' ), 'large', array( 'alt' => '' ) );
?>
<section class="panel process" id="process">
	<div class="panel__inner process__grid">
		<div class="process__intro">
			<?php devsign_section_head( 'process', false, true ); ?>
			<div class="process__diagram" aria-hidden="true">
				<?php
				if ( $custom ) {
					echo $custom; // phpcs:ignore WordPress.Security.EscapeOutput
				} else {
					get_template_part( 'template-parts/process-diagram', null, array( 'steps' => $items ) );
				}
				?>
			</div>
		</div>
		<ol class="steps">
			<?php foreach ( $items as $i => $item ) : ?>
				<li class="step" data-reveal>
					<span class="step__number step__number--<?php echo esc_attr( devsign_meta( 'color', $item->ID ) ); ?>" aria-hidden="true"><?php echo esc_html( zeroise( $i + 1, 2 ) ); ?></span>
					<h3 class="step__title"><?php echo esc_html( get_the_title( $item ) ); ?></h3>
					<p class="step__text"><?php echo devsign_kses( $item->post_excerpt ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
