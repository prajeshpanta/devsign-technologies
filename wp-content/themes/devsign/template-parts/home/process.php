<?php
/**
 * Working process: numbered steps in the order of the Process Steps list.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_step' );
if ( ! $items ) {
	return;
}
$photo = devsign_image( devsign_option( 'process_image' ), 'large', array( 'class' => 'process__photo' ) );
?>
<section class="section section--tint process" id="process">
	<div class="container process__grid">
		<div class="process__intro">
			<?php
			devsign_section_head( 'process' );
			echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</div>
		<ol class="steps">
			<?php foreach ( $items as $i => $item ) : ?>
				<li class="step">
					<span class="step__number" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
					<h3 class="step__title"><?php echo esc_html( get_the_title( $item ) ); ?></h3>
					<p class="step__text"><?php echo devsign_kses( $item->post_excerpt ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
