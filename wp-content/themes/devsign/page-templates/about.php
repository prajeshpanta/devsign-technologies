<?php
/**
 * Template Name: About
 *
 * @package Devsign
 */

get_header();
the_post();
devsign_page_hero(
	array(
		'badge'  => devsign_option( 'about_eyebrow' ),
		'title'  => devsign_option( 'about_page_title' ) ? devsign_option( 'about_page_title' ) : get_the_title(),
		'text'   => devsign_option( 'about_page_text' ),
		'stats'  => (array) devsign_option( 'about_stats' ),
		'crumbs' => false,
		'class'  => 'page-hero--center',
	)
);
if ( trim( get_the_content() ) ) {
	echo '<div class="container entry-content entry-content--page">';
	the_content();
	echo '</div>';
}
foreach ( array( 'about', 'ceo', 'values', 'process', 'why' ) as $devsign_section ) {
	get_template_part( 'template-parts/home/' . $devsign_section );
}
get_footer();
