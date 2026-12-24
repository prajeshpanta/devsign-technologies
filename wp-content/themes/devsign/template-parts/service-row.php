<?php
/**
 * Service: one row of the services list.
 *
 * @package Devsign
 */

$item = $args['post'];
?>
<li class="service-row">
	<h3 class="service-row__title"><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
	<p class="service-row__text"><?php echo devsign_kses( $item->post_excerpt ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
	<?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</li>
