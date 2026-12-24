<?php
/**
 * Core values. Shown on the About page.
 *
 * @package Devsign
 */

$items = array_filter( (array) devsign_option( 'values_items' ), static fn( $item ) => ! empty( $item['title'] ) );
if ( ! $items ) {
	return;
}
?>
<section class="section values" id="values">
	<div class="container">
		<?php devsign_section_head( 'values', true, true ); ?>
		<ul class="values__list">
			<?php foreach ( $items as $item ) : ?>
				<li class="value" data-reveal>
					<span class="value__icon" aria-hidden="true"><?php echo devsign_icon( $item['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3 class="value__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( ! empty( $item['text'] ) ) : ?>
						<p class="value__lead"><?php echo devsign_kses( $item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $item['more'] ) ) : ?>
						<p class="value__text"><?php echo devsign_kses( $item['more'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
