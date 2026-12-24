<?php
/**
 * Closing banner, with technology logos circling the Devsign mark.
 * Shown once per page: above the FAQ, or above the footer on pages without one.
 * On the services pages only when switched on in Site Settings.
 *
 * @package Devsign
 */

if ( did_action( 'devsign_cta' ) || ! devsign_option( 'cta_show' ) || ! devsign_option( 'cta_heading' ) || is_page_template( 'page-templates/contact.php' ) ) {
	return;
}
$is_service = is_singular( 'ds_service' ) || is_post_type_archive( 'ds_service' );
if ( $is_service && ! devsign_option( 'services_cta' ) ) {
	return;
}
do_action( 'devsign_cta' );
$logos = array_slice( array_values( array_filter( devsign_items( 'ds_tech' ), 'has_post_thumbnail' ) ), 1, 7 );
$rings = array( array_slice( $logos, 0, 2 ), array_slice( $logos, 2, 2 ), array_slice( $logos, 4, 3 ) );
?>
<section class="cta panel<?php echo empty( $args['panel'] ) ? ' cta--end' : ''; ?>">
	<div class="container cta__grid">
		<div class="cta__copy" data-reveal>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'cta_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="cta__text"><?php echo devsign_kses( devsign_option( 'cta_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php devsign_button( devsign_option( 'cta_label' ), devsign_meeting_url(), array( 'class' => 'btn--brand btn--large' ) ); ?>
		</div>
		<div class="orbit" aria-hidden="true">
			<?php foreach ( $rings as $n => $ring ) : ?>
				<div class="orbit__ring orbit__ring--<?php echo (int) $n + 1; ?>">
					<?php foreach ( $ring as $i => $item ) : ?>
						<span class="orbit__arm" style="--a:<?php echo (int) round( 360 / count( $ring ) * $i + $n * 50 ); ?>deg"><span class="orbit__logo"><?php echo devsign_logo_image( $item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></span>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<svg class="orbit__mark" viewBox="0 0 201 178" focusable="false"><path fill="#50d16c" d="M14 0H141.500L201 93.500 134.500 178Z"/><path fill="#46a9ec" d="M67 80 134.500 178H0Z"/></svg>
		</div>
	</div>
</section>
