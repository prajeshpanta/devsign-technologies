<?php
/**
 * Announcement in front of the home page: a poster with a close button. The script opens it every time the website is opened.
 * Site Settings → Popup.
 *
 * @package Devsign
 */

$image = absint( devsign_option( 'popup_image' ) );
$until = devsign_option( 'popup_until' );
$end   = $until ? date_create_immutable( $until . ' 23:59:59', wp_timezone() ) : false;
if ( ! devsign_option( 'popup_show' ) || ! $image || ! wp_attachment_is_image( $image ) || ( $end && $end->getTimestamp() < time() ) ) {
	return;
}
$url    = devsign_option( 'popup_link' );
$url2   = devsign_option( 'popup_link2' );
$label  = $url ? devsign_option( 'popup_button' ) : '';
$label2 = $url2 ? devsign_option( 'popup_button2' ) : '';
$title  = devsign_option( 'popup_title' );
$poster = devsign_image( $image, 'full', array( 'class' => 'popup__image', 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 520px) 94vw, 480px' ) );
?>
<dialog class="popup" data-popup data-until="<?php echo $end ? (int) $end->getTimestamp() : ''; ?>" aria-label="<?php echo esc_attr( $title ? $title : __( 'Announcement', 'devsign' ) ); ?>">
	<div class="popup__card" tabindex="-1" autofocus>
		<div class="popup__head">
			<p class="popup__title"><?php echo esc_html( $title ); ?></p>
			<button class="popup__close" type="button" data-popup-close aria-label="<?php esc_attr_e( 'Close', 'devsign' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
		</div>
		<?php if ( $url ) : ?>
			<a class="popup__poster" href="<?php echo esc_url( $url ); ?>"<?php echo devsign_link_attrs( $url ); // phpcs:ignore WordPress.Security.EscapeOutput ?> tabindex="-1"><?php echo $poster; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		<?php else : ?>
			<div class="popup__poster"><?php echo $poster; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php endif; ?>
		<?php if ( $label || $label2 ) : ?>
			<div class="popup__foot">
				<?php
				// The last button is the main one.
				devsign_button( $label, $url, array( 'class' => $label2 ? 'btn--ghost' : 'btn--brand', 'icon' => $label2 ? '' : 'arrow-up-right' ) );
				devsign_button( $label2, $url2, array( 'class' => 'btn--brand', 'icon' => 'arrow-up-right' ) );
				?>
			</div>
		<?php endif; ?>
	</div>
</dialog>
