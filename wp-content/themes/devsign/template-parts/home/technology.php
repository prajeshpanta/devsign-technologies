<?php
/**
 * Technology logos.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_tech' );
if ( ! $items ) {
	return;
}
?>
<section class="section technology" id="technology">
	<div class="container">
		<?php devsign_section_head( 'tech', true ); ?>
		<ul class="tech-grid" data-reveal>
			<?php
			foreach ( $items as $item ) :
				$name  = devsign_logo_name( $item );
				$url   = devsign_url( devsign_meta( 'url', $item->ID ) );
				$inner = '<span class="tech-grid__logo">' . devsign_logo_image( $item ) . '</span>' . ( $name ? '<span class="tech-grid__name">' . esc_html( $name ) . '</span>' : '' );
				?>
				<li><?php echo $url ? '<a href="' . esc_url( $url ) . '"' . devsign_link_attrs( $url ) . '>' . $inner . '</a>' : $inner; // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
