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
			'parent' => array( __( 'Services', 'devsign' ) => get_post_type_archive_link( 'ds_service' ) ),
			'badge'  => devsign_option( 'services_eyebrow' ),
			'icon'   => devsign_option( 'services_icon' ),
			'title'  => get_the_title(),
			'text'   => $excerpt,
			'label'  => devsign_option( 'services_label1' ),
			'url'    => devsign_meeting_url(),
			'class'  => 'page-hero--art',
		)
	);
	?>
	<div class="container service-page">
		<div class="service-page__art"><?php echo devsign_service_art( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
	<?php
	get_template_part( 'template-parts/service-details', null, array( 'content' => $same ? '' : trim( $content ) ) );
	if ( devsign_option( 'services_process' ) ) {
		get_template_part( 'template-parts/home/process' );
	}
	if ( $others ) :
		?>
		<section class="section more-services" aria-labelledby="more-services">
			<div class="container">
				<h2 class="headline headline--small" id="more-services" data-reveal><?php esc_html_e( 'Other services', 'devsign' ); ?></h2>
				<ul class="link-cards">
					<?php foreach ( $others as $item ) : ?>
						<li class="link-card" data-reveal>
							<h3><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( $item->post_excerpt, 16 ) ); ?></p>
							<?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</li>
					<?php endforeach; ?>
					<li class="link-card link-card--all" data-reveal>
						<h3><a href="<?php echo esc_url( get_post_type_archive_link( 'ds_service' ) ); ?>"><?php esc_html_e( 'See all services', 'devsign' ); ?></a></h3>
						<?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</li>
				</ul>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_template_part( 'template-parts/home/contact' );
get_footer();
