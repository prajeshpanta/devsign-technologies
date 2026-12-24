<?php
/**
 * Uninstall: remove settings only. Content (services, leads, …) is deliberately kept.
 *
 * @package DevsignCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'devsign_options' );
delete_option( 'devsign_imported' );
