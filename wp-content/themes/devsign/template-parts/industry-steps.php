<?php
/**
 * Five steps on a horizontal line, from the first talk to the support after launch.
 *
 * @package Devsign
 */

$steps = array_filter( (array) devsign_option( 'industries_steps' ) );
if ( ! $steps ) {
	return;
}
?>
<section class="panel ind-steps" aria-labelledby="ind-steps">
	<div class="panel__inner">
		<h2 class="headline" id="ind-steps"><?php echo devsign_heading( devsign_option( 'industries_steps_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<ol class="ind-line" style="--n:<?php echo count( $steps ); ?>">
			<?php foreach ( array_values( $steps ) as $i => $step ) : ?>
				<li class="ind-line__step" style="--i:<?php echo (int) $i; ?>">
					<span class="ind-line__icon" aria-hidden="true"><?php echo devsign_icon( $step['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3 class="ind-line__title"><?php echo esc_html( $step['title'] ); ?></h3>
					<p><?php echo devsign_kses( $step['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
