<?php
/**
 * Industries as a deck of cards in depth. The front card changes by itself, by dragging, with the arrows
 * or with the row of icons. Without JavaScript it is an ordinary row that scrolls sideways.
 *
 * @package Devsign
 */

$count = absint( devsign_option( 'industries_count' ) );
$items = devsign_items( 'ds_industry', $count ? $count : -1 );
if ( ! $items ) {
	return;
}
$total = zeroise( count( $items ), 2 );
$last  = count( $items );
?>
<section class="section industries" id="industries">
	<div class="container"><?php devsign_section_head( 'industries', true, true ); ?></div>
	<div class="deck" style="--half:<?php echo esc_attr( min( 3.4, count( $items ) / 2 ) ); ?>" data-deck role="group" aria-roledescription="<?php esc_attr_e( 'carousel', 'devsign' ); ?>" aria-label="<?php esc_attr_e( 'Industries', 'devsign' ); ?>">
		<ul class="deck__track">
			<?php
			foreach ( $items as $i => $item ) :
				// Start position: the first card in front, the last ones to its left.
				$offset    = $i > $last / 2 ? $i - $last : $i;
				$solutions = devsign_industry_solutions( $item->ID );
				?>
				<li class="deck__card" style="--o:<?php echo (int) $offset; ?>;--d:<?php echo (int) abs( $offset ); ?>">
					<div class="deck__face">
						<div class="deck__visual" aria-hidden="true">
							<span class="deck__rings"></span>
							<span class="deck__icon"><?php echo devsign_icon( devsign_meta( 'icon', $item->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<?php foreach ( array_slice( $solutions, 1, 3 ) as $n => $row ) : ?>
								<span class="deck__chip deck__chip--<?php echo (int) $n + 1; ?>"><?php echo devsign_icon( $row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<?php endforeach; ?>
							<span class="deck__number"><?php echo esc_html( zeroise( $i + 1, 2 ) . ' / ' . $total ); ?></span>
						</div>
						<h3 class="deck__title"><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
						<p class="deck__tagline"><?php echo esc_html( devsign_meta( 'tagline', $item->ID ) ); ?></p>
						<ul class="deck__list">
							<?php foreach ( array_slice( $solutions, 0, 3 ) as $row ) : ?>
								<li><?php echo devsign_icon( 'circle-check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $row['title'] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
						<span class="deck__more" aria-hidden="true"><?php echo esc_html( devsign_option( 'industries_open' ) ); ?><span class="deck__arrow"><?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></span>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="deck__controls">
			<button class="deck__button" type="button" data-deck-move="-1" aria-label="<?php esc_attr_e( 'Previous industry', 'devsign' ); ?>"><?php echo devsign_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<ul class="deck__dock">
				<?php foreach ( $items as $i => $item ) : ?>
					<li><button type="button" data-deck-go="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( get_the_title( $item ) ); ?>"<?php echo $i ? '' : ' aria-current="true"'; ?>><?php echo devsign_icon( devsign_meta( 'icon', $item->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button></li>
				<?php endforeach; ?>
			</ul>
			<button class="deck__button" type="button" data-deck-move="1" aria-label="<?php esc_attr_e( 'Next industry', 'devsign' ); ?>"><?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<button class="deck__button deck__pause" type="button" data-deck-pause aria-pressed="false" aria-label="<?php esc_attr_e( 'Stop the movement', 'devsign' ); ?>"><span></span></button>
		</div>
	</div>
	<div class="industries__end"><?php devsign_button( devsign_option( 'industries_button' ), get_post_type_archive_link( 'ds_industry' ), array( 'class' => 'btn--brand btn--large', 'icon' => 'arrow-up-right' ) ); ?></div>
</section>
