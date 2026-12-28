<?php
/**
 * Team. Shown on the About page; people come from the Team menu.
 *
 * @package Devsign
 */

$items = devsign_items( 'ds_team' );
if ( ! $items ) {
	return;
}
?>
<section class="section team" id="team">
	<div class="container">
		<?php devsign_section_head( 'team', true, true ); ?>
		<ul class="team__grid">
			<?php
			foreach ( $items as $item ) :
				$name     = get_the_title( $item );
				$role     = devsign_meta( 'role', $item->ID );
				$linkedin = devsign_url( devsign_meta( 'linkedin', $item->ID ) );
				$photo    = devsign_image( get_post_thumbnail_id( $item ), 'full', array( 'alt' => $name, 'sizes' => '164px', 'loading' => 'lazy' ) );
				?>
				<li class="member" data-reveal>
					<div class="member__photo">
						<?php
						if ( $photo ) {
							echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput
						} else {
							// "Er. Jane Doe" becomes "JD": titles with a full stop are left out.
							$words = array_values( array_filter( preg_split( '/\s+/', $name ), static fn( $word ) => '' !== $word && '.' !== substr( $word, -1 ) ) );
							$words = $words ? $words : array( $name );
							echo '<span class="member__initials" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( $words[0], 0, 1 ) . ( count( $words ) > 1 ? mb_substr( end( $words ), 0, 1 ) : '' ) ) ) . '</span>';
						}
						?>
					</div>
					<h3 class="member__name"><?php echo esc_html( $name ); ?></h3>
					<?php if ( $role ) : ?>
						<p class="member__role"><?php echo esc_html( $role ); ?></p>
					<?php endif; ?>
					<?php if ( trim( $item->post_excerpt ) ) : ?>
						<p class="member__text"><?php echo devsign_kses( $item->post_excerpt ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php endif; ?>
					<?php if ( $linkedin ) : ?>
						<?php /* translators: %s: name. */ ?>
						<a class="member__link" href="<?php echo esc_url( $linkedin ); ?>"<?php echo devsign_link_attrs( $linkedin ); // phpcs:ignore WordPress.Security.EscapeOutput ?> aria-label="<?php echo esc_attr( sprintf( __( '%s on LinkedIn', 'devsign' ), $name ) ); ?>"><?php echo devsign_icon( 'brand-linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span>LinkedIn</span><?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
