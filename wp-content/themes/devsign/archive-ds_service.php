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
?>
<div class="container page-body">
	<ul class="service-cards service-cards--light">
		<?php
		foreach ( devsign_items( 'ds_service' ) as $i => $item ) {
			get_template_part( 'template-parts/service-card', null, array( 'post' => $item, 'number' => $i + 1 ) );
		}
		?>
	</ul>
</div>
<?php
if ( devsign_option( 'services_process' ) ) {
	get_template_part( 'template-parts/home/process' );
}
get_template_part( 'template-parts/home/faq' );
get_footer();
