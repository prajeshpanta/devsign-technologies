<?php
/**
 * Working process as large cards, one per step. Each card lights up its own step in the diagram.
 *
 * @package Devsign
 */

$steps = $args['steps'];
$total = zeroise( count( $steps ), 2 );
?>
<section class="panel process process--cards" id="process">
	<div class="panel__inner">
		<?php devsign_section_head( 'process', true, true ); ?>
		<ol class="step-cards">
			<?php
			foreach ( $steps as $i => $step ) :
				$points = array_filter( array_map( 'trim', explode( "\n", (string) devsign_meta( 'points', $step->ID ) ) ) );
				?>
				<li class="step-card" style="--i:<?php echo (int) $i; ?>">
					<div class="step-card__visual" aria-hidden="true">
						<?php get_template_part( 'template-parts/process-diagram', null, array( 'steps' => $steps, 'active' => $i ) ); ?>
					</div>
					<div class="step-card__copy">
						<p class="step-card__top" aria-hidden="true">
							<span class="step-card__icon"><?php echo devsign_icon( devsign_meta( 'icon', $step->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<?php echo esc_html( zeroise( $i + 1, 2 ) . ' / ' . $total ); ?>
						</p>
						<h3 class="step-card__title"><?php echo esc_html( get_the_title( $step ) ); ?></h3>
						<p class="step-card__text"><?php echo devsign_kses( $step->post_excerpt ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<?php if ( $points ) : ?>
							<ul class="step-card__points">
								<?php foreach ( $points as $point ) : ?>
									<li><?php echo esc_html( $point ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php if ( count( $steps ) > 1 ) : ?>
			<div class="step-slider" data-step-slider>
				<div class="step-slider__rail">
					<span class="step-slider__track" aria-hidden="true"></span>
					<?php foreach ( array_keys( $steps ) as $i ) : ?>
						<span class="step-slider__stop" style="--at:<?php echo esc_attr( round( $i / ( count( $steps ) - 1 ), 4 ) ); ?>" aria-hidden="true"></span>
					<?php endforeach; ?>
					<span class="step-slider__thumb" aria-hidden="true"><?php echo devsign_icon( 'arrow-left' ) . devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<input class="step-slider__input" type="range" min="0" max="<?php echo count( $steps ) - 1; ?>" step="1" value="0" autocomplete="off" aria-label="<?php esc_attr_e( 'Choose a step', 'devsign' ); ?>">
				</div>
				<button class="step-slider__button" type="button" data-move="-1" aria-label="<?php esc_attr_e( 'Previous step', 'devsign' ); ?>"><?php echo devsign_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				<button class="step-slider__button" type="button" data-move="1" aria-label="<?php esc_attr_e( 'Next step', 'devsign' ); ?>"><?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			</div>
		<?php endif; ?>
	</div>
</section>
