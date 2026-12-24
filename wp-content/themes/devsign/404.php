<?php
/**
 * Not found.
 *
 * @package Devsign
 */

get_header();
devsign_page_hero(
	array(
		'badge' => '404',
		'icon'  => 'circle-question',
		'title' => __( 'Page not found', 'devsign' ),
		'text'  => __( 'The page you are looking for has moved or no longer exists.', 'devsign' ),
		'label' => __( 'Back to Home', 'devsign' ),
		'url'   => home_url( '/' ),
	)
);
get_footer();
