<?php
/**
 * Message from the CEO. The home page shows the opening sentence, the About page the whole message.
 *
 * @package Devsign
 */

$quote   = devsign_option( 'quote_text' );
$message = devsign_option( 'ceo_message' );
if ( ! $quote && ! $message ) {
	return;
}
$name  = devsign_option( 'quote_name' );
$photo = devsign_image( devsign_option( 'quote_photo' ), 'medium_large', array( 'alt' => $name, 'sizes' => '(max-width:767px) 180px, 280px' ) );
?>
<section class="section ceo" id="ceo-message" aria-label="<?php esc_attr_e( 'Message from the CEO', 'devsign' ); ?>">
	<div class="container">
		<figure class="ceo__quote<?php echo $photo ? '' : ' ceo__quote--text'; ?>" data-reveal>
			<?php if ( $photo ) : ?>
				<div class="ceo__photo"><?php echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
			<div class="ceo__copy">
				<svg class="ceo__mark" viewBox="0 0 54 38" aria-hidden="true"><path d="M0 0H23V23L15 38H4L11 23H0ZM31 0H54V23L46 38H35L42 23H31Z"/></svg>
				<blockquote>
					<?php if ( $quote ) : ?>
						<p class="ceo__lead"><?php echo devsign_kses( $quote ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php endif; ?>
					<?php if ( $message && ( ! $quote || ! is_front_page() ) ) : ?>
						<div class="ceo__message"><?php echo wpautop( devsign_kses( $message ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<?php endif; ?>
				</blockquote>
				<figcaption class="ceo__person">
					<strong><?php echo esc_html( $name ); ?></strong>
					<span><?php echo esc_html( devsign_option( 'quote_role' ) ); ?></span>
				</figcaption>
			</div>
		</figure>
	</div>
</section>
