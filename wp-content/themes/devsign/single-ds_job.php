<?php
/**
 * Job opening.
 *
 * @package Devsign
 */

get_header();
while ( have_posts() ) :
	the_post();
	$deadline = devsign_meta( 'deadline' );
	$closed   = $deadline && $deadline < current_time( 'Y-m-d' );
	$apply    = devsign_url( devsign_meta( 'apply' ) );
	if ( ! $apply ) {
		$apply = 'mailto:' . devsign_option( 'email' ) . '?subject=' . rawurlencode( wp_strip_all_tags( get_the_title() ) );
	}
	devsign_page_hero( array( 'badge' => devsign_option( 'careers_heading' ), 'icon' => 'briefcase', 'parent' => array( devsign_option( 'careers_heading' ) => get_post_type_archive_link( 'ds_job' ) ), 'title' => get_the_title() ) );
	?>
	<article class="container entry-content entry-content--page">
		<?php
		get_template_part( 'template-parts/job-meta' );
		the_content();
		if ( $closed ) {
			echo '<p><strong>' . esc_html__( 'Applications for this position are closed.', 'devsign' ) . '</strong></p>';
		} else {
			devsign_button( __( 'Apply Now', 'devsign' ), $apply, array( 'class' => 'btn--brand' ) );
		}
		?>
	</article>
	<?php
endwhile;
get_footer();
