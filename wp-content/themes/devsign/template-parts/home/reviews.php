<?php
/**
 * Client reviews: a globe with a photo per client beside the review. Reviews menu; texts in Site Settings → Reviews & blog.
 *
 * @package Devsign
 */

$items = array_values( array_filter( devsign_items( 'ds_review' ), static fn( $item ) => '' !== trim( $item->post_excerpt ) ) );
if ( ! $items ) {
	return;
}
wp_enqueue_script( 'devsign-globe', get_theme_file_uri( 'assets/js/globe.js' ), array(), devsign_asset_version( 'assets/js/globe.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

$team    = (bool) devsign_option( 'reviews_team' ); // Own team: no stars and no figures, these belong to clients.
$total   = count( $items );
$places  = array();
$ratings = array();
foreach ( $items as $item ) {
	$places[ $item->ID ] = devsign_review_place( $item->ID );
	if ( devsign_meta( 'rating', $item->ID ) ) {
		$ratings[] = (int) devsign_meta( 'rating', $item->ID );
	}
}
$countries = count( array_unique( array_filter( array_column( $places, 'country' ) ) ) );
$link      = devsign_url( devsign_option( 'reviews_url' ) );
$face      = static function ( $item ) {
	$photo = devsign_image( get_post_thumbnail_id( $item ), 'thumbnail', array( 'alt' => '', 'draggable' => 'false', 'sizes' => '64px' ) );
	return $photo ? $photo : '<span class="review-initial">' . esc_html( mb_strtoupper( mb_substr( preg_replace( '/^\s*(?:\p{L}{1,3}\.\s*)+/u', '', get_the_title( $item ) ), 0, 1 ) ) ) . '</span>';
};
?>
<section class="section reviews" id="reviews" data-reviews data-autoplay="<?php echo devsign_option( 'reviews_autoplay' ) ? 1 : 0; ?>" data-cobe="<?php echo esc_url( add_query_arg( 'ver', '2.2.1', get_theme_file_uri( 'assets/js/cobe.js' ) ) ); ?>">
	<div class="container reviews__grid">
		<header class="reviews__head">
			<?php devsign_label( devsign_option( 'reviews_eyebrow' ), devsign_option( 'reviews_icon' ) ); ?>
			<h2 class="headline"><?php echo devsign_heading( devsign_option( 'reviews_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php if ( devsign_option( 'reviews_text' ) ) : ?>
				<p class="reviews__text"><?php echo devsign_kses( devsign_option( 'reviews_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( ! $team ) : ?>
			<div class="reviews__facts">
				<ul>
					<?php /* translators: %s: number of reviews. */ ?>
					<li><?php echo wp_kses( sprintf( _n( '%s review', '%s reviews', $total, 'devsign' ), '<strong>' . $total . '</strong>' ), array( 'strong' => array() ) ); ?></li>
					<?php if ( $ratings ) : ?>
						<?php /* translators: %s: average number of stars. */ ?>
						<li><?php echo devsign_icon( 'star', 'reviews__star' ) . wp_kses( sprintf( __( '%s average', 'devsign' ), '<strong>' . number_format_i18n( array_sum( $ratings ) / count( $ratings ), 1 ) . '</strong>' ), array( 'strong' => array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
					<?php endif; ?>
					<?php if ( $countries > 1 ) : ?>
						<?php /* translators: %s: number of countries. */ ?>
						<li><?php echo wp_kses( sprintf( __( '%s countries', 'devsign' ), '<strong>' . $countries . '</strong>' ), array( 'strong' => array() ) ); ?></li>
					<?php endif; ?>
				</ul>
				<?php
				if ( $link ) {
					devsign_button( devsign_option( 'reviews_label' ), $link, array( 'class' => 'btn--brand', 'icon' => 'arrow-up-right' ) );
				}
				?>
			</div>
			<?php endif; ?>
		</header>

		<div class="globe" data-globe>
			<div class="globe__canvas" data-globe-canvas aria-hidden="true"></div>
			<?php
			foreach ( $items as $i => $item ) :
				$place = $places[ $item->ID ];
				if ( null === $place['lat'] ) {
					continue;
				}
				?>
				<?php /* translators: 1: client, 2: city. */ ?>
				<button class="globe__pin" type="button" tabindex="<?php echo $i ? -1 : 0; ?>" data-pin="<?php echo (int) $i; ?>" data-lat="<?php echo esc_attr( $place['lat'] ); ?>" data-lng="<?php echo esc_attr( $place['lng'] ); ?>" aria-label="<?php echo esc_attr( sprintf( $team ? __( 'Show the words of %1$s, %2$s', 'devsign' ) : __( 'Show the review from %1$s, %2$s', 'devsign' ), get_the_title( $item ), $place['label'] ) ); ?>">
					<span class="globe__ping" aria-hidden="true"></span>
					<span class="globe__face"><?php echo $face( $item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="reviews__cards" data-review-cards>
			<div class="reviews__stack" data-review-stack>
				<?php
				foreach ( $items as $i => $item ) :
					$rating = $team ? 0 : (int) devsign_meta( 'rating', $item->ID );
					$source = devsign_url( devsign_meta( 'source', $item->ID ) );
					$meta   = implode( ', ', array_filter( array( devsign_meta( 'role', $item->ID ), devsign_meta( 'company', $item->ID ) ) ) );
					?>
					<figure class="review<?php echo $i ? '' : ' is-active'; ?>" data-review="<?php echo (int) $i; ?>">
						<div class="review__top">
							<?php echo devsign_icon( 'quote-left', 'review__mark' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php if ( $rating ) : ?>
								<?php /* translators: %s: number of stars. */ ?>
								<span class="review__stars" role="img" aria-label="<?php echo esc_attr( sprintf( __( 'Rated %s out of 5', 'devsign' ), $rating ) ); ?>">
									<?php
									for ( $k = 1; $k <= 5; $k++ ) {
										echo devsign_icon( 'star', $k > $rating ? 'is-empty' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput
									}
									?>
								</span>
							<?php endif; ?>
						</div>
						<blockquote class="review__text"><?php echo wp_kses_post( wpautop( $item->post_excerpt ) ); ?></blockquote>
						<figcaption class="review__person">
							<span class="review__photo" aria-hidden="true"><?php echo $face( $item ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span class="review__name">
								<strong><?php echo esc_html( get_the_title( $item ) ); ?></strong>
								<?php if ( $meta ) : ?>
									<span><?php echo esc_html( $meta ); ?></span>
								<?php endif; ?>
							</span>
							<span class="review__place">
								<?php echo esc_html( $places[ $item->ID ]['label'] ); ?>
								<?php if ( $source ) : ?>
									<a href="<?php echo esc_url( $source ); ?>"<?php echo devsign_link_attrs( $source ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'See the original', 'devsign' ); ?></a>
								<?php endif; ?>
							</span>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
			<?php if ( $total > 1 ) : ?>
				<div class="reviews__nav">
					<button type="button" data-review-step="-1" aria-label="<?php esc_attr_e( 'Previous', 'devsign' ); ?>"><?php echo devsign_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
					<span><span data-review-number>1</span> / <?php echo (int) $total; ?></span>
					<button type="button" data-review-step="1" aria-label="<?php esc_attr_e( 'Next', 'devsign' ); ?>"><?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				</div>
			<?php endif; ?>
		</div>
		<svg class="reviews__leader" aria-hidden="true"><line data-leader-line/><circle data-leader-end r="3.5"/></svg>
	</div>
	<noscript><style>.globe,.reviews__nav{display:none}.review{grid-area:auto;opacity:1;visibility:visible;transform:none}.reviews__stack{gap:16px}</style></noscript>
</section>
