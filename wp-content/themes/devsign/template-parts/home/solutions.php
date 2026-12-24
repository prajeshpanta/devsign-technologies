<?php
/**
 * Solutions: one card per audience. The card under the pointer is highlighted.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_solution' );
if ( ! $items ) {
	return;
}
?>
<section class="section solutions" id="solutions">
	<div class="container">
		<?php devsign_section_head( 'solutions', true, true ); ?>
		<ul class="sol-grid<?php echo 0 === count( $items ) % 4 ? ' sol-grid--4' : ''; ?>">
			<?php
			foreach ( $items as $item ) :
				$name  = get_the_title( $item );
				$label = devsign_meta( 'label', $item->ID );
				$url   = devsign_url( devsign_meta( 'url', $item->ID ), devsign_meeting_url() );
				?>
				<li class="sol-card">
					<span class="sol-card__icon" aria-hidden="true"><?php echo devsign_post_icon( $item, 'media-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3 class="sol-card__title"><?php echo esc_html( $name ); ?></h3>
					<p class="sol-card__text"><?php echo devsign_kses( $item->post_excerpt ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php if ( $label && $url ) : ?>
						<a class="sol-card__link" href="<?php echo esc_url( $url ); ?>"<?php echo devsign_link_attrs( $url ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
							<?php echo esc_html( $label ); ?><span class="screen-reader-text">: <?php echo esc_html( $name ); ?></span>
							<span class="sol-card__arrow"><?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						</a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
