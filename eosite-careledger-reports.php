<?php
/**
 * Plugin Name:       EOSITE CareLedger – Agency Client Reports & Launch QA
 * Plugin URI:        https://eosite.com/open-source/
 * Description:       Unified WordPress agency maintenance & pre-launch QA suite: white-label Client PDF Maintenance Reports, automatic Core/Plugin/Theme update ledger, 25-point Pre-Launch QA Flight Deck with Launch Certificates, 404 monitor with Apache/Nginx 301 exporter, PHP debug.log tail, and global WP-Admin Cmd+K Spotlight palette.
 * Version:           2.6.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Abdullah Al Shoyeb
 * Author URI:        https://eosite.com/about/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       eosite-careledger-reports
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EOSITE_CLED_VERSION', '2.6.0' );
define( 'EOSITE_CLED_PATH', plugin_dir_path( __FILE__ ) );
define( 'EOSITE_CLED_URL', plugin_dir_url( __FILE__ ) );
define( 'EOSITE_CLED_BASENAME', plugin_basename( __FILE__ ) );
define( 'EOSITE_CLED_OPT_BRAND', 'eosite_cled_agency_brand' );
define( 'EOSITE_CLED_OPT_UPDATES', 'eosite_cled_update_ledger' );
define( 'EOSITE_CLED_OPT_404S', 'eosite_cled_404_ring' );
define( 'EOSITE_CLED_OPT_MANUAL_QA', 'eosite_cled_manual_qa' );

require_once EOSITE_CLED_PATH . 'includes/class-eosite-cled-ledger.php';
require_once EOSITE_CLED_PATH . 'includes/class-eosite-cled-qa.php';
require_once EOSITE_CLED_PATH . 'includes/class-eosite-cled-rest.php';
require_once EOSITE_CLED_PATH . 'includes/class-eosite-cled-admin.php';
require_once EOSITE_CLED_PATH . 'includes/class-eosite-cled-cli.php';

/**
 * Retrieve white-label agency brand profile merged with defaults.
 *
 * @return array<string, string>
 */
function eosite_cled_get_brand() {
	return Eosite_Cled_Ledger::get_brand();
}

/**
 * Activation hook: seed non-autoloaded brand defaults cleanly.
 */
function eosite_cled_activate() {
	if ( false === get_option( EOSITE_CLED_OPT_BRAND, false ) ) {
		add_option( EOSITE_CLED_OPT_BRAND, Eosite_Cled_Ledger::get_default_brand(), '', false );
	}
}
register_activation_hook( __FILE__, 'eosite_cled_activate' );

/**
 * Boot CareLedger modules.
 */
function eosite_cled_boot() {
	Eosite_Cled_Ledger::init();
	Eosite_Cled_Rest::init();
	if ( is_admin() ) {
		Eosite_Cled_Admin::init();
	}
	Eosite_Cled_Cli::init();
}
add_action( 'plugins_loaded', 'eosite_cled_boot' );
