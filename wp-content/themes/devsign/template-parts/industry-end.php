<?php
/**
 * Closing banner of the industry pages, in the colours of the logo.
 *
 * @package Devsign
 */

if ( ! devsign_option( 'industries_end_heading' ) ) {
	return;
}
do_action( 'devsign_cta' ); // The general banner stays away: one is enough.
$industry = isset( $args['industry'] ) ? $args['industry'] : null;
?>
<section class="panel cta--end ind-end">
	<div class="panel__inner">
		<h2 class="headline"><?php echo devsign_heading( devsign_option( 'industries_end_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<p class="ind-end__text"><?php echo devsign_kses( devsign_option( 'industries_end_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<div class="ind-end__buttons">
			<?php
			devsign_button( devsign_option( 'industries_end_label1' ), devsign_industry_contact( $industry ), array( 'class' => 'btn--night btn--large', 'icon' => 'arrow-up-right', 'quote' => $industry ? html_entity_decode( get_the_title( $industry ), ENT_QUOTES, 'UTF-8' ) : '' ) );
			devsign_button( devsign_option( 'industries_end_label2' ), devsign_meeting_url(), array( 'class' => 'btn--clear btn--large' ) );
			?>
		</div>
	</div>
</section>
