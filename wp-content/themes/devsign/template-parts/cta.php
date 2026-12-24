<?php
/**
 * Closing banner.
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
?>
<section class="cta panel<?php echo empty( $args['panel'] ) ? ' cta--end' : ''; ?>">
	<div class="cta__inner">
		<div class="cta__copy">
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'cta_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="cta__text"><?php echo devsign_kses( devsign_option( 'cta_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
		<?php devsign_button( devsign_option( 'cta_label' ), devsign_meeting_url(), array( 'class' => 'btn--brand btn--large' ) ); ?>
	</div>
</section>
