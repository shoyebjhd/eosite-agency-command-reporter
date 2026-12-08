<?php
/**
 * REST API endpoints for EOSITE CareLedger Studio.
 *
 * @package Eosite_CareLedger_Reports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Eosite_Cled_Rest
 */
class Eosite_Cled_Rest {

	/**
	 * Register REST init hook.
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/**
	 * Admin capability check.
	 *
	 * @return bool
	 */
	public static function can_manage() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Register routes under eosite-cled/v1.
	 */
	public static function register_routes() {
		register_rest_route(
			'eosite-cled/v1',
			'/brand',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'save_brand' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/manual-qa',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'save_manual_qa' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/dom-probe',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'run_dom_probe' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/clear-404',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'clear_404' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/send-digest',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'send_digest' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/test-mail',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'test_mail' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/broken-links',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'scan_broken_links' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/ecosystem',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_ecosystem' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/blueprint',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( __CLASS__, 'get_blueprint' ),
					'permission_callback' => array( __CLASS__, 'can_manage' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( __CLASS__, 'import_blueprint' ),
					'permission_callback' => array( __CLASS__, 'can_manage' ),
				),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/snapshots',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( __CLASS__, 'get_snapshots' ),
					'permission_callback' => array( __CLASS__, 'can_manage' ),
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( __CLASS__, 'save_snapshot' ),
					'permission_callback' => array( __CLASS__, 'can_manage' ),
				),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/uptime-ping',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'uptime_ping' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'eosite-cled/v1',
			'/psi-snapshot',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'psi_snapshot' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);
	}

	/**
	 * POST /brand
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response
	 */
	public static function save_brand( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		$clean  = Eosite_Cled_Ledger::sanitize_brand( is_array( $params ) ? $params : array() );
		update_option( EOSITE_CLED_OPT_BRAND, $clean, false );
		Eosite_Cled_Ledger::sync_digest_cron( $clean );
		return rest_ensure_response(
			array(
				'saved' => true,
				'brand' => $clean,
			)
		);
	}

	/**
	 * POST /manual-qa
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response
	 */
	public static function save_manual_qa( WP_REST_Request $request ) {
		$params  = $request->get_json_params();
		$allowed = array_keys( Eosite_Cled_Qa::get_manual_checklist() );
		$saved   = array();
		if ( is_array( $params ) ) {
			foreach ( $allowed as $key ) {
				if ( ! empty( $params[ $key ] ) ) {
					$saved[ $key ] = 1;
				}
			}
		}
		update_option( EOSITE_CLED_OPT_MANUAL_QA, $saved, false );
		return rest_ensure_response(
			array(
				'saved'  => true,
				'checks' => $saved,
			)
		);
	}

	/**
	 * POST /dom-probe
	 *
	 * @return WP_REST_Response
	 */
	public static function run_dom_probe() {
		return rest_ensure_response( Eosite_Cled_Qa::probe_homepage_dom() );
	}

	/**
	 * POST /clear-404
	 *
	 * @return WP_REST_Response
	 */
	public static function clear_404() {
		update_option( EOSITE_CLED_OPT_404S, array(), false );
		return rest_ensure_response( array( 'cleared' => true ) );
	}

	/**
	 * POST /send-digest
	 *
	 * @return WP_REST_Response
	 */
	public static function send_digest() {
		return rest_ensure_response( Eosite_Cled_Ledger::send_monthly_digest( true ) );
	}

	/**
	 * POST /test-mail
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response
	 */
	public static function test_mail( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		$to     = is_array( $params ) && isset( $params['email'] ) ? (string) $params['email'] : '';
		return rest_ensure_response( Eosite_Cled_Qa::test_mail_delivery( $to ) );
	}

	/**
	 * POST /broken-links
	 *
	 * @return WP_REST_Response
	 */
	public static function scan_broken_links() {
		return rest_ensure_response( Eosite_Cled_Qa::scan_internal_links( 40 ) );
	}

	/**
	 * GET /ecosystem
	 *
	 * @return WP_REST_Response
	 */
	public static function get_ecosystem() {
		return rest_ensure_response(
			array(
				'items' => Eosite_Cled_Ledger::get_ecosystem_telemetry(),
			)
		);
	}

	/**
	 * GET /blueprint
	 *
	 * @return WP_REST_Response
	 */
	public static function get_blueprint() {
		return rest_ensure_response( Eosite_Cled_Ledger::export_blueprint() );
	}

	/**
	 * POST /blueprint
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response
	 */
	public static function import_blueprint( WP_REST_Request $request ) {
		$params  = (array) $request->get_json_params();
		$payload = isset( $params['payload'] ) && is_string( $params['payload'] )
			? json_decode( $params['payload'], true )
			: $params;
		$res     = Eosite_Cled_Ledger::import_blueprint( is_array( $payload ) ? $payload : array() );
		return new WP_REST_Response( $res, (int) $res['code'] );
	}

	/**
	 * GET /snapshots — list saved monthly report archive snapshots.
	 *
	 * @return WP_REST_Response
	 */
	public static function get_snapshots() {
		return rest_ensure_response( array( 'snapshots' => Eosite_Cled_Ledger::get_archived_snapshots() ) );
	}

	/**
	 * POST /snapshots — capture/update monthly client report snapshot.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response
	 */
	public static function save_snapshot( WP_REST_Request $request ) {
		$params = (array) $request->get_json_params();
		$snap   = Eosite_Cled_Ledger::save_monthly_snapshot( (string) ( $params['month'] ?? '' ) );
		return rest_ensure_response( array( 'saved' => true, 'snapshot' => $snap ) );
	}

	/**
	 * POST /uptime-ping — execute homepage uptime/TTFB ping and return updated summary.
	 *
	 * @return WP_REST_Response
	 */
	public static function uptime_ping() {
		$ping = Eosite_Cled_Ledger::run_uptime_ping();
		return rest_ensure_response(
			array(
				'ping'    => $ping,
				'summary' => Eosite_Cled_Ledger::get_uptime_summary(),
			)
		);
	}

	/**
	 * POST /psi-snapshot — capture live Google PageSpeed Insights snapshot on demand.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response
	 */
	public static function psi_snapshot( WP_REST_Request $request ) {
		$params = (array) $request->get_json_params();
		$strat  = sanitize_key( (string) ( $params['strategy'] ?? 'mobile' ) );
		$key    = sanitize_text_field( (string) ( $params['api_key'] ?? '' ) );
		return rest_ensure_response( Eosite_Cled_Qa::fetch_psi_snapshot( $strat, $key ) );
	}
}
