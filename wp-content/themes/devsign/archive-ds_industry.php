<?php
/**
 * All industries.
 *
 * @package Devsign
 */

get_header();
$items = devsign_items( 'ds_industry' );
devsign_industry_hero(
	array(
		'badge'     => devsign_option( 'industries_eyebrow' ),
		'badge_url' => '',
		'title'     => devsign_option( 'industries_title' ),
		'tagline'   => '',
		'text'      => devsign_option( 'industries_lead' ),
		'buttons'   => array( array( devsign_option( 'industries_cta1' ), devsign_industry_contact() ), array( devsign_option( 'industries_cta2' ), $items ? '#industries' : '' ) ),
		'core'      => 'line-layers',
		'icons'     => array_map(
			static function ( $item ) {
				return devsign_meta( 'icon', $item->ID );
			},
			$items
		),
		'notes'     => array(),
	)
);
?>
<?php if ( devsign_option( 'industries_intro_heading' ) ) : ?>
	<section class="section ind-intro">
		<div class="container">
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'industries_intro_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<p class="ind-intro__text"><?php echo devsign_kses( devsign_option( 'industries_intro_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		</div>
	</section>
<?php endif; ?>

<?php if ( $items ) : ?>
	<section class="section ind-list" id="industries">
		<div class="container">
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'industries_list_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<button class="deck__button deck__pause ind-tour" type="button" data-tour-pause aria-pressed="false" aria-label="<?php esc_attr_e( 'Stop the movement', 'devsign' ); ?>"><span></span></button>
			<ul class="ind-grid" data-tour>
				<?php foreach ( $items as $i => $item ) : ?>
					<li class="ind-card" data-glow>
						<span class="ind-card__fill" aria-hidden="true"></span>
						<div class="ind-card__top" aria-hidden="true">
							<span class="ind-icon"><?php echo devsign_icon( devsign_meta( 'icon', $item->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span class="ind-card__number"><?php echo esc_html( zeroise( $i + 1, 2 ) ); ?></span>
						</div>
						<h3 class="ind-card__title"><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
						<p class="ind-card__tagline"><?php echo esc_html( devsign_meta( 'tagline', $item->ID ) ); ?></p>
						<div class="ind-card__swap">
							<p class="ind-card__text"><?php echo devsign_kses( $item->post_excerpt ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
							<ul class="ind-card__list">
								<?php foreach ( array_slice( devsign_industry_solutions( $item->ID ), 0, 5 ) as $n => $row ) : ?>
									<li style="--i:<?php echo (int) $n; ?>"><?php echo devsign_icon( 'circle-check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $row['title'] ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="ind-card__links">
							<a class="ind-card__book" href="<?php echo esc_url( devsign_industry_contact( $item ) ); ?>"><?php echo esc_html( devsign_option( 'industries_book' ) ); ?><span class="screen-reader-text">: <?php echo esc_html( get_the_title( $item ) ); ?></span></a>
							<a class="ind-card__open" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( devsign_option( 'industries_card_link' ) ); ?><span class="screen-reader-text">: <?php echo esc_html( get_the_title( $item ) ); ?></span><span class="ind-card__arrow" aria-hidden="true"><?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
						</div>
					</li>
				<?php endforeach; ?>
				<?php if ( devsign_option( 'industries_other_title' ) ) : ?>
					<li class="ind-other" style="--s3:<?php echo (int) ( 3 - count( $items ) % 3 ); ?>;--s2:<?php echo (int) ( 2 - count( $items ) % 2 ); ?>">
						<h3 class="ind-other__title"><?php echo esc_html( devsign_option( 'industries_other_title' ) ); ?></h3>
						<p><?php echo devsign_kses( devsign_option( 'industries_other_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<?php devsign_button( devsign_option( 'industries_cta1' ), devsign_industry_contact(), array( 'class' => 'btn--brand', 'icon' => 'arrow-up-right' ) ); ?>
					</li>
				<?php endif; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>
<?php
get_template_part( 'template-parts/industry-steps' );
get_template_part( 'template-parts/industry-end' );
get_footer();
