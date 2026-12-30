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
	<div class="services">
		<div class="panel__inner">
			<?php if ( devsign_option( 'services_list_heading' ) ) : ?>
				<div class="section-head section-head--center"><h2 class="headline"><?php echo devsign_heading( devsign_option( 'services_list_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2></div>
			<?php endif; ?>
			<ul class="service-cards">
				<?php
				foreach ( $items as $i => $item ) {
					get_template_part( 'template-parts/service-card', null, array( 'post' => $item, 'number' => $i + 1, 'tag' => devsign_option( 'services_list_heading' ) ? 'h3' : 'h2' ) );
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
