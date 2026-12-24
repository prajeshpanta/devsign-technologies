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
		'mark'  => devsign_option( 'contact_mark' ),
		'text'  => devsign_option( 'contact_text' ),
		'label' => devsign_plain( devsign_option( 'form_heading' ) ),
		'url'   => '#contact-form',
	)
);
?>
<div class="section contact-details">
	<ul class="container contact-cards">
		<?php foreach ( (array) devsign_option( 'contact_cards' ) as $card ) : ?>
			<li class="contact-card contact-card--<?php echo esc_attr( $card['color'] ); ?>" data-reveal>
				<span class="contact-card__icon"><?php echo devsign_icon( $card['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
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
get_footer();
