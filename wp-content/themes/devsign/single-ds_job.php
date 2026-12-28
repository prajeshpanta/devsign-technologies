<?php
/**
 * Job opening with its application form.
 *
 * @package Devsign
 */

get_header();
while ( have_posts() ) :
	the_post();
	$is_open      = devsign_job_is_open( get_the_ID() );
	$external     = devsign_url( devsign_meta( 'apply' ) );
	$requirements = array_filter( array_map( 'trim', explode( "\n", (string) devsign_meta( 'requirements' ) ) ) );
	devsign_page_hero( array( 'badge' => devsign_plain( devsign_option( 'careers_heading' ) ), 'icon' => devsign_option( 'careers_icon' ), 'badge_url' => get_post_type_archive_link( 'ds_job' ), 'title' => get_the_title(), 'text' => has_excerpt() ? get_the_excerpt() : '' ) );
	?>
	<article class="section job-page">
		<div class="container job-page__grid">
			<div class="entry-content">
				<?php if ( trim( get_the_content() ) ) : ?>
					<h2><?php esc_html_e( 'About the job', 'devsign' ); ?></h2>
					<?php the_content(); ?>
				<?php endif; ?>
				<?php if ( $requirements ) : ?>
					<h2><?php esc_html_e( 'Requirements', 'devsign' ); ?></h2>
					<ul class="job-page__list">
						<?php foreach ( $requirements as $requirement ) : ?>
							<li><?php echo devsign_icon( 'circle-check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo devsign_kses( $requirement ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<aside class="job-page__card" aria-label="<?php esc_attr_e( 'Job details', 'devsign' ); ?>">
				<?php
				get_template_part( 'template-parts/job-meta' );
				if ( $is_open ) {
					devsign_button( __( 'Apply Now', 'devsign' ), $external ? $external : '#apply', array( 'class' => 'btn--brand btn--large', 'icon' => 'arrow-up-right' ) );
				} else {
					echo '<p class="job-page__closed">' . esc_html( Devsign_Applications::message( 'closed' ) ) . '</p>';
				}
				devsign_button( __( 'See All Jobs', 'devsign' ), get_post_type_archive_link( 'ds_job' ), array( 'class' => 'btn--line' ) );
				?>
			</aside>
		</div>
	</article>
	<?php
	if ( $is_open && ! $external ) {
		get_template_part( 'template-parts/apply-form' );
	}
endwhile;
get_footer();
