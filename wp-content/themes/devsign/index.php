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
} elseif ( is_category() || is_tag() ) {
	$devsign_title = single_term_title( '', false );
} elseif ( is_archive() ) {
	$devsign_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$devsign_title = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Blog', 'devsign' );
}
devsign_page_hero( array( 'badge' => is_search() ? __( 'Search', 'devsign' ) : __( 'Articles', 'devsign' ), 'icon' => 'message', 'title' => $devsign_title, 'text' => is_archive() ? get_the_archive_description() : ( is_home() ? devsign_option( 'blog_text' ) : '' ) ) );
?>
<div class="container page-body">
	<?php
	if ( ! is_search() ) {
		devsign_topics();
	}
	?>
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				// The newest article gets a wide card.
				get_template_part( 'template-parts/post-card', null, array( 'lead' => 0 === $wp_query->current_post && ! is_paged() && ! is_search() ) );
			endwhile;
			?>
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
