<?php
/**
 * Origin story: the idea behind the name and the milestones on a line. Shown on the About page; texts in Site Settings → About page.
 *
 * @package Devsign
 */

$items = array_filter( (array) devsign_option( 'story_items' ), static fn( $item ) => ! empty( $item['title'] ) );
if ( ! $items && ! devsign_option( 'story_text' ) ) {
	return;
}
?>
<section class="section story" id="story">
	<div class="container">
		<div class="section-head section-head--center">
			<?php devsign_label( devsign_option( 'story_eyebrow' ), devsign_option( 'story_icon' ) ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'story_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php if ( devsign_option( 'story_text' ) ) : ?>
				<div class="section-head__text"><?php echo wpautop( devsign_kses( devsign_option( 'story_text' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<ol class="story__line">
				<?php foreach ( $items as $item ) : ?>
					<li class="story__step" data-reveal>
						<p class="story__year"><?php echo esc_html( $item['year'] ?? '' ); ?></p>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo devsign_kses( $item['text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>
