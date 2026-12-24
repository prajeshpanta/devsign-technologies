<?php
/**
 * Frequently asked questions.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_faq' );
if ( ! $items ) {
	return;
}
$email = devsign_option( 'email' );
get_template_part( 'template-parts/cta', null, array( 'panel' => true ) );
?>
<section class="section faq" id="faq">
	<div class="container faq__grid">
		<div class="faq__intro" data-reveal>
			<?php devsign_eyebrow( devsign_option( 'faq_eyebrow' ), devsign_option( 'faq_icon' ) ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'faq_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="faq__text"><?php echo devsign_kses( devsign_option( 'faq_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<p class="faq__note"><?php echo esc_html( devsign_option( 'faq_note' ) ); ?></p>
			<?php devsign_button( devsign_option( 'faq_label' ), $email ? 'mailto:' . $email : devsign_meeting_url(), array( 'class' => 'btn--brand', 'icon' => 'mail-outline' ) ); ?>
		</div>
		<?php
		devsign_accordion(
			array_map(
				static function ( $item ) {
					return array( get_the_title( $item ), do_blocks( $item->post_content ) );
				},
				$items
			)
		);
		?>
	</div>
</section>
