<?php
/**
 * Careers.
 *
 * @package Devsign
 */

get_header();
$devsign_open = have_posts();
devsign_page_hero( array( 'title' => devsign_option( 'careers_heading' ), 'text' => $devsign_open ? devsign_option( 'careers_text' ) : '' ) );
?>
<div class="container page-body">
	<?php if ( $devsign_open ) : ?>
		<ul class="job-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="job" data-reveal>
					<div>
						<h2 class="job__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php get_template_part( 'template-parts/job-meta' ); ?>
					</div>
					<?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</li>
			<?php endwhile; ?>
		</ul>
	<?php else : ?>
		<div class="empty-state"><p><?php echo devsign_kses( devsign_option( 'careers_empty' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p></div>
	<?php endif; ?>
</div>
<?php
get_footer();
