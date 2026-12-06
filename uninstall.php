<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'eosite_acr_update_ledger' );
delete_option( 'eosite_acr_404_ring' );
delete_option( 'eosite_acr_agency_brand' );

