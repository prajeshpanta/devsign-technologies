<?php
/**
 * Closing banner, with technology logos circling a code icon.
 * Shown once per page: above the FAQ, or above the footer on pages without one.
 * On the services pages only when switched on in Site Settings.
 *
 * @package Devsign
 */

if ( did_action( 'devsign_cta' ) || ! devsign_option( 'cta_show' ) || ! devsign_option( 'cta_heading' ) || is_page_template( 'page-templates/contact.php' ) || is_singular( 'ds_job' ) ) {
	return;
}
$is_service = is_singular( 'ds_service' ) || is_post_type_archive( 'ds_service' );
if ( $is_service && ! devsign_option( 'services_cta' ) ) {
	return;
}
do_action( 'devsign_cta' );
$logos = array_filter( wp_parse_id_list( devsign_option( 'cta_logos' ) ), 'wp_attachment_is_image' );
if ( ! $logos ) {
	$logos = array_slice( array_filter( array_map( 'get_post_thumbnail_id', devsign_items( 'ds_tech' ) ) ), 1, 7 );
}
$logos  = array_slice( $logos, 0, 15 );
$first  = count( $logos ) > 9 ? 3 : 2;
$second = max( 1, (int) floor( ( count( $logos ) - $first ) / 2 ) );
$rings  = array_filter( array( array_slice( $logos, 0, $first ), array_slice( $logos, $first, $second ), array_slice( $logos, $first + $second ) ) );
?>
<section class="cta panel<?php echo empty( $args['panel'] ) ? ' cta--end' : ''; ?>">
	<div class="panel__inner cta__grid">
		<div class="cta__copy" data-reveal>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'cta_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="cta__text"><?php echo devsign_kses( devsign_option( 'cta_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php devsign_button( devsign_option( 'cta_label' ), devsign_meeting_url(), array( 'class' => 'btn--brand btn--large', 'icon' => 'arrow-up-right' ) ); ?>
		</div>
		<div class="orbit" aria-hidden="true">
			<?php foreach ( $rings as $n => $ring ) : ?>
				<div class="orbit__ring orbit__ring--<?php echo (int) $n + 1; ?>">
					<?php foreach ( $ring as $i => $logo ) : ?>
						<span class="orbit__arm" style="--a:<?php echo (int) round( 360 / count( $ring ) * $i + $n * 50 ); ?>deg"><span class="orbit__logo"><?php echo devsign_image( $logo, 'medium', array( 'alt' => '', 'loading' => 'eager', 'sizes' => '60px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></span>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<span class="orbit__core"><?php echo devsign_icon( 'code' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		</div>
	</div>
</section>
