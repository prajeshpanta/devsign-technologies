<?php
/**
 * Home page: sections and their order come from Site Settings → General.
 *
 * @package Devsign
 */

get_header();
foreach ( (array) devsign_option( 'home_sections' ) as $devsign_section ) {
	if ( ! empty( $devsign_section['show'] ) && isset( devsign_home_sections()[ $devsign_section['section'] ] ) ) {
		get_template_part( 'template-parts/home/' . $devsign_section['section'] );
	}
}
get_template_part( 'template-parts/home/popup' );
get_footer();
