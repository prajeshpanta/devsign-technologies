<?php
/**
 * Job facts.
 *
 * @package Devsign
 */

$deadline = devsign_meta( 'deadline' );
$facts    = array(
	'briefcase'     => devsign_job_type( get_the_ID() ),
	'location-dot'  => devsign_meta( 'location' ),
	/* translators: %s: date. */
	'calendar-days' => $deadline ? sprintf( __( 'Apply by %s', 'devsign' ), date_i18n( get_option( 'date_format' ), strtotime( $deadline ) ) ) : '',
);
if ( ! array_filter( $facts ) ) {
	return;
}
echo '<ul class="job-meta">';
foreach ( array_filter( $facts ) as $icon => $fact ) {
	echo '<li>' . devsign_icon( $icon ) . esc_html( $fact ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
echo '</ul>';
