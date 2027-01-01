<?php
/**
 * Announcements in front of the page: a picture, a message or both, with a close button. Popups menu; the script opens them.
 *
 * @package Devsign
 */

if ( ! class_exists( 'Devsign_Popups' ) ) {
	return;
}
$popups  = Devsign_Popups::current();
$preview = (bool) Devsign_Popups::previewed();
foreach ( $popups as $popup ) :
	$url    = devsign_url( devsign_meta( 'link', $popup->ID ) );
	$url2   = devsign_url( devsign_meta( 'link2', $popup->ID ) );
	$label  = $url ? devsign_meta( 'button', $popup->ID ) : '';
	$label2 = $url2 ? devsign_meta( 'button2', $popup->ID ) : '';
	$title  = get_the_title( $popup );
	$image  = get_post_thumbnail_id( $popup );
	$meta   = $image ? wp_get_attachment_metadata( $image ) : array();
	$ratio  = ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ? round( $meta['width'] / $meta['height'], 4 ) : 0.8;
	// A single popup is loaded at once. Of several, only the one that opens is.
	$poster = devsign_image( $image, 'full', array( 'class' => 'popup__image', 'decoding' => 'async', 'sizes' => $ratio > 1.1 ? '(max-width: 720px) 94vw, 680px' : '(max-width: 520px) 94vw, 480px' ) + ( 1 === count( $popups ) ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array( 'loading' => 'lazy' ) ) );
	$text   = trim( $popup->post_excerpt );
	$class  = 'popup' . ( $poster ? ( $ratio > 1.1 ? ' popup--wide' : '' ) : ' popup--text' ) . ( $poster && $text ? ' popup--both' : '' );
	?>
<dialog class="<?php echo esc_attr( $class ); ?>" style="--ratio:<?php echo esc_attr( $ratio ); ?>" data-popup="<?php echo (int) $popup->ID; ?>" data-often="<?php echo esc_attr( $preview ? 'always' : devsign_meta( 'often', $popup->ID ) ); ?>" data-until="<?php echo $preview ? '' : esc_attr( Devsign_Popups::end( $popup->ID ) ?: '' ); ?>" data-mode="<?php echo esc_attr( devsign_option( 'popup_mode' ) ); ?>" aria-label="<?php echo esc_attr( $title ? $title : __( 'Announcement', 'devsign' ) ); ?>">
	<div class="popup__card" tabindex="-1" autofocus>
		<div class="popup__head">
			<p class="popup__title"><?php echo esc_html( $title ); ?></p>
			<button class="popup__close" type="button" data-popup-close aria-label="<?php esc_attr_e( 'Close', 'devsign' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
		</div>
		<div class="popup__body">
			<?php if ( $poster && $url ) : ?>
				<a class="popup__poster" href="<?php echo esc_url( $url ); ?>"<?php echo devsign_link_attrs( $url ); // phpcs:ignore WordPress.Security.EscapeOutput ?> tabindex="-1"><?php echo $poster; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php elseif ( $poster ) : ?>
				<div class="popup__poster"><?php echo $poster; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<div class="popup__text"><?php echo wpautop( devsign_kses( $text ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</div>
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
<?php endforeach; ?>
