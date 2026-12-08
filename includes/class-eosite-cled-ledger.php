<?php
/**
 * Update Audit Ledger, Passive 404 Monitor, 301 Redirect Exporter, White-Label Branding & Debug Log Tail.
 *
 * @package Eosite_CareLedger_Reports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Eosite_Cled_Ledger
 */
class Eosite_Cled_Ledger {

	/**
	 * Default white-label branding settings.
	 *
	 * @return array<string, string>
	 */
	public static function get_default_brand() {
		return array(
			'agency_name'    => __( 'Your Digital Agency', 'eosite-careledger-reports' ),
			'client_name'    => get_bloginfo( 'name' ),
			'accent_color'   => '#4f46e5',
			'exec_note'      => __( 'All WordPress core packages, plugins, security hardening checks, and uptime telemetry verified cleanly for this billing cycle.', 'eosite-careledger-reports' ),
			'digest_enabled' => false,
			'digest_email'   => '',
		);
	}

	/**
	 * Fetch white-label brand settings merged with defaults.
	 *
	 * @return array<string, string>
	 */
	public static function get_brand() {
		$saved = get_option( EOSITE_CLED_OPT_BRAND, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$merged = wp_parse_args( $saved, self::get_default_brand() );
		$color  = function_exists( 'sanitize_hex_color' ) ? sanitize_hex_color( (string) $merged['accent_color'] ) : ( preg_match( '/^#[a-f0-9]{6}$/i', (string) $merged['accent_color'] ) ? (string) $merged['accent_color'] : '#4f46e5' );
		$merged['accent_color'] = $color ? $color : '#4f46e5';
		return $merged;
	}

	/**
	 * Sanitize incoming agency brand payload.
	 *
	 * @param array<string, mixed> $input Raw payload.
	 * @return array<string, string>
	 */
	public static function sanitize_brand( $input ) {
		$in    = is_array( $input ) ? $input : array();
		$def   = self::get_default_brand();
		$raw_c = isset( $in['accent_color'] ) ? trim( (string) $in['accent_color'] ) : '#4f46e5';
		$color = function_exists( 'sanitize_hex_color' ) ? sanitize_hex_color( $raw_c ) : ( preg_match( '/^#[a-f0-9]{6}$/i', $raw_c ) ? $raw_c : '#4f46e5' );

		$email = isset( $in['digest_email'] ) ? sanitize_email( trim( (string) $in['digest_email'] ) ) : '';
		return array(
			'agency_name'    => isset( $in['agency_name'] ) && '' !== trim( (string) $in['agency_name'] ) ? sanitize_text_field( (string) $in['agency_name'] ) : $def['agency_name'],
			'client_name'    => isset( $in['client_name'] ) && '' !== trim( (string) $in['client_name'] ) ? sanitize_text_field( (string) $in['client_name'] ) : $def['client_name'],
			'accent_color'   => $color ? $color : '#4f46e5',
			'exec_note'      => isset( $in['exec_note'] ) ? sanitize_textarea_field( (string) $in['exec_note'] ) : $def['exec_note'],
			'digest_enabled' => ! empty( $in['digest_enabled'] ),
			'digest_email'   => is_email( $email ) ? $email : '',
		);
	}

	/**
	 * Register runtime listeners for update tracking and passive 404 capture.
	 */
	public static function init() {
		add_action( 'upgrader_process_complete', array( __CLASS__, 'record_upgrade_event' ), 10, 2 );
		add_action( 'template_redirect', array( __CLASS__, 'record_404_hit' ) );
		add_action( 'eosite_cled_monthly_digest', array( __CLASS__, 'send_monthly_digest' ) );
		add_action( 'eosite_cled_uptime_ping', array( __CLASS__, 'run_uptime_ping' ) );
	}

	/**
	 * Sync optional monthly WP-Cron client maintenance digest schedule.
	 *
	 * @param array<string, mixed> $brand Brand & digest configuration.
	 */
	public static function sync_digest_cron( $brand ) {
		wp_clear_scheduled_hook( 'eosite_cled_monthly_digest' );
		if ( ! empty( $brand['digest_enabled'] ) && ! empty( $brand['digest_email'] ) ) {
			wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'eosite_cled_monthly_digest' );
		}
	}

	/**
	 * Send formatted monthly client maintenance summary email via wp_mail().
	 *
	 * @param bool $force_now Send immediately (manual preview) instead of checking 1st-of-month guard.
	 * @return array<string, mixed>
	 */
	public static function send_monthly_digest( $force_now = false ) {
		$brand = self::get_brand();
		$to    = ! empty( $brand['digest_email'] ) ? (string) $brand['digest_email'] : sanitize_email( (string) get_option( 'admin_email', '' ) );
		if ( ! is_email( $to ) ) {
			return array(
				'ok'      => false,
				'message' => __( 'Configure a valid client recipient email first.', 'eosite-careledger-reports' ),
			);
		}
		if ( ! $force_now ) {
			$ym = gmdate( 'Y-m' );
			if ( '01' !== gmdate( 'd' ) || get_option( 'eosite_cled_last_digest_ym', '' ) === $ym ) {
				return array( 'ok' => true, 'skipped' => true );
			}
			update_option( 'eosite_cled_last_digest_ym', $ym, false );
		}

		$qa      = Eosite_Cled_Qa::run_checks( false );
		$ledger  = get_option( EOSITE_CLED_OPT_UPDATES, array() );
		$hits    = get_option( EOSITE_CLED_OPT_404S, array() );
		$eco     = self::get_ecosystem_telemetry();
		$eco_str = '';
		foreach ( $eco as $item ) {
			$eco_str .= sprintf( "- %s: %s\n", $item['label'], $item['value'] );
		}
		$subject = sprintf( '[%s] Monthly WordPress Maintenance Report — %s (%s)', $brand['agency_name'], $brand['client_name'], gmdate( 'F Y' ) );
		$body    = sprintf(
			"%s — Monthly Maintenance & Launch Readiness Summary\nClient: %s (%s)\n\nLaunch Readiness Score: %d%% (%d PASS / %d WARN / %d FAIL)\nWordPress Core: %s | PHP: %s\nRecorded Updates: %d | Open 404 Paths: %d\n%s\nExecutive Note:\n%s\n",
			$brand['agency_name'],
			$brand['client_name'],
			home_url( '/' ),
			absint( $qa['score'] ),
			absint( $qa['pass'] ),
			absint( $qa['warn'] ),
			absint( $qa['fail'] ),
			get_bloginfo( 'version' ),
			PHP_VERSION,
			is_array( $ledger ) ? count( $ledger ) : 0,
			is_array( $hits ) ? count( $hits ) : 0,
			'' !== $eco_str ? "\nConnected EOSITE Telemetry:\n" . $eco_str : '',
			$brand['exec_note']
		);

		$sent = (bool) wp_mail( $to, $subject, $body );
		return array(
			'ok'      => $sent,
			'to'      => $to,
			'message' => $sent
				/* translators: %s: recipient email */
				? sprintf( __( 'Monthly client digest emailed to %s.', 'eosite-careledger-reports' ), $to )
				: __( 'wp_mail() failed to deliver digest. Check SMTP configuration.', 'eosite-careledger-reports' ),
		);
	}

	/**
	 * Log WordPress core, plugin, and theme upgrades chronologically (capped at 100 entries).
	 *
	 * @param mixed                $upgrader Upgrader instance.
	 * @param array<string, mixed> $options  Upgrade context.
	 */
	public static function record_upgrade_event( $upgrader, $options ) {
		if ( ! is_array( $options ) || empty( $options['type'] ) ) {
			return;
		}
		$ledger = get_option( EOSITE_CLED_OPT_UPDATES, array() );
		if ( ! is_array( $ledger ) ) {
			$ledger = array();
		}
		$actor = 'system-cron';
		if ( function_exists( 'wp_get_current_user' ) ) {
			$user = wp_get_current_user();
			if ( is_object( $user ) && ! empty( $user->user_login ) ) {
				$actor = sanitize_text_field( (string) $user->user_login );
			}
		}

		$summary = sanitize_text_field( (string) $options['type'] . ' ' . (string) ( $options['action'] ?? 'update' ) );
		if ( ! empty( $options['plugins'] ) && is_array( $options['plugins'] ) ) {
			$summary = 'Plugins: ' . implode( ', ', array_slice( array_map( 'sanitize_text_field', $options['plugins'] ), 0, 10 ) );
		} elseif ( ! empty( $options['themes'] ) && is_array( $options['themes'] ) ) {
			$summary = 'Themes: ' . implode( ', ', array_slice( array_map( 'sanitize_text_field', $options['themes'] ), 0, 6 ) );
		}

		array_unshift(
			$ledger,
			array(
				'ts'      => gmdate( 'Y-m-d H:i:s' ) . ' UTC',
				'type'    => sanitize_key( (string) $options['type'] ),
				'actor'   => $actor,
				'summary' => substr( $summary, 0, 220 ),
			)
		);
		update_option( EOSITE_CLED_OPT_UPDATES, array_slice( $ledger, 0, 100 ), false );
	}

	/**
	 * Passively capture non-scanner frontend 404 paths into a bounded 80-item ring buffer.
	 *
	 * @param string|null $override_uri Optional URI override for testing.
	 */
	public static function record_404_hit( $override_uri = null ) {
		if ( null === $override_uri ) {
			if ( ! function_exists( 'is_404' ) || ! is_404() || is_admin() ) {
				return;
			}
			$uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		} else {
			$uri = sanitize_text_field( (string) $override_uri );
		}

		if ( '' === $uri || preg_match( '#^/(?:\.well-known|wp-json)(?:/|$)|\.(?:map|env|php|sql|bak|zip)(?:$|\?)#i', $uri ) ) {
			return;
		}
		$log = get_option( EOSITE_CLED_OPT_404S, array() );
		if ( ! is_array( $log ) ) {
			$log = array();
		}
		$key = md5( $uri );
		if ( isset( $log[ $key ] ) ) {
			$entry            = $log[ $key ];
			$entry['hits']    = absint( $entry['hits'] ) + 1;
			$entry['last_ts'] = gmdate( 'Y-m-d H:i' ) . ' UTC';
			unset( $log[ $key ] );
			$log[ $key ] = $entry;
		} else {
			$log[ $key ] = array(
				'path'    => substr( $uri, 0, 180 ),
				'hits'    => 1,
				'last_ts' => gmdate( 'Y-m-d H:i' ) . ' UTC',
			);
		}
		if ( count( $log ) > 80 ) {
			$log = array_slice( $log, -80, null, true );
		}
		update_option( EOSITE_CLED_OPT_404S, $log, false );
	}

	/**
	 * Build Apache .htaccess and Nginx 301 redirect snippets from captured 404 paths.
	 *
	 * @return array<string, string>
	 */
	public static function export_301_rules() {
		$hits = get_option( EOSITE_CLED_OPT_404S, array() );
		if ( ! is_array( $hits ) ) {
			$hits = array();
		}
		$ht    = array( '# EOSITE CareLedger — Apache .htaccess 301 Redirects' );
		$nginx = array( '# EOSITE CareLedger — Nginx 301 Redirects' );

		foreach ( array_slice( $hits, 0, 30 ) as $row ) {
			$p       = (string) ( $row['path'] ?? '' );
			$ht[]    = 'Redirect 301 ' . $p . ' ' . home_url( '/' );
			$nginx[] = 'location = ' . $p . ' { return 301 /; }';
		}
		return array(
			'htaccess' => implode( "\n", $ht ),
			'nginx'    => implode( "\n", $nginx ),
		);
	}

	/**
	 * Safely read the final 35 non-empty lines (max 64KB chunk) from WP_CONTENT_DIR/debug.log.
	 *
	 * @param string|null $custom_path Optional file path override.
	 * @return array<int, string>
	 */
	public static function read_debug_log_tail( $custom_path = null ) {
		$base = defined( 'WP_CONTENT_DIR' ) ? WP_CONTENT_DIR : untrailingslashit( ABSPATH ) . '/wp-content';
		$file = null !== $custom_path ? $custom_path : trailingslashit( $base ) . 'debug.log';
		if ( ! file_exists( $file ) || ! is_readable( $file ) ) {
			return array();
		}
		$size  = (int) filesize( $file );
		$chunk = 65536;
		try {
			$spl = new SplFileObject( $file, 'rb' );
			if ( $size > $chunk ) {
				$spl->fseek( $size - $chunk );
			}
			$raw = (string) $spl->fread( $chunk );
		} catch ( Exception $e ) {
			return array();
		}

		$lines = array_values(
			array_filter(
				explode( "\n", str_replace( "\r\n", "\n", $raw ) ),
				static function ( $l ) {
					return '' !== trim( $l );
				}
			)
		);
		return array_slice( $lines, -35 );
	}

	/**
	 * Aggregate live metrics from active sibling EOSITE plugins with zero hard coupling.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function get_ecosystem_telemetry() {
		$items = array();

		if ( class_exists( 'Eosite_Bstn_Scanner' ) && class_exists( 'Eosite_Bstn_Firewall' ) ) {
			$sc      = Eosite_Bstn_Scanner::get_hardening_scorecard( Eosite_Bstn_Firewall::get_settings() );
			$last    = get_option( 'eosite_bstn_last_scan', array() );
			$finds   = ( is_array( $last ) && ! empty( $last['findings'] ) ) ? count( $last['findings'] ) : 0;
			$items[] = array(
				'slug'  => 'eosite-bastion-security',
				'label' => __( 'Bastion Security', 'eosite-careledger-reports' ),
				'value' => sprintf( '%d%% Hardened (%d Findings)', absint( $sc['score'] ?? 0 ), $finds ),
			);
		}

		if ( class_exists( 'Eosite_Apf_Profiler' ) ) {
			$st      = Eosite_Apf_Profiler::measure_autoload( 5 );
			$items[] = array(
				'slug'  => 'eosite-autoload-profiler',
				'label' => __( 'Autoload Budget', 'eosite-careledger-reports' ),
				'value' => sprintf( '%s KB (Score %d/100)', (string) ( $st['total_kb'] ?? '0' ), absint( $st['score'] ?? 0 ) ),
			);
		}

		if ( class_exists( 'Eosite_Lio_Engine' ) ) {
			$lio_cfg = get_option( 'eosite_lio_settings', array() );
			$fmt     = ( is_array( $lio_cfg ) && ! empty( $lio_cfg['format'] ) ) ? strtoupper( (string) $lio_cfg['format'] ) : 'WEBP/AVIF';
			$items[] = array(
				'slug'  => 'eosite-local-image-optimizer',
				'label' => __( 'ImageForge Media', 'eosite-careledger-reports' ),
				'value' => sprintf( 'Local %s Active', $fmt ),
			);
		}

		if ( class_exists( 'Eosite_Wcsp_Probe' ) ) {
			$wc_last = get_option( 'eosite_wcsp_last_result', array() );
			$wc_sc   = ( is_array( $wc_last ) && isset( $wc_last['score'] ) ) ? absint( $wc_last['score'] ) . '%' : __( 'Ready', 'eosite-careledger-reports' );
			$items[] = array(
				'slug'  => 'eosite-storeprobe-for-woocommerce',
				'label' => __( 'WooCommerce Checkout', 'eosite-careledger-reports' ),
				'value' => $wc_sc,
			);
		}

		return $items;
	}

	/**
	 * Export white-label brand, digest schedule & QA sign-off blueprint as JSON array.
	 *
	 * @return array<string, mixed>
	 */
	public static function export_blueprint() {
		$manual = get_option( EOSITE_CLED_OPT_MANUAL_QA, array() );
		return array(
			'plugin'      => 'eosite-careledger-reports',
			'version'     => EOSITE_CLED_VERSION,
			'exported_at' => gmdate( 'c' ),
			'brand'       => self::get_brand(),
			'manual_qa'   => is_array( $manual ) ? $manual : array(),
		);
	}

	/**
	 * Validate and import CareLedger blueprint JSON payload.
	 *
	 * @param array<string, mixed> $payload Decoded JSON array.
	 * @return array<string, mixed>
	 */
	public static function import_blueprint( $payload ) {
		if ( ! is_array( $payload ) || empty( $payload ) ) {
			return array(
				'ok'      => false,
				'code'    => 400,
				'message' => __( 'Invalid CareLedger JSON blueprint.', 'eosite-careledger-reports' ),
			);
		}
		if ( isset( $payload['plugin'] ) && 'eosite-careledger-reports' !== (string) $payload['plugin'] ) {
			return array(
				'ok'      => false,
				'code'    => 400,
				'message' => __( 'JSON blueprint belongs to a different plugin.', 'eosite-careledger-reports' ),
			);
		}
		$brand_in = isset( $payload['brand'] ) && is_array( $payload['brand'] ) ? $payload['brand'] : $payload;
		$clean    = self::sanitize_brand( $brand_in );
		update_option( EOSITE_CLED_OPT_BRAND, $clean, false );
		self::sync_digest_cron( $clean );

		if ( isset( $payload['manual_qa'] ) && is_array( $payload['manual_qa'] ) ) {
			$allowed = array_keys( Eosite_Cled_Qa::get_manual_checklist() );
			$saved   = array();
			foreach ( $allowed as $k ) {
				if ( ! empty( $payload['manual_qa'][ $k ] ) ) {
					$saved[ $k ] = 1;
				}
			}
			update_option( EOSITE_CLED_OPT_MANUAL_QA, $saved, false );
		}

		return array(
			'ok'      => true,
			'code'    => 200,
			'brand'   => $clean,
			'message' => __( 'CareLedger agency brand & QA blueprint imported.', 'eosite-careledger-reports' ),
		);
	}

	/**
	 * Ping homepage via wp_safe_remote_get() and append latency/status into 72-entry uptime ring.
	 *
	 * @return array<string, mixed>
	 */
	public static function run_uptime_ping() {
		$start = microtime( true );
		$resp  = wp_safe_remote_get(
			home_url( '/' ),
			array(
				'timeout'     => 8,
				'redirection' => 2,
			)
		);
		$ms   = (int) round( ( microtime( true ) - $start ) * 1000 );
		$code = is_wp_error( $resp ) ? 0 : (int) wp_remote_retrieve_response_code( $resp );
		$ok   = ( $code >= 200 && $code < 400 );

		$log = get_option( EOSITE_CLED_OPT_UPTIME, array() );
		if ( ! is_array( $log ) ) {
			$log = array();
		}
		$entry = array(
			'ts'   => gmdate( 'Y-m-d H:i' ) . ' UTC',
			'code' => $code,
			'ms'   => $ms,
			'ok'   => $ok ? 1 : 0,
		);
		$log[] = $entry;
		if ( count( $log ) > 72 ) {
			$log = array_slice( $log, -72 );
		}
		update_option( EOSITE_CLED_OPT_UPTIME, $log, false );
		return $entry;
	}

	/**
	 * Compute uptime percentage and average TTFB across recorded pings.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_uptime_summary() {
		$log = get_option( EOSITE_CLED_OPT_UPTIME, array() );
		if ( ! is_array( $log ) || empty( $log ) ) {
			return array(
				'checks'           => 0,
				'availability_pct' => 100.0,
				'avg_ms'           => 0,
				'last_code'        => 0,
				'recent'           => array(),
			);
		}
		$ok_cnt = 0;
		$sum_ms = 0;
		foreach ( $log as $r ) {
			if ( ! empty( $r['ok'] ) ) {
				++$ok_cnt;
			}
			$sum_ms += absint( $r['ms'] ?? 0 );
		}
		$total = count( $log );
		$last  = end( $log );
		return array(
			'checks'           => $total,
			'availability_pct' => round( ( $ok_cnt / max( 1, $total ) ) * 100, 2 ),
			'avg_ms'           => (int) round( $sum_ms / max( 1, $total ) ),
			'last_code'        => absint( is_array( $last ) ? ( $last['code'] ?? 0 ) : 0 ),
			'recent'           => array_slice( $log, -24 ),
		);
	}

	/**
	 * Persist an immutable monthly client report snapshot (capped to 12 months).
	 *
	 * @param string $ym Optional YYYY-MM key (defaults to current UTC month).
	 * @return array<string, mixed>
	 */
	public static function save_monthly_snapshot( $ym = '' ) {
		$key = preg_match( '/^\d{4}-\d{2}$/', (string) $ym ) ? (string) $ym : gmdate( 'Y-m' );
		$qa  = Eosite_Cled_Qa::run_checks( false );
		$br  = self::get_brand();
		$up  = self::get_uptime_summary();
		$psi = get_option( EOSITE_CLED_OPT_PSI, array() );
		$led = get_option( EOSITE_CLED_OPT_UPDATES, array() );
		$h4  = get_option( EOSITE_CLED_OPT_404S, array() );

		$snap = array(
			'month'            => $key,
			'captured_at'      => gmdate( 'Y-m-d H:i' ) . ' UTC',
			'agency_name'      => $br['agency_name'],
			'client_name'      => $br['client_name'],
			'qa_score'         => absint( $qa['score'] ),
			'wp_version'       => (string) get_bloginfo( 'version' ),
			'php_version'      => PHP_VERSION,
			'updates_count'    => is_array( $led ) ? count( $led ) : 0,
			'open_404s'        => is_array( $h4 ) ? count( $h4 ) : 0,
			'availability_pct' => (float) $up['availability_pct'],
			'avg_ttfb_ms'      => (int) $up['avg_ms'],
			'psi'              => is_array( $psi ) ? $psi : array(),
			'ecosystem'        => self::get_ecosystem_telemetry(),
			'exec_note'        => $br['exec_note'],
		);

		$archives = get_option( EOSITE_CLED_OPT_ARCHIVES, array() );
		if ( ! is_array( $archives ) ) {
			$archives = array();
		}
		$archives[ $key ] = $snap;
		krsort( $archives );
		if ( count( $archives ) > 12 ) {
			$archives = array_slice( $archives, 0, 12, true );
		}
		update_option( EOSITE_CLED_OPT_ARCHIVES, $archives, false );
		return $snap;
	}

	/**
	 * Retrieve saved monthly client report archive snapshots.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_archived_snapshots() {
		$archives = get_option( EOSITE_CLED_OPT_ARCHIVES, array() );
		return is_array( $archives ) ? $archives : array();
	}
}
