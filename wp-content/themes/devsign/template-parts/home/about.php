<?php
/**
 * About: two photos beside the introduction and the figures.
 *
 * @package Devsign
 */

// The About page already shows the figures at the top, and "More about us" would lead to itself.
$is_about = is_page_template( 'page-templates/about.php' );
$stats    = $is_about ? array() : (array) devsign_option( 'about_stats' );
$photos   = array_filter(
	array_map(
		static function ( $key ) {
			return devsign_image( devsign_option( $key ), 'large', array( 'sizes' => '(max-width:991px) 45vw, 300px' ) );
		},
		array( 'about_image2', 'about_image4' )
	)
);
$label    = devsign_option( $is_about ? 'about_label2' : 'about_label1' );
$url      = devsign_url( devsign_option( $is_about ? 'about_url2' : 'about_url1' ) );
?>
<section class="section about" id="about">
	<div class="container about__grid<?php echo $photos ? '' : ' about__grid--text'; ?>">
		<div class="about__copy">
			<?php devsign_section_eyebrow( 'about' ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'about_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<p class="about__statement"><?php echo devsign_heading( devsign_option( 'about_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<div class="about__text"><?php echo devsign_kses( devsign_option( 'about_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php if ( $stats ) : ?>
			<ul class="about__stats">
				<?php foreach ( $stats as $stat ) : ?>
					<li>
						<strong class="about__number"><?php echo esc_html( $stat['number'] . $stat['suffix'] ); ?></strong>
						<span class="about__label"><?php echo esc_html( $stat['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
			<?php devsign_button( $label, $url, array( 'class' => 'btn--line' ) ); ?>
		</div>
		<?php if ( $photos ) : ?>
			<div class="about__photos about__photos--<?php echo count( $photos ); ?>"><?php echo implode( '', $photos ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php endif; ?>
	</div>
</section>
