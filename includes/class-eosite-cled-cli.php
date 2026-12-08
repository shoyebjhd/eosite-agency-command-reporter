<?php
/**
 * WP-CLI commands for EOSITE CareLedger.
 *
 * @package Eosite_CareLedger_Reports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Eosite_Cled_Cli
 */
class Eosite_Cled_Cli {

	/**
	 * Register WP-CLI command namespace.
	 */
	public static function init() {
		if ( defined( 'WP_CLI' ) && WP_CLI && class_exists( 'WP_CLI' ) ) {
			WP_CLI::add_command( 'eosite-cled', __CLASS__ );
		}
	}

	/**
	 * Run the 25-point Pre-Launch QA audit and print readiness score.
	 *
	 * ## EXAMPLES
	 *     wp eosite-cled qa
	 */
	public function qa() {
		$res = Eosite_Cled_Qa::run_checks( true );
		WP_CLI::log( sprintf( 'EOSITE CareLedger v%s | Launch Readiness: %d%% (%d PASS / %d WARN / %d FAIL)', EOSITE_CLED_VERSION, $res['score'], $res['pass'], $res['warn'], $res['fail'] ) );
	}

	/**
	 * Clear captured 404 broken URL ring log.
	 *
	 * ## EXAMPLES
	 *     wp eosite-cled clear-404
	 */
	public function clear_404() {
		update_option( EOSITE_CLED_OPT_404S, array(), false );
		WP_CLI::success( 'CareLedger 404 log cleared.' );
	}

	/**
	 * Scan recent published posts/pages for broken internal links.
	 *
	 * ## EXAMPLES
	 *     wp eosite-cled broken-links
	 */
	public function broken_links() {
		$res = Eosite_Cled_Qa::scan_internal_links( 40 );
		WP_CLI::log( sprintf( 'Scanned %d posts (%d internal links checked, %d HTTP probed). Broken found: %d', $res['scanned_posts'], $res['checked_links'], $res['http_probed'], count( $res['broken'] ) ) );
		foreach ( $res['broken'] as $b ) {
			WP_CLI::warning( sprintf( '#%d (%s) -> HTTP %d %s', $b['post_id'], $b['post_title'], $b['status'], $b['url'] ) );
		}
	}

	/**
	 * Ping homepage and record HTTP availability + TTFB latency.
	 */
	public function uptime_ping() {
		$p = Eosite_Cled_Ledger::run_uptime_ping();
		$s = Eosite_Cled_Ledger::get_uptime_summary();
		WP_CLI::log( sprintf( 'Ping HTTP %d (%dms) | Availability: %s%% across %d checks (avg %dms)', $p['code'], $p['ms'], $s['availability_pct'], $s['checks'], $s['avg_ms'] ) );
	}

	/**
	 * Save a monthly client report archive snapshot.
	 */
	public function snapshot() {
		$snap = Eosite_Cled_Ledger::save_monthly_snapshot();
		WP_CLI::success( sprintf( 'Saved CareLedger report archive for %s (QA %d%% | Uptime %s%%).', $snap['month'], $snap['qa_score'], $snap['availability_pct'] ) );
	}
}
