<?php
/**
 * All services.
 *
 * @package Devsign
 */

get_header();
devsign_page_hero(
	array(
		'badge' => devsign_option( 'services_eyebrow' ),
		'icon'  => devsign_option( 'services_icon' ),
		'title' => devsign_option( 'services_heading' ),
		'text'  => devsign_option( 'services_text' ),
		'label' => devsign_option( 'services_label1' ),
		'url'   => devsign_meeting_url(),
	)
);

$items = devsign_items( 'ds_service' );
if ( $items ) :
	?>
	<div class="services services--page">
		<div class="panel__inner">
			<ul class="service-cards">
				<?php
				foreach ( $items as $i => $item ) {
					get_template_part( 'template-parts/service-card', null, array( 'post' => $item, 'number' => $i + 1, 'tag' => 'h2' ) );
				}
				?>
			</ul>
		</div>
	</div>
	<?php
endif;
if ( devsign_option( 'services_process' ) ) {
	get_template_part( 'template-parts/home/process' );
}
get_template_part( 'template-parts/home/faq' );
get_footer();
