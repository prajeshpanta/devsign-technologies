<?php
/**
 * One industry: solutions, related services, projects, process and other industries.
 *
 * @package Devsign
 */

get_header();
while ( have_posts() ) :
	the_post();
	$industry  = get_post();
	$solutions = devsign_industry_solutions( $industry->ID );
	$words     = static function ( $key ) use ( $industry ) {
		return array_filter( array_map( 'trim', explode( ',', (string) devsign_meta( $key, $industry->ID ) ) ) );
	};
	$services  = array();
	foreach ( $words( 'services' ) as $slug ) {
		$service = get_page_by_path( $slug, OBJECT, 'ds_service' );
		if ( $service && 'publish' === $service->post_status ) {
			$services[] = $service;
		}
	}
	$fields   = array_map( 'strtolower', $words( 'projects' ) );
	$projects = $fields ? array_filter(
		devsign_items( 'ds_project' ),
		static function ( $project ) use ( $fields ) {
			return in_array( strtolower( html_entity_decode( trim( (string) devsign_meta( 'industry', $project->ID ) ), ENT_QUOTES, 'UTF-8' ) ), $fields, true );
		}
	) : array();
	// The industries that follow this one in the list; after the last comes the first.
	$others = devsign_items( 'ds_industry' );
	$place  = (int) array_search( $industry->ID, wp_list_pluck( $others, 'ID' ), true );
	$others = array_merge( array_slice( $others, $place + 1 ), array_slice( $others, 0, $place ) );

	devsign_industry_hero(
		array(
			'badge'     => devsign_option( 'industries_eyebrow' ),
			'badge_url' => get_post_type_archive_link( 'ds_industry' ),
			'title'     => preg_replace( '/(\S+)\s*$/u', '*$1*', get_the_title() ),
			'tagline'   => devsign_meta( 'tagline', $industry->ID ),
			'text'      => $industry->post_excerpt,
			'buttons'   => array( array( devsign_option( 'industries_book' ), devsign_industry_contact( $industry ) ), array( devsign_option( 'industries_open' ), $solutions ? '#solutions' : '' ) ),
			'core'      => devsign_meta( 'icon', $industry->ID ),
			'icons'     => wp_list_pluck( $solutions, 'icon' ),
			'notes'     => array(),
		)
	);
	?>
	<?php if ( $solutions ) : ?>
		<section class="section ind-solutions" id="solutions">
			<div class="container">
				<h2 class="headline"><?php echo devsign_heading( devsign_option( 'industry_solutions' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<ul class="ind-bento ind-bento--<?php echo (int) ( count( $solutions ) % 3 ); ?>">
					<?php foreach ( $solutions as $i => $row ) : ?>
						<li class="ind-tile" data-glow>
							<span class="ind-icon" aria-hidden="true"><?php echo devsign_icon( $row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<h3 class="ind-tile__title"><?php echo esc_html( $row['title'] ); ?></h3>
							<?php if ( ! empty( $row['text'] ) ) : ?>
								<p><?php echo devsign_kses( $row['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ( trim( $industry->post_content ) ) : ?>
					<div class="entry-content ind-solutions__text"><?php the_content(); ?></div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $projects ) : ?>
		<section class="section section--tint ind-projects">
			<div class="container">
				<h2 class="headline"><?php echo devsign_heading( devsign_option( 'industry_projects' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<div class="work__grid">
					<?php
					foreach ( array_slice( $projects, 0, 3 ) as $project ) {
						get_template_part( 'template-parts/project-card', null, array( 'project' => $project ) );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $services ) : ?>
		<section class="section ind-services">
			<div class="container">
				<h2 class="headline"><?php echo devsign_heading( devsign_option( 'industry_services' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<ul class="ind-links">
					<?php foreach ( $services as $service ) : ?>
						<li class="ind-link">
							<span class="ind-icon" aria-hidden="true"><?php echo devsign_icon( devsign_service_icon( $service->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span><a href="<?php echo esc_url( get_permalink( $service ) ); ?>"><?php echo esc_html( get_the_title( $service ) ); ?></a><small><?php echo esc_html( devsign_meta( 'menu_text', $service->ID ) ); ?></small></span>
							<?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/industry-steps' ); ?>

	<?php if ( $others ) : ?>
		<section class="section ind-more">
			<div class="container">
				<h2 class="headline"><?php echo devsign_heading( devsign_option( 'industry_more' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<ul class="ind-pills">
					<?php foreach ( $others as $item ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo devsign_icon( devsign_meta( 'icon', $item->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( get_the_title( $item ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
	<?php
	get_template_part( 'template-parts/industry-end', null, array( 'industry' => $industry ) );
endwhile;
get_footer();
