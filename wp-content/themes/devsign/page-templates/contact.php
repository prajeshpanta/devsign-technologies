<?php
/**
 * Template Name: Contact
 *
 * @package Devsign
 */

get_header();
the_post();
devsign_page_hero(
	array(
		'badge' => devsign_option( 'contact_badge' ),
		'icon'  => devsign_option( 'contact_icon' ),
		'title' => devsign_option( 'contact_heading' ),
		'text'  => devsign_option( 'contact_text' ),
		'label' => devsign_plain( devsign_option( 'form_heading' ) ),
		'url'   => '#contact-form',
	)
);
?>
<div class="section contact-details">
	<ul class="container contact-cards">
		<?php
		foreach ( array_values( (array) devsign_option( 'contact_cards' ) ) as $i => $card ) :
			// Cards saved without an icon or colour get a matching one.
			$icon = empty( $card['icon'] ) ? '' : $card['icon'];
			if ( ! $icon ) {
				$link = (string) $card['url'];
				$icon = 0 === strpos( $link, 'mailto:' ) ? 'envelope' : ( 0 === strpos( $link, 'tel:' ) ? 'phone' : ( empty( $card['social'] ) ? 'location-dot' : 'globe' ) );
			}
			$color = empty( $card['color'] ) ? ( $i % 2 ? 'blue' : 'green' ) : $card['color'];
			?>
			<li class="contact-card contact-card--<?php echo esc_attr( $color ); ?>" data-reveal>
				<span class="contact-card__icon" aria-hidden="true"><?php echo devsign_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<h2 class="contact-card__title"><?php echo esc_html( $card['title'] ); ?></h2>
				<p class="contact-card__text"><?php echo esc_html( $card['text'] ); ?></p>
				<?php
				$url = devsign_url( $card['url'] );
				if ( $card['value'] ) {
					// A long email address may only break after the @.
					$value = str_replace( '@', '@<wbr>', esc_html( $card['value'] ) );
					echo '<p class="contact-card__value">' . ( $url ? '<a href="' . esc_url( $url ) . '"' . devsign_link_attrs( $url ) . '>' . $value . '</a>' : $value ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				if ( ! empty( $card['social'] ) ) {
					devsign_social( (array) devsign_option( 'contact_social' ), 'social--contact' );
				}
				?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
<?php
get_template_part( 'template-parts/home/contact' );
$map = devsign_option( 'contact_map_show' ) ? devsign_map_url( devsign_option( 'contact_map' ) ) : '';
if ( $map ) :
	?>
	<section class="section contact-map" id="map">
		<div class="container">
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'contact_map_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<iframe src="<?php echo esc_url( $map ); ?>" title="<?php esc_attr_e( 'Map with our office', 'devsign' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</div>
	</section>
	<?php
endif;
get_footer();
