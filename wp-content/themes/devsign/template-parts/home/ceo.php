<?php
/**
 * Message from the CEO. Shown on the About page.
 *
 * @package Devsign
 */

$quote   = devsign_option( 'quote_text' );
$message = devsign_option( 'ceo_message' );
if ( ! $quote && ! $message ) {
	return;
}
$photo = devsign_image( devsign_option( 'quote_photo' ), 'medium_large', array( 'alt' => devsign_option( 'quote_name' ), 'sizes' => '(max-width:767px) 220px, 330px' ) );
?>
<section class="section ceo" id="ceo-message" aria-labelledby="ceo-title">
	<div class="container">
		<div class="section-head section-head--center" data-reveal><div>
			<?php devsign_eyebrow( devsign_option( 'ceo_eyebrow' ), devsign_option( 'ceo_icon' ) ); ?>
			<h2 class="headline" id="ceo-title"><?php echo devsign_heading( devsign_option( 'ceo_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		</div></div>
		<figure class="ceo__card<?php echo $photo ? '' : ' ceo__card--text'; ?>" data-reveal>
			<?php if ( $photo ) : ?>
				<div class="ceo__portrait">
					<span class="ceo__ring" aria-hidden="true"></span>
					<div class="ceo__photo"><?php echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<span class="ceo__mark" aria-hidden="true"><?php echo devsign_icon( 'quote-left' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</div>
			<?php endif; ?>
			<div class="ceo__copy">
				<blockquote>
					<?php if ( $quote ) : ?>
						<p class="ceo__lead"><?php echo devsign_kses( $quote ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php endif; ?>
					<div class="ceo__message"><?php echo wpautop( devsign_kses( $message ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				</blockquote>
				<figcaption class="ceo__author">
					<strong><?php echo esc_html( devsign_option( 'quote_name' ) ); ?></strong>
					<span><?php echo esc_html( devsign_option( 'quote_role' ) ); ?></span>
				</figcaption>
			</div>
		</figure>
	</div>
</section>
