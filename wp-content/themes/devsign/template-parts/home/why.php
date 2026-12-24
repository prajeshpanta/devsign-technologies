<?php
/**
 * Reasons to choose Devsign. Shown on the About page.
 * The first and last of every six cards are wide and can carry a short path of steps.
 *
 * @package Devsign
 */

$items = array_values( array_filter( (array) devsign_option( 'why_items' ), static fn( $item ) => ! empty( $item['title'] ) ) );
if ( ! $items ) {
	return;
}
?>
<section class="section why" id="why-devsign">
	<div class="container">
		<?php devsign_section_head( 'why', true ); ?>
		<ul class="why__grid">
			<?php
			foreach ( $items as $i => $item ) :
				$wide  = in_array( $i % 6, array( 0, 5 ), true );
				$steps = $wide ? array_filter( array_map( 'trim', explode( "\n", $item['steps'] ?? '' ) ) ) : array();
				?>
				<li class="why-card<?php echo $wide ? ' why-card--wide' : ''; ?><?php echo $steps ? ' why-card--path' : ''; ?>" data-reveal>
					<span class="why-card__icon" aria-hidden="true"><?php echo devsign_icon( $item['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3 class="why-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<p class="why-card__text"><?php echo devsign_kses( $item['text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php if ( $steps ) : ?>
						<ol class="why-path">
							<?php foreach ( $steps as $step ) : ?>
								<li><?php echo esc_html( $step ); ?></li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
