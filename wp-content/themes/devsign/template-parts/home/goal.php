<?php
/**
 * Our goal. Shown on the About page; texts in Site Settings → About page.
 *
 * @package Devsign
 */

$items = array_filter( (array) devsign_option( 'goal_items' ), static fn( $item ) => ! empty( $item['title'] ) );
if ( ! devsign_option( 'goal_heading' ) ) {
	return;
}
?>
<section class="panel goal" id="goal">
	<div class="panel__inner">
		<?php devsign_section_head( 'goal', true, true ); ?>
		<?php if ( $items ) : ?>
			<ul class="goal__list">
				<?php foreach ( $items as $item ) : ?>
					<li class="goal__item" data-reveal>
						<span class="goal__icon" aria-hidden="true"><?php echo devsign_icon( $item['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo devsign_kses( $item['text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
