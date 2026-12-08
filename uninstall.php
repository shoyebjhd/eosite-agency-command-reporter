<?php
/**
 * Uninstall cleanup for EOSITE CareLedger.
 *
 * @package Eosite_CareLedger_Reports
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

wp_clear_scheduled_hook( 'eosite_cled_monthly_digest' );
wp_clear_scheduled_hook( 'eosite_cled_uptime_ping' );
delete_option( 'eosite_cled_agency_brand' );
delete_option( 'eosite_cled_update_ledger' );
delete_option( 'eosite_cled_404_ring' );
delete_option( 'eosite_cled_manual_qa' );
delete_option( 'eosite_cled_last_digest_ym' );
delete_option( 'eosite_cled_report_archives' );
delete_option( 'eosite_cled_uptime_log' );
delete_option( 'eosite_cled_psi_snapshot' );
