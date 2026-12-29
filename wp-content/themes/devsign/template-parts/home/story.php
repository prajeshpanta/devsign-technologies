<?php
/**
 * Origin story: the idea behind the name and the milestones on a line. Shown on the About page; texts in Site Settings → About page.
 *
 * @package Devsign
 */

$lead  = devsign_option( 'story_lead' );
$text  = devsign_option( 'story_text' );
$close = devsign_option( 'story_close' );
$end   = devsign_option( 'story_end' );
$items = array_filter( (array) devsign_option( 'story_items' ), static fn( $item ) => ! empty( $item['title'] ) );
if ( ! $items && ! $lead && ! $text ) {
	return;
}
?>
<section class="section story" id="story">
	<div class="container">
		<div class="section-head section-head--center">
			<?php devsign_label( devsign_option( 'story_eyebrow' ), devsign_option( 'story_icon' ) ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'story_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		</div>
		<?php if ( $lead || $text ) : ?>
			<div class="story__intro">
				<?php if ( $lead ) : ?>
					<div class="story__lead" data-reveal>
						<span class="story__mark" aria-hidden="true"><?php echo devsign_icon( 'line-sprout' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<p><?php echo devsign_heading( $lead ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					</div>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<div class="story__text" data-reveal><?php echo wpautop( devsign_kses( $text ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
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
		<?php if ( $close || $end ) : ?>
			<div class="story__close" data-reveal>
				<?php echo $close ? '<p>' . devsign_kses( $close ) . '</p>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo $end ? '<p class="story__end">' . devsign_heading( $end ) . '</p>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php endif; ?>
	</div>
</section>
