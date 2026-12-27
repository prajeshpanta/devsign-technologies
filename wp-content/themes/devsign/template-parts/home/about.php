<?php
/**
 * About: three photos beside the introduction. The home page adds the counters, the About page a longer text.
 *
 * @package Devsign
 */

// The About page already shows "About Us" and the counters at the top, and its first button would lead to itself.
$is_about = is_page_template( 'page-templates/about.php' );
$stats    = $is_about ? array() : (array) devsign_option( 'about_stats' );
$intro    = $is_about ? devsign_option( 'about_page_intro' ) : '';
$story    = $is_about ? devsign_option( 'about_page_story' ) : '';
$points   = $is_about ? array_filter( (array) devsign_option( 'about_page_points' ), static fn( $item ) => ! empty( $item['title'] ) ) : array();
$photos   = '';
foreach ( array( 'about_image2', 'about_image1', 'about_image4' ) as $i => $key ) {
	$photos .= devsign_image( devsign_option( $key ), 'full', array( 'class' => 'about__photo', 'sizes' => $i ? '(max-width:991px) 45vw, 290px' : '(max-width:991px) 90vw, 590px' ) );
}
?>
<section class="section about<?php echo $is_about ? ' about--page' : ''; ?>" id="about">
	<div class="container about__grid<?php echo $photos ? '' : ' about__grid--text'; ?>">
		<div class="about__copy">
			<?php devsign_label( devsign_option( $is_about ? 'hero_tagline' : 'about_eyebrow' ), devsign_option( $is_about ? 'hero_tagline_icon' : 'about_icon' ) ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'about_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<p class="about__statement"><?php echo devsign_heading( $intro ? $intro : devsign_option( 'about_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<div class="about__text"><?php echo $story ? wpautop( devsign_kses( $story ) ) : devsign_kses( devsign_option( 'about_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php if ( $stats ) : ?>
			<ul class="about__stats">
				<?php foreach ( $stats as $stat ) : ?>
					<li>
						<?php if ( ! empty( $stat['icon'] ) ) : ?>
							<span class="about__stat-icon"><?php echo devsign_icon( $stat['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<?php endif; ?>
						<strong class="about__number"><span data-count="<?php echo esc_attr( $stat['number'] ); ?>"><?php echo esc_html( $stat['number'] ); ?></span><?php echo esc_html( $stat['suffix'] ); ?></strong>
						<span class="about__label"><?php echo esc_html( $stat['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
			<div class="about__buttons">
				<?php
				if ( ! $is_about ) {
					devsign_button( devsign_option( 'about_label1' ), devsign_url( devsign_option( 'about_url1' ) ), array( 'class' => 'btn--brand', 'icon' => 'arrow-up-right' ) );
				}
				devsign_button( devsign_option( 'about_label2' ), devsign_url( devsign_option( 'about_url2' ) ), array( 'class' => 'btn--line' ) );
				?>
			</div>
		</div>
		<?php echo $photos ? '<div class="about__photos">' . $photos . '</div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $points ) : ?>
		<ul class="about__points">
			<?php foreach ( $points as $item ) : ?>
				<li>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo devsign_kses( $item['text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>
	</div>
</section>
