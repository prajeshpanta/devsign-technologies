<?php
/**
 * About: a video or large photo and two small photos beside the introduction. The home page adds the counters, the About page a longer text.
 *
 * @package Devsign
 */

// The About page already shows the counters at the top, and its first button would lead to itself.
$is_about = is_page_template( 'page-templates/about.php' );
$stats    = $is_about ? array() : (array) devsign_option( 'about_stats' );
$intro    = $is_about ? devsign_option( 'about_page_intro' ) : '';
$story    = $is_about ? devsign_option( 'about_page_story' ) : '';
$video    = (int) devsign_option( 'about_video' );
$video    = $video && wp_attachment_is( 'video', $video ) ? $video : 0;
$photos   = '';
foreach ( array( 'about_image2', 'about_image1', 'about_image4' ) as $i => $key ) {
	if ( $video && ! $i ) {
		continue; // The video stands in its place.
	}
	$photos .= devsign_image( devsign_option( $key ), 'full', array( 'class' => 'about__photo', 'sizes' => $i ? '(max-width:991px) 45vw, 290px' : '(max-width:991px) 90vw, 590px' ) );
}
?>
<section class="section about<?php echo $is_about ? ' about--page' : ''; ?>" id="about">
	<div class="container about__grid<?php echo $video || $photos ? '' : ' about__grid--text'; ?>">
		<div class="about__copy">
			<?php devsign_label( devsign_option( $is_about ? 'about_page_label' : 'about_eyebrow' ), devsign_option( 'about_icon' ) ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( $is_about ? 'about_page_heading' : 'about_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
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
		<?php if ( $video || $photos ) : ?>
		<div class="about__photos">
			<?php if ( $video ) : ?>
				<div class="film" data-film>
					<?php echo devsign_image( devsign_option( 'about_video_poster' ), 'full', array( 'class' => 'film__poster', 'alt' => '', 'sizes' => '(max-width:991px) 90vw, 700px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<video class="film__video" src="<?php echo esc_url( wp_get_attachment_url( $video ) ); ?>" aria-label="<?php echo esc_attr( devsign_option( 'about_video_label' ) ); ?>" width="1280" height="720" preload="none" muted loop playsinline controls></video>
					<div class="film__controls">
						<button class="reel__pause" type="button" data-film-play aria-label="<?php esc_attr_e( 'Play', 'devsign' ); ?>" data-play="<?php esc_attr_e( 'Play', 'devsign' ); ?>" data-pause="<?php esc_attr_e( 'Pause', 'devsign' ); ?>"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path class="film__icon-pause" d="M7 5h3.500v14H7zM13.500 5H17v14h-3.500z"/><path class="film__icon-play" d="M8 5v14l11-7z"/></svg></button>
						<div class="film__sound">
						<input class="film__volume" type="range" min="0" max="100" step="5" value="0" aria-label="<?php esc_attr_e( 'Volume', 'devsign' ); ?>" data-film-volume>
						<button class="reel__pause" type="button" data-film-sound aria-label="<?php esc_attr_e( 'Sound', 'devsign' ); ?>" aria-pressed="false"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9.500v5h3.500L12 18.500v-13L7.500 9.500z" fill="currentColor"/><path class="film__icon-off" d="m16 9.500 5 5m0-5-5 5"/><path class="film__icon-on" d="M15.500 9a4.200 4.200 0 0 1 0 6M18 6.500a7.800 7.800 0 0 1 0 11"/></svg></button>
						</div>
					</div>
				</div>
			<?php endif; ?>
			<?php echo $photos; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<?php endif; ?>
	</div>
</section>
