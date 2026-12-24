<?php
/**
 * Hero: the value proposition beside a worked example of a business process,
 * set on the Devsign mark (work enters the notch and leaves at the point).
 *
 * @package Devsign
 */

$heading   = devsign_option( 'hero_heading' );
$words     = array_values( array_filter( wp_list_pluck( (array) devsign_option( 'hero_typed' ), 'text' ) ) );
$longest   = '';
foreach ( $words as $word ) {
	$longest = mb_strlen( $word ) > mb_strlen( $longest ) ? $word : $longest;
}
$flows     = array_values( array_filter( (array) devsign_option( 'hero_flows' ), static function ( $flow ) {
	return '' !== $flow['tab'] && '' !== $flow['steps'];
} ) );
$flow_note = devsign_option( 'hero_flow_note' );
?>
<section class="hero" data-glow>
	<div class="hero__grid-lines" aria-hidden="true"></div>
	<div class="container hero__grid">
		<div class="hero__copy">
			<?php devsign_eyebrow( devsign_option( 'hero_tagline' ), devsign_option( 'hero_tagline_icon' ), 'p', 'hero__tagline' ); ?>
			<h1 class="hero__title" data-typed="<?php echo esc_attr( wp_json_encode( $words ) ); ?>">
				<span class="hero__sizer"><?php echo esc_html( $heading ); ?> <span class="hero__line"><span class="hero__word"><?php echo esc_html( $longest ); ?></span></span></span>
				<span class="hero__typed" aria-hidden="true" hidden><?php echo esc_html( $heading ); ?> <span class="hero__line"><span class="hero__word" data-typed-word></span><span class="hero__cursor">|</span></span></span>
			</h1>
			<div class="hero__lead"><?php echo devsign_kses( devsign_option( 'hero_lead' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="hero__cta">
				<?php
				devsign_button( devsign_option( 'hero_cta_label' ), devsign_url( devsign_option( 'hero_cta_url' ), devsign_meeting_url() ), array( 'class' => 'btn--brand btn--large' ) );
				devsign_button( devsign_option( 'hero_cta2_label' ), devsign_url( devsign_option( 'hero_cta2_url' ) ), array( 'class' => 'btn--ghost btn--large', 'icon' => '' ) );
				?>
			</div>
		</div>

		<div class="hero__stage">
			<svg class="hero__mark" viewBox="0 0 201 178" aria-hidden="true" focusable="false">
				<defs>
					<linearGradient id="hero-mark-green" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#63dc80"/><stop offset="1" stop-color="#3fc561"/></linearGradient>
					<linearGradient id="hero-mark-blue" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2f93dc"/><stop offset="1" stop-color="#5ab6f3"/></linearGradient>
				</defs>
				<path class="hero__mark-green" fill="url(#hero-mark-green)" d="M14 0H141.500L201 93.500 134.500 178Z"/>
				<path class="hero__mark-blue" fill="url(#hero-mark-blue)" d="M67 80 134.500 178H0Z"/>
			</svg>
			<?php if ( $flows ) : ?>
				<div class="flow" data-flow>
					<div class="flow__bar">
						<?php if ( count( $flows ) > 1 ) : ?>
							<div class="flow__tabs" role="tablist" aria-label="<?php echo esc_attr( $flow_note ? $flow_note : __( 'Example workflow', 'devsign' ) ); ?>">
								<?php foreach ( $flows as $i => $flow ) : ?>
									<button class="flow__tab" type="button" role="tab" id="flow-tab-<?php echo (int) $i; ?>" aria-controls="flow-panel-<?php echo (int) $i; ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>"<?php echo $i ? ' tabindex="-1"' : ''; ?>><?php echo esc_html( $flow['tab'] ); ?></button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<?php if ( $flow_note ) : ?>
							<p class="flow__note"><?php echo esc_html( $flow_note ); ?></p>
						<?php endif; ?>
					</div>
					<div class="flow__panels">
						<?php foreach ( $flows as $i => $flow ) : ?>
							<?php $steps = array_values( array_filter( array_map( 'trim', explode( "\n", $flow['steps'] ) ) ) ); ?>
							<div class="flow__panel<?php echo $i ? '' : ' is-active'; ?>" id="flow-panel-<?php echo (int) $i; ?>" role="tabpanel" aria-labelledby="flow-tab-<?php echo (int) $i; ?>" style="--count:<?php echo count( $steps ); ?>">
								<?php if ( $flow['message'] ) : ?>
									<div class="flow__message">
										<p class="flow__channel"><?php echo devsign_icon( $flow['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $flow['channel'] ); ?></span></p>
										<p><?php echo esc_html( $flow['message'] ); ?></p>
									</div>
								<?php endif; ?>
								<ol class="flow__steps">
									<?php foreach ( $steps as $n => $step ) : ?>
										<li class="flow__step" style="--i:<?php echo (int) $n; ?>"><span class="flow__check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path pathLength="1" d="m6 12.500 4 4 8-9"/></svg></span><span><?php echo esc_html( wp_strip_all_tags( $step ) ); ?></span></li>
									<?php endforeach; ?>
								</ol>
								<?php if ( $flow['result'] ) : ?>
									<p class="flow__result"><?php echo esc_html( $flow['result'] ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
	if ( devsign_option( 'hero_marquee' ) ) {
		$tech = array_values( array_filter( devsign_items( 'ds_tech' ), 'devsign_logo_name' ) );
		devsign_marquee(
			$tech,
			static function ( $item ) {
				return '<span class="tech-pill"><span class="tech-pill__logo">' . devsign_logo_image( $item ) . '</span>' . esc_html( devsign_logo_name( $item ) ) . '</span>';
			},
			'marquee--tech'
		);
	}
	?>
</section>
