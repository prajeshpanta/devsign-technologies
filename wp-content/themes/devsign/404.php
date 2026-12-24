<?php
/**
 * Not found.
 *
 * @package Devsign
 */

get_header();
devsign_page_hero( array( 'badge' => '404', 'icon' => 'circle-question', 'title' => __( 'Page not found', 'devsign' ), 'text' => __( 'The page you are looking for has moved or no longer exists.', 'devsign' ) ) );
echo '<div class="container section empty-state">';
devsign_button( __( 'Back to Home', 'devsign' ), home_url( '/' ), array( 'class' => 'btn--brand' ) );
echo '</div>';
get_footer();
