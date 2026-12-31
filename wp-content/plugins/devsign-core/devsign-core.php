<?php
/**
 * Plugin Name:       Devsign Core
 * Plugin URI:        https://devsigntechnologies.com/
 * Description:       Content engine for the Devsign Technologies website: services, solutions, technologies, clients, process steps, FAQs, careers, site settings, icon library, contact form leads and job applications.
 * Version:           1.17.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Devsign Technologies
 * License:           GPL-2.0-or-later
 * Text Domain:       devsign-core
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

define( 'DEVSIGN_CORE_VERSION', '1.17.0' );
define( 'DEVSIGN_CORE_FILE', __FILE__ );
define( 'DEVSIGN_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'DEVSIGN_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once DEVSIGN_CORE_DIR . 'includes/schema.php';
require_once DEVSIGN_CORE_DIR . 'includes/helpers.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-fields.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-svg.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-post-types.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-settings.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-google.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-leads.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-newsletter.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-quotes.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-applications.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-importer.php';
require_once DEVSIGN_CORE_DIR . 'includes/class-devsign-seo.php';
require_once DEVSIGN_CORE_DIR . 'includes/services-update.php';
require_once DEVSIGN_CORE_DIR . 'includes/industries-update.php';

Devsign_Fields::init();
Devsign_SVG::init();
Devsign_Post_Types::init();
Devsign_Settings::init();
Devsign_Leads::init();
Devsign_Newsletter::init();
Devsign_Quotes::init();
Devsign_Applications::init();
Devsign_Importer::init();
Devsign_SEO::init();

register_activation_hook(
	__FILE__,
	static function () {
		Devsign_Post_Types::register();
		flush_rewrite_rules();
	}
);
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
