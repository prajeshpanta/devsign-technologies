<?php
/**
 * Blog, archives and search results.
 *
 * @package Devsign
 */

get_header();
if ( is_search() ) {
	/* translators: %s: search term. */
	$devsign_title = sprintf( __( 'Search results for “%s”', 'devsign' ), get_search_query( false ) );
} elseif ( is_archive() ) {
	$devsign_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$devsign_title = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Blog', 'devsign' );
}
devsign_page_hero( array( 'badge' => is_search() ? __( 'Search', 'devsign' ) : __( 'Articles', 'devsign' ), 'icon' => 'message', 'title' => $devsign_title, 'text' => is_archive() ? get_the_archive_description() : '' ) );
?>
<div class="container page-body">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'post-card' ); ?>>
					<?php if ( has_post_thumbnail() && 'post' === get_post_type() ) : ?>
						<div class="post-card__media"><?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?></div>
					<?php endif; ?>
					<div class="post-card__body">
						<?php if ( 'post' === get_post_type() ) : ?>
							<time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<?php endif; ?>
						<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php devsign_pagination(); ?>
	<?php else : ?>
		<div class="empty-state">
			<p><?php echo is_search() ? esc_html__( 'Nothing matched your search. Try different words.', 'devsign' ) : esc_html__( 'No articles have been published yet.', 'devsign' ); ?></p>
			<?php
			if ( is_search() ) {
				get_search_form();
			}
			?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
