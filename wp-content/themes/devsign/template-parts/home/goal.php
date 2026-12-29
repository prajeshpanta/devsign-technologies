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
		<div class="goal__top">
			<div>
				<?php devsign_label( devsign_option( 'goal_eyebrow' ), devsign_option( 'goal_icon' ) ); ?>
				<h2 class="headline"><?php echo devsign_heading( devsign_option( 'goal_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			</div>
			<div class="goal__copy" data-reveal>
				<p class="goal__lead"><?php echo devsign_heading( devsign_option( 'goal_lead' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<p class="goal__text"><?php echo devsign_kses( devsign_option( 'goal_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			</div>
		</div>
		<?php if ( $items ) : ?>
			<?php if ( devsign_option( 'goal_intro' ) ) : ?>
				<p class="goal__intro"><?php echo devsign_kses( devsign_option( 'goal_intro' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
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
