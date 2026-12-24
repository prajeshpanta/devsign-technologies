<?php
/**
 * About: photos set inside the Devsign mark beside the introduction and counters.
 *
 * @package Devsign
 */

$badge     = devsign_option( 'about_badge' );
$badge_url = devsign_url( devsign_option( 'about_badge_url' ) );
// The "about" links would lead to the page they are on.
$is_about  = is_page_template( 'page-templates/about.php' );
$stats     = $is_about ? array() : (array) devsign_option( 'about_stats' );
$photo     = static function ( $i, $sizes ) {
	return devsign_image( devsign_option( 'about_image' . $i ), 'large', array( 'sizes' => $sizes ) );
};
?>
<section class="section about" id="about">
	<div class="container about__grid">
		<div class="about__copy">
			<?php
			// The About page already shows "About Us" and the counters at the top.
			devsign_eyebrow( devsign_option( $is_about ? 'hero_tagline' : 'about_eyebrow' ), devsign_option( $is_about ? 'hero_tagline_icon' : 'about_icon' ) );
			?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'about_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<p class="about__statement" data-fill><?php echo devsign_heading( devsign_option( 'about_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<div class="about__text"><?php echo devsign_kses( devsign_option( 'about_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php if ( $stats ) : ?>
			<ul class="about__stats">
				<?php foreach ( $stats as $stat ) : ?>
					<li data-reveal>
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
					devsign_button( devsign_option( 'about_label1' ), devsign_url( devsign_option( 'about_url1' ) ), array( 'class' => 'btn--brand' ) );
				}
				devsign_button( devsign_option( 'about_label2' ), devsign_url( devsign_option( 'about_url2' ) ), array( 'class' => 'btn--line', 'icon' => '' ) );
				?>
			</div>
		</div>

		<div class="mark-stage" data-stage>
			<svg class="mark-stage__defs" width="0" height="0" aria-hidden="true" focusable="false"><defs>
				<clipPath id="mark-arrow" clipPathUnits="objectBoundingBox"><path d="M0.0270 0.0419Q0.0000 0.0000 0.0481 0.0000L0.6337 0.0000Q0.6818 0.0000 0.7077 0.0427L0.9742 0.4826Q1.0000 0.5253 0.9702 0.5650L0.6741 0.9603Q0.6444 1.0000 0.6174 0.9581Z"/></clipPath>
				<clipPath id="mark-triangle" clipPathUnits="objectBoundingBox"><path d="M0.4604 0.0758Q0.4981 0.0000 0.5361 0.0756L0.9620 0.9244Q1.0000 1.0000 0.9331 1.0000L0.0669 1.0000Q0.0000 1.0000 0.0378 0.9242Z"/></clipPath>
			</defs></svg>
			<svg class="mark-stage__ring" viewBox="0 0 600 600" aria-hidden="true" focusable="false"><circle cx="300" cy="300" r="292"/><circle class="mark-stage__dot" cx="300" cy="8" r="7"/><circle class="mark-stage__dot mark-stage__dot--blue" cx="300" cy="592" r="7"/></svg>
			<div class="mark-stage__layer mark-stage__arrow" style="--z:-6">
				<span class="mark-stage__edge"></span>
				<div class="mark-stage__photo"><?php echo $photo( 2, '(max-width:767px) 90vw, 560px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
			<div class="mark-stage__layer mark-stage__triangle" style="--z:4">
				<span class="mark-stage__edge"></span>
				<div class="mark-stage__photo"><?php echo $photo( 1, '(max-width:767px) 70vw, 380px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
			<svg class="mark-stage__line" viewBox="0 0 600 600" aria-hidden="true" focusable="false">
				<path class="mark-stage__stroke" pathLength="1" d="M264 580C318 606 362 590 348 562C336 540 308 556 322 580C338 606 402 598 410 546"/>
				<path class="mark-stage__tip" d="M399 556 411 541 421 557"/>
			</svg>
			<div class="mark-stage__layer snap snap--left" style="--z:12"><?php echo $photo( 4, '180px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="mark-stage__layer snap snap--right" style="--z:16"><?php echo $photo( 3, '180px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php foreach ( array_slice( devsign_items( 'ds_service' ), 0, 3 ) as $i => $service ) : ?>
				<a class="mark-stage__layer service-tag service-tag--<?php echo (int) $i + 1; ?>" style="--z:<?php echo 20 + 5 * (int) $i; ?>" href="<?php echo esc_url( get_permalink( $service ) ); ?>">
					<?php echo devsign_post_icon( $service, 'media-icon service-tag__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span><?php echo esc_html( get_the_title( $service ) ); ?></span>
				</a>
			<?php endforeach; ?>
			<?php if ( $badge ) : ?>
				<?php $tag = $badge_url && ! $is_about ? 'a' : 'div'; ?>
				<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="mark-stage__layer badge" style="--z:10"<?php echo 'a' === $tag ? ' href="' . esc_url( $badge_url ) . '" aria-label="' . esc_attr( $badge ) . '"' : ''; ?>>
					<svg class="badge__text" viewBox="0 0 143 143" aria-hidden="true" focusable="false">
						<defs><path id="badge-path" d="M71.5 71.5m0 56a56 56 0 1 1 .01 0"/></defs>
						<text textLength="344" lengthAdjust="spacing"><textPath href="#badge-path"><?php echo esc_html( mb_strtoupper( $badge ) ); ?></textPath></text>
					</svg>
					<span class="badge__icon"><?php echo devsign_icon( 'arrow-up-right', '', 2.2 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
			<?php endif; ?>
		</div>
	</div>
</section>
