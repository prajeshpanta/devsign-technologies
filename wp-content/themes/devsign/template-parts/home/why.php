<?php
/**
 * Reasons to choose Devsign. Shown on the About page.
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
		<?php devsign_section_head( 'why', true, true ); ?>
		<ul class="why__grid">
			<?php foreach ( $items as $item ) : ?>
				<li class="why-card" data-reveal>
					<span class="why-card__icon" aria-hidden="true"><?php echo devsign_icon( empty( $item['icon'] ) ? 'circle-check' : $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3 class="why-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<p class="why-card__text"><?php echo devsign_kses( $item['text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
