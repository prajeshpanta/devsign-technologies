<?php
/**
 * Service card.
 *
 * @package Devsign
 */

$item = $args['post'];
$tag  = $args['tag'] ?? 'h3'; // h2 on the Services page, where the cards have no heading above them.
?>
<li class="service-card">
	<div class="service-card__top" aria-hidden="true">
		<span class="service-card__number"><?php echo esc_html( zeroise( $args['number'], 2 ) ); ?></span>
		<span class="service-card__arrow"><?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	</div>
	<div class="service-card__copy">
		<<?php echo tag_escape( $tag ); ?> class="service-card__title"><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></<?php echo tag_escape( $tag ); ?>>
		<p><?php echo devsign_kses( $item->post_excerpt ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
	</div>
	<?php echo devsign_service_art( $item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</li>
