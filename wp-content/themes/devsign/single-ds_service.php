<?php
/**
 * Service page.
 *
 * @package Devsign
 */

get_header();
while ( have_posts() ) :
	the_post();
	$current = get_the_ID();
	$others  = array_filter(
		devsign_items( 'ds_service' ),
		static function ( $item ) use ( $current ) {
			return $item->ID !== $current;
		}
	);
	// The text of a new service is often just its card text; show it once.
	$excerpt = trim( get_post()->post_excerpt );
	$content = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
	$same    = trim( html_entity_decode( wp_strip_all_tags( $content ), ENT_QUOTES, 'UTF-8' ) ) === html_entity_decode( wp_strip_all_tags( $excerpt ), ENT_QUOTES, 'UTF-8' );
	devsign_page_hero(
		array(
			'badge'     => __( 'Our Services', 'devsign' ),
			'icon'      => devsign_option( 'services_icon' ),
			'badge_url' => get_post_type_archive_link( 'ds_service' ),
			'title'     => get_the_title(),
			'text'      => $excerpt,
			'label'     => devsign_option( 'services_label1' ),
			'url'       => devsign_meeting_url(),
		)
	);
	$image = devsign_image( devsign_meta( 'art_image' ), 'large', array( 'class' => 'service-photo__image', 'sizes' => '(max-width:1300px) 92vw, 1240px' ) );
	echo $image ? '<div class="section service-photo"><div class="container">' . $image . '</div></div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
	get_template_part( 'template-parts/service-details', null, array( 'content' => $same ? '' : trim( $content ) ) );
	if ( devsign_option( 'services_process' ) ) {
		get_template_part( 'template-parts/home/process' );
	}
	if ( $others ) :
		?>
		<section class="section more-services" aria-labelledby="more-services">
			<div class="container">
				<h2 class="headline headline--small" id="more-services"><?php esc_html_e( 'Other services', 'devsign' ); ?></h2>
				<ul class="link-cards">
					<?php foreach ( $others as $item ) : ?>
						<li class="link-card">
							<h3><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( $item->post_excerpt, 16 ) ); ?></p>
						</li>
					<?php endforeach; ?>
					<li class="link-card">
						<h3><a href="<?php echo esc_url( get_post_type_archive_link( 'ds_service' ) ); ?>"><?php esc_html_e( 'See all services', 'devsign' ); ?></a></h3>
					</li>
				</ul>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_template_part( 'template-parts/home/contact' );
get_footer();
