<?php
/**
 * Default page.
 *
 * @package Devsign
 */

get_header();
while ( have_posts() ) {
	the_post();
	devsign_page_hero( array( 'badge' => get_bloginfo( 'name' ), 'icon' => 'building', 'title' => get_the_title() ) );
	echo '<div class="container entry-content entry-content--page">';
	the_content();
	wp_link_pages();
	echo '</div>';
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
}
get_footer();
