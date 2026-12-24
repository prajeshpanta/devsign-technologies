<?php
/**
 * Hero: headline, introduction and one photo.
 *
 * @package Devsign
 */

$heading = devsign_option( 'hero_heading' );
$words   = array_values( array_filter( wp_list_pluck( (array) devsign_option( 'hero_typed' ), 'text' ) ) );
$longest = '';
foreach ( $words as $word ) {
	$longest = mb_strlen( $word ) > mb_strlen( $longest ) ? $word : $longest;
}
$photo   = devsign_image( devsign_option( 'about_image1' ), 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width:991px) 90vw, 500px' ) );
$url2    = devsign_url( devsign_option( 'hero_cta2_url' ) );
?>
<section class="hero">
	<div class="container hero__grid<?php echo $photo ? '' : ' hero__grid--text'; ?>">
		<div class="hero__copy">
			<?php devsign_eyebrow( devsign_option( 'hero_tagline' ) ); ?>
			<h1 class="hero__title" data-typed="<?php echo esc_attr( wp_json_encode( $words ) ); ?>">
				<span class="hero__sizer"><?php echo esc_html( $heading ); ?> <span class="hero__line"><span class="hero__word"><?php echo esc_html( $longest ); ?></span></span></span>
				<span class="hero__typed" aria-hidden="true" hidden><?php echo esc_html( $heading ); ?> <span class="hero__line"><span class="hero__word" data-typed-word></span></span></span>
			</h1>
			<div class="hero__lead"><?php echo devsign_kses( devsign_option( 'hero_lead' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="hero__cta">
				<?php devsign_button( devsign_option( 'hero_cta_label' ), devsign_url( devsign_option( 'hero_cta_url' ), devsign_meeting_url() ), array( 'class' => 'btn--brand btn--large' ) ); ?>
				<?php if ( $url2 && devsign_option( 'hero_cta2_label' ) ) : ?>
					<a class="text-link" href="<?php echo esc_url( $url2 ); ?>"<?php echo devsign_link_attrs( $url2 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( devsign_option( 'hero_cta2_label' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php echo $photo ? '<div class="hero__photo">' . $photo . '</div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>
