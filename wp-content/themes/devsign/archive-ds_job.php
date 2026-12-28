<?php
/**
 * Careers.
 *
 * @package Devsign
 */

get_header();
$devsign_open = have_posts();
devsign_page_hero( array( 'badge' => devsign_option( 'careers_eyebrow' ), 'icon' => devsign_option( 'careers_icon' ), 'title' => devsign_option( 'careers_heading' ), 'text' => devsign_option( 'careers_text' ) ) );
?>
<div class="container page-body">
	<?php if ( $devsign_open ) : ?>
		<ul class="job-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="job">
					<div class="job__copy">
						<h2 class="job__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php if ( has_excerpt() ) : ?>
							<p class="job__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
						<?php get_template_part( 'template-parts/job-meta' ); ?>
					</div>
					<span class="btn btn--line job__more" aria-hidden="true"><?php esc_html_e( 'View and Apply', 'devsign' ); ?><span class="btn__icon"><?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></span>
				</li>
			<?php endwhile; ?>
		</ul>
	<?php else : ?>
		<div class="empty-state"><p><?php echo devsign_kses( devsign_option( 'careers_empty' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p></div>
	<?php endif; ?>
</div>
<?php
get_footer();
