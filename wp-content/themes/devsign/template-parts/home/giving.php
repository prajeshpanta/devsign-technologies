<?php
/**
 * Giving back: events and organisations the company supports. Shown on the About page; texts in Site Settings → About page.
 *
 * @package Devsign
 */

$items = array_filter( (array) devsign_option( 'giving_items' ), static fn( $item ) => ! empty( $item['title'] ) );
if ( ! $items ) {
	return;
}
$photo = devsign_image( devsign_option( 'giving_image' ), 'large', array( 'class' => 'giving__photo', 'loading' => 'lazy', 'sizes' => '(max-width:991px) 90vw, 540px' ) );
?>
<section class="section section--tint giving" id="giving-back">
	<div class="container giving__grid">
		<div class="giving__intro">
			<?php devsign_label( devsign_option( 'giving_eyebrow' ), devsign_option( 'giving_icon' ) ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'giving_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php if ( devsign_option( 'giving_text' ) ) : ?>
				<p class="giving__text"><?php echo devsign_kses( devsign_option( 'giving_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<ul class="giving__list">
			<?php
			foreach ( $items as $item ) :
				$logo = devsign_image( $item['logo'] ?? 0, 'medium', array( 'alt' => '', 'sizes' => '116px' ) );
				$link = devsign_url( $item['url'] ?? '' );
				?>
				<li class="cause" data-reveal>
					<span class="cause__icon<?php echo $logo ? ' cause__icon--logo' : ''; ?>" aria-hidden="true"><?php echo $logo ? $logo : devsign_icon( empty( $item['icon'] ) ? 'handshake' : $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<div>
						<h3 class="cause__name">
							<?php if ( $link ) : ?>
								<a href="<?php echo esc_url( $link ); ?>"<?php echo devsign_link_attrs( $link ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $item['title'] ); ?><?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
							<?php else : ?>
								<?php echo esc_html( $item['title'] ); ?>
							<?php endif; ?>
						</h3>
						<?php if ( ! empty( $item['tag'] ) ) : ?>
							<p class="cause__tag"><?php echo esc_html( $item['tag'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $item['text'] ) ) : ?>
							<p class="cause__text"><?php echo devsign_kses( $item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
