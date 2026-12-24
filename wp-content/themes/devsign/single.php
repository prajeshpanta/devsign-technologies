<?php
/**
 * Blog article.
 *
 * @package Devsign
 */

get_header();
while ( have_posts() ) :
	the_post();
	devsign_page_hero( array( 'badge' => get_the_date(), 'icon' => 'calendar-days', 'title' => get_the_title() ) );
	?>
	<article class="container entry-content entry-content--page">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'large', array( 'class' => 'entry-image' ) );
		}
		the_content();
		wp_link_pages();
		?>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;
get_footer();
