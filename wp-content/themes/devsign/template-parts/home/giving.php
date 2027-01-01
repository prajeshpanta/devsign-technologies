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
$slides = array_values( array_filter( wp_parse_id_list( devsign_option( 'giving_slides' ) ), 'wp_attachment_is_image' ) );
$photo  = devsign_image( devsign_option( 'giving_image' ), 'large', array( 'class' => 'giving__photo', 'loading' => 'lazy', 'sizes' => '(max-width:991px) 90vw, 540px' ) );
?>
<section class="section section--tint giving" id="giving-back">
	<div class="container giving__grid">
		<div class="giving__intro">
			<?php devsign_label( devsign_option( 'giving_eyebrow' ), devsign_option( 'giving_icon' ) ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'giving_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php if ( devsign_option( 'giving_text' ) ) : ?>
				<p class="giving__text"><?php echo devsign_kses( devsign_option( 'giving_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( count( $slides ) > 1 ) : ?>
				<div class="reel" data-reel role="group" aria-roledescription="<?php esc_attr_e( 'slideshow', 'devsign' ); ?>" aria-label="<?php esc_attr_e( 'Photos of events we support', 'devsign' ); ?>">
					<?php foreach ( $slides as $i => $id ) : ?>
						<figure class="reel__slide<?php echo $i ? '' : ' is-active'; ?>"<?php echo $i ? ' aria-hidden="true"' : ''; ?>>
							<?php echo devsign_image( $id, 'large', array( 'loading' => 'lazy', 'sizes' => '(max-width:991px) 90vw, 700px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php if ( wp_get_attachment_caption( $id ) ) : ?>
								<figcaption><?php echo esc_html( wp_get_attachment_caption( $id ) ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
					<div class="reel__controls">
						<button class="reel__pause" type="button" aria-label="<?php esc_attr_e( 'Pause', 'devsign' ); ?>" data-play="<?php esc_attr_e( 'Play', 'devsign' ); ?>" data-pause="<?php esc_attr_e( 'Pause', 'devsign' ); ?>"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path class="reel__icon-pause" d="M7 5h3.500v14H7zM13.500 5H17v14h-3.500z"/><path class="reel__icon-play" d="M8 5v14l11-7z"/></svg></button>
						<div class="reel__bars">
							<?php foreach ( $slides as $i => $id ) : ?>
								<?php /* translators: 1: number of the photo, 2: number of photos. */ ?>
								<button type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Photo %1$d of %2$d', 'devsign' ), $i + 1, count( $slides ) ) ); ?>"<?php echo $i ? '' : ' aria-current="true"'; ?>><span></span></button>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php else : ?>
				<?php echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>
		</div>
		<ul class="giving__list" data-stack style="--n:<?php echo count( $items ); ?>">
			<?php
			foreach ( array_values( $items ) as $i => $item ) :
				$logo = devsign_image( $item['logo'] ?? 0, 'medium', array( 'alt' => '', 'sizes' => '260px' ) );
				$link = devsign_url( $item['url'] ?? '' );
				?>
				<li class="cause" style="--i:<?php echo (int) $i; ?>">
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
