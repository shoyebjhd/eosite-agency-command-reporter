<?php
/**
 * Admin Studio UI & Global WP-Admin Cmd+K Spotlight Command Palette for EOSITE CareLedger.
 *
 * @package Eosite_CareLedger_Reports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Eosite_Cled_Admin
 */
class Eosite_Cled_Admin {

	/**
	 * Register admin hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_filter( 'plugin_action_links_' . EOSITE_CLED_BASENAME, array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Register submenu under Tools.
	 */
	public static function register_menu() {
		add_management_page(
			__( 'EOSITE CareLedger & Launch QA', 'eosite-careledger-reports' ),
			__( 'CareLedger QA', 'eosite-careledger-reports' ),
			'manage_options',
			'eosite-careledger-reports',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Add Studio link on Plugins list table.
	 *
	 * @param array<int, string> $links Existing links.
	 * @return array<int, string>
	 */
	public static function action_links( $links ) {
		$url = admin_url( 'tools.php?page=eosite-careledger-reports' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Agency Studio', 'eosite-careledger-reports' ) . '</a>' );
		return $links;
	}

	/**
	 * Enqueue Cmd+K Spotlight globally in WP-Admin and Studio assets on the CareLedger page.
	 *
	 * @param string $hook Current admin screen suffix.
	 */
	public static function enqueue_assets( $hook ) {
		if ( current_user_can( 'edit_posts' ) ) {
			wp_enqueue_style( 'eosite-cled-cmdk', EOSITE_CLED_URL . 'assets/cmdk.css', array(), EOSITE_CLED_VERSION );
			wp_enqueue_script( 'eosite-cled-cmdk', EOSITE_CLED_URL . 'assets/cmdk.js', array(), EOSITE_CLED_VERSION, true );

			$cmds = array(
				array( 'cat' => 'Core', 'label' => __( 'Dashboard Home', 'eosite-careledger-reports' ), 'url' => admin_url( 'index.php' ) ),
				array( 'cat' => 'Content', 'label' => __( 'All Pages', 'eosite-careledger-reports' ), 'url' => admin_url( 'edit.php?post_type=page' ) ),
				array( 'cat' => 'Content', 'label' => __( 'All Posts', 'eosite-careledger-reports' ), 'url' => admin_url( 'edit.php' ) ),
				array( 'cat' => 'Content', 'label' => __( 'Add New Post', 'eosite-careledger-reports' ), 'url' => admin_url( 'post-new.php' ) ),
				array( 'cat' => 'Media', 'label' => __( 'Media Library', 'eosite-careledger-reports' ), 'url' => admin_url( 'upload.php' ) ),
				array( 'cat' => 'System', 'label' => __( 'Plugins Manager', 'eosite-careledger-reports' ), 'url' => admin_url( 'plugins.php' ) ),
				array( 'cat' => 'System', 'label' => __( 'Themes', 'eosite-careledger-reports' ), 'url' => admin_url( 'themes.php' ) ),
				array( 'cat' => 'System', 'label' => __( 'Site Health', 'eosite-careledger-reports' ), 'url' => admin_url( 'site-health.php' ) ),
				array( 'cat' => 'Settings', 'label' => __( 'Permalinks Settings', 'eosite-careledger-reports' ), 'url' => admin_url( 'options-permalink.php' ) ),
				array( 'cat' => 'Agency', 'label' => __( 'CareLedger Reports & Launch QA', 'eosite-careledger-reports' ), 'url' => admin_url( 'tools.php?page=eosite-careledger-reports' ) ),
			);
			if ( class_exists( 'WooCommerce' ) ) {
				$cmds[] = array( 'cat' => 'Woo', 'label' => __( 'WooCommerce Orders', 'eosite-careledger-reports' ), 'url' => admin_url( 'admin.php?page=wc-orders' ) );
				$cmds[] = array( 'cat' => 'Woo', 'label' => __( 'WooCommerce Products', 'eosite-careledger-reports' ), 'url' => admin_url( 'edit.php?post_type=product' ) );
			}
			wp_localize_script(
				'eosite-cled-cmdk',
				'eositeCledCmdk',
				array(
					'cmds'        => $cmds,
					'placeholder' => __( 'Jump to any WP-Admin screen, WooCommerce or Agency Tool (Up/Down + Enter)...', 'eosite-careledger-reports' ),
				)
			);
		}

		if ( 'tools_page_eosite-careledger-reports' === $hook ) {
			wp_enqueue_style( 'eosite-cled-admin', EOSITE_CLED_URL . 'assets/admin.css', array(), EOSITE_CLED_VERSION );
			wp_enqueue_script( 'eosite-cled-admin', EOSITE_CLED_URL . 'assets/admin.js', array(), EOSITE_CLED_VERSION, true );
			wp_localize_script(
				'eosite-cled-admin',
				'eositeCledData',
				array(
					'restUrl' => esc_url_raw( rest_url( 'eosite-cled/v1/' ) ),
					'nonce'   => wp_create_nonce( 'wp_rest' ),
					'i18n'    => array(
						'brandSaved' => __( 'White-label profile updated.', 'eosite-careledger-reports' ),
						'qaSaved'    => __( 'Manual agency sign-off saved.', 'eosite-careledger-reports' ),
						'cleared404' => __( '404 broken URL log cleared.', 'eosite-careledger-reports' ),
						'copied'     => __( 'Copied to clipboard.', 'eosite-careledger-reports' ),
						'probing'    => __( 'Probing live homepage DOM & HTTPS assets...', 'eosite-careledger-reports' ),
						'error'      => __( 'Request failed. Please retry.', 'eosite-careledger-reports' ),
					),
				)
			);
		}
	}

	/**
	 * Render Studio v2 4-Tab Agency Control Tower.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$brand     = Eosite_Cled_Ledger::get_brand();
		$accent    = $brand['accent_color'];
		$ledger    = get_option( EOSITE_CLED_OPT_UPDATES, array() );
		$ledger    = is_array( $ledger ) ? $ledger : array();
		$hits      = get_option( EOSITE_CLED_OPT_404S, array() );
		$hits      = is_array( $hits ) ? $hits : array();
		$rules_301 = Eosite_Cled_Ledger::export_301_rules();
		$qa        = Eosite_Cled_Qa::run_checks( false );
		$manual    = Eosite_Cled_Qa::get_manual_checklist();
		$checked_m = get_option( EOSITE_CLED_OPT_MANUAL_QA, array() );
		$checked_m = is_array( $checked_m ) ? $checked_m : array();
		$md_cert   = Eosite_Cled_Qa::build_markdown_certificate( $qa );
		$dbg_lines = Eosite_Cled_Ledger::read_debug_log_tail();

		$plugins = function_exists( 'get_plugins' ) ? get_plugins() : array();
		$active  = (array) get_option( 'active_plugins', array() );

		$circ   = 176;
		$offset = (int) round( $circ * ( 1 - ( $qa['score'] / 100 ) ) );
		$tone   = ( 0 === $qa['fail'] && $qa['score'] >= 80 ) ? '' : ( $qa['fail'] > 0 ? 'eosite-cled-tone-crit' : 'eosite-cled-tone-warn' );

		$summary_txt = sprintf(
			"CareLedger Agency Report (%s — %s)\nLaunch Readiness: %d%% | WP: %s | PHP: %s | Active Plugins: %d/%d | Updates Logged: %d | Open 404s: %d\nNote: %s",
			gmdate( 'M Y' ),
			home_url( '/' ),
			absint( $qa['score'] ),
			get_bloginfo( 'version' ),
			PHP_VERSION,
			count( $active ),
			count( $plugins ),
			count( $ledger ),
			count( $hits ),
			$brand['exec_note']
		);
		?>
		<div class="wrap eosite-cled-studio">
			<div class="eosite-cled-hero eosite-cled-no-print">
				<div>
					<div class="eosite-cled-kicker">
						<span class="eosite-cled-dot"></span>
						<span><?php esc_html_e( 'EOSITE AGENCY OPERATIONS & LAUNCH QA SUITE', 'eosite-careledger-reports' ); ?></span>
						<span class="eosite-cled-ver">v<?php echo esc_html( EOSITE_CLED_VERSION ); ?></span>
					</div>
					<h1><?php esc_html_e( 'EOSITE CareLedger – Agency Client Reports & Launch QA', 'eosite-careledger-reports' ); ?></h1>
					<p><?php esc_html_e( 'White-label monthly PDF client maintenance reports, 25-point pre-launch flight deck, passive 404 redirect exporter, debug.log tail, and global WP-Admin Cmd+K Spotlight.', 'eosite-careledger-reports' ); ?></p>
				</div>
				<div class="eosite-cled-hero-actions">
					<button type="button" class="eosite-cled-btn eosite-cled-btn-ghost eosite-cled-copy" data-copy="<?php echo esc_attr( $summary_txt ); ?>"><?php esc_html_e( 'Copy Summary', 'eosite-careledger-reports' ); ?></button>
					<button type="button" class="eosite-cled-btn eosite-cled-btn-ghost" id="eosite-cled-open-cmdk"><?php esc_html_e( 'Cmd+K Spotlight', 'eosite-careledger-reports' ); ?></button>
					<button type="button" class="eosite-cled-btn eosite-cled-btn-primary" id="eosite-cled-print-btn"><?php esc_html_e( 'Print / Save PDF', 'eosite-careledger-reports' ); ?></button>
				</div>
			</div>

			<div class="eosite-cled-kpi-grid eosite-cled-no-print">
				<div class="eosite-cled-card eosite-cled-gauge-card <?php echo esc_attr( $tone ); ?>">
					<svg class="eosite-cled-ring" viewBox="0 0 68 68" aria-hidden="true">
						<circle class="eosite-cled-ring-bg" cx="34" cy="34" r="28"></circle>
						<circle class="eosite-cled-ring-fg" cx="34" cy="34" r="28" stroke-dasharray="<?php echo esc_attr( (string) $circ ); ?>" stroke-dashoffset="<?php echo esc_attr( (string) $offset ); ?>"></circle>
					</svg>
					<div>
						<div class="eosite-cled-kpi-lbl"><?php esc_html_e( 'Launch Readiness', 'eosite-careledger-reports' ); ?></div>
						<div class="eosite-cled-kpi-val"><?php echo absint( $qa['score'] ); ?><span>%</span></div>
						<div class="eosite-cled-kpi-sub"><?php echo absint( $qa['pass'] ); ?> PASS · <?php echo absint( $qa['warn'] ); ?> WARN · <?php echo absint( $qa['fail'] ); ?> FAIL</div>
					</div>
				</div>
				<div class="eosite-cled-card">
					<div class="eosite-cled-kpi-lbl"><?php esc_html_e( 'Updates Recorded', 'eosite-careledger-reports' ); ?></div>
					<div class="eosite-cled-kpi-val"><?php echo count( $ledger ); ?></div>
					<div class="eosite-cled-kpi-sub"><?php esc_html_e( 'Core, plugin & theme audit trail', 'eosite-careledger-reports' ); ?></div>
				</div>
				<div class="eosite-cled-card">
					<div class="eosite-cled-kpi-lbl"><?php esc_html_e( '404 Paths Captured', 'eosite-careledger-reports' ); ?></div>
					<div class="eosite-cled-kpi-val"><?php echo count( $hits ); ?></div>
					<div class="eosite-cled-kpi-sub"><?php esc_html_e( 'Ready for Apache/Nginx 301 export', 'eosite-careledger-reports' ); ?></div>
				</div>
				<div class="eosite-cled-card">
					<div class="eosite-cled-kpi-lbl"><?php esc_html_e( 'Runtime Stack', 'eosite-careledger-reports' ); ?></div>
					<div class="eosite-cled-kpi-val">WP <?php echo esc_html( get_bloginfo( 'version' ) ); ?></div>
					<div class="eosite-cled-kpi-sub">PHP <?php echo esc_html( PHP_VERSION ); ?> · <?php echo is_ssl() ? 'HTTPS' : 'HTTP'; ?></div>
				</div>
			</div>

			<div class="eosite-cled-tabs eosite-cled-no-print" role="tablist">
				<button type="button" class="eosite-cled-tab is-active" data-tab="report" role="tab" aria-selected="true"><?php esc_html_e( 'Client PDF Report & Ledger', 'eosite-careledger-reports' ); ?></button>
				<button type="button" class="eosite-cled-tab" data-tab="launchqa" role="tab" aria-selected="false"><?php esc_html_e( '25-Point Launch QA', 'eosite-careledger-reports' ); ?></button>
				<button type="button" class="eosite-cled-tab" data-tab="redirects" role="tab" aria-selected="false"><?php esc_html_e( '404 Monitor & 301 Rules', 'eosite-careledger-reports' ); ?></button>
				<button type="button" class="eosite-cled-tab" data-tab="debuglog" role="tab" aria-selected="false"><?php esc_html_e( 'PHP debug.log Tail', 'eosite-careledger-reports' ); ?></button>
			</div>

			<section class="eosite-cled-tab-pane is-active" data-pane="report">
				<div class="eosite-cled-panel eosite-cled-no-print" style="margin-bottom:14px;">
					<div class="eosite-cled-panel-head">
						<h2><?php esc_html_e( 'White-Label Client Report Branding & Scheduled Monthly Digest', 'eosite-careledger-reports' ); ?></h2>
						<div class="eosite-cled-row-actions">
							<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-ping-uptime"><?php esc_html_e( 'Ping Uptime & TTFB', 'eosite-careledger-reports' ); ?></button>
							<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-fetch-psi"><?php esc_html_e( 'Fetch Live PSI Scores', 'eosite-careledger-reports' ); ?></button>
							<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-save-snapshot"><?php esc_html_e( 'Archive Month Snapshot', 'eosite-careledger-reports' ); ?></button>
							<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-send-digest"><?php esc_html_e( 'Email Monthly Digest Preview', 'eosite-careledger-reports' ); ?></button>
						</div>
					</div>
					<div class="eosite-cled-brand-grid">
						<input type="text" id="eosite-cled-agency" value="<?php echo esc_attr( $brand['agency_name'] ); ?>" placeholder="<?php esc_attr_e( 'Agency Name', 'eosite-careledger-reports' ); ?>">
						<input type="text" id="eosite-cled-client" value="<?php echo esc_attr( $brand['client_name'] ); ?>" placeholder="<?php esc_attr_e( 'Client Name', 'eosite-careledger-reports' ); ?>">
						<input type="color" id="eosite-cled-accent" value="<?php echo esc_attr( $accent ); ?>" aria-label="<?php esc_attr_e( 'Brand Accent Color', 'eosite-careledger-reports' ); ?>">
						<input type="text" id="eosite-cled-note" value="<?php echo esc_attr( $brand['exec_note'] ); ?>" placeholder="<?php esc_attr_e( 'Monthly Executive Note', 'eosite-careledger-reports' ); ?>">
						<button type="button" class="eosite-cled-btn eosite-cled-btn-primary" id="eosite-cled-save-brand"><?php esc_html_e( 'Update Preview', 'eosite-careledger-reports' ); ?></button>
					</div>
					<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-top:10px;font-size:12.5px;">
						<label style="display:inline-flex;align-items:center;gap:6px;font-weight:600;">
							<input type="checkbox" id="eosite-cled-digest-en" <?php checked( ! empty( $brand['digest_enabled'] ) ); ?>>
							<span><?php esc_html_e( 'Auto-email monthly maintenance summary (1st of each month)', 'eosite-careledger-reports' ); ?></span>
						</label>
						<input type="email" id="eosite-cled-digest-email" value="<?php echo esc_attr( (string) ( $brand['digest_email'] ?? '' ) ); ?>" placeholder="client@example.com" style="border:1px solid #cbd5e1;border-radius:8px;padding:6px 10px;font-size:12.5px;min-width:240px;">
						<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-export-bp"><?php esc_html_e( 'Export Blueprint JSON', 'eosite-careledger-reports' ); ?></button>
						<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-toggle-imp"><?php esc_html_e( 'Import Blueprint', 'eosite-careledger-reports' ); ?></button>
					</div>
					<div id="eosite-cled-imp-box" style="margin-top:10px;" hidden>
						<textarea id="eosite-cled-bp-textarea" rows="3" style="width:100%;font-family:monospace;font-size:12px;margin-bottom:6px;" placeholder="<?php esc_attr_e( 'Paste CareLedger agency brand/QA blueprint JSON...', 'eosite-careledger-reports' ); ?>"></textarea>
						<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-import-bp"><?php esc_html_e( 'Apply Blueprint JSON', 'eosite-careledger-reports' ); ?></button>
					</div>
				</div>

				<div class="eosite-cled-report-sheet" style="border-top: 6px solid <?php echo esc_attr( $accent ); ?>;">
					<div class="eosite-cled-sheet-head">
						<div>
							<div class="eosite-cled-sheet-kicker" style="color:<?php echo esc_attr( $accent ); ?>;"><?php echo esc_html( $brand['agency_name'] ); ?></div>
							<h2><?php esc_html_e( 'Monthly WordPress Maintenance & Readiness Report', 'eosite-careledger-reports' ); ?></h2>
						</div>
						<div class="eosite-cled-sheet-meta">
							<strong><?php echo esc_html( $brand['client_name'] ); ?></strong><br>
							<span><?php echo esc_html( gmdate( 'F Y' ) ); ?> · <?php echo esc_html( home_url( '/' ) ); ?></span>
						</div>
					</div>
					<p class="eosite-cled-sheet-note"><?php echo esc_html( $brand['exec_note'] ); ?></p>
					<div class="eosite-cled-sheet-stats">
						<div><span><?php esc_html_e( 'Launch QA Score', 'eosite-careledger-reports' ); ?></span><strong><?php echo absint( $qa['score'] ); ?>%</strong></div>
						<div><span><?php esc_html_e( 'WordPress Core', 'eosite-careledger-reports' ); ?></span><strong><?php echo esc_html( get_bloginfo( 'version' ) ); ?></strong></div>
						<div><span><?php esc_html_e( 'PHP Runtime', 'eosite-careledger-reports' ); ?></span><strong><?php echo esc_html( PHP_VERSION ); ?></strong></div>
						<div><span><?php esc_html_e( 'Active Plugins', 'eosite-careledger-reports' ); ?></span><strong><?php echo count( $active ) . ' / ' . count( $plugins ); ?></strong></div>
						<?php $up_sum = Eosite_Cled_Ledger::get_uptime_summary(); ?>
						<div><span><?php esc_html_e( 'Site Availability', 'eosite-careledger-reports' ); ?></span><strong><?php echo esc_html( $up_sum['availability_pct'] . '% (' . $up_sum['avg_ms'] . 'ms)' ); ?></strong></div>
						<?php $psi_snap = get_option( EOSITE_CLED_OPT_PSI, array() ); ?>
						<?php if ( is_array( $psi_snap ) && ! empty( $psi_snap['ok'] ) ) : ?>
							<div><span><?php esc_html_e( 'PageSpeed (Mobile)', 'eosite-careledger-reports' ); ?></span><strong><?php echo esc_html( 'Perf ' . absint( $psi_snap['performance'] ) . ' · SEO ' . absint( $psi_snap['seo'] ) ); ?></strong></div>
						<?php endif; ?>
					</div>
					<?php $archives = Eosite_Cled_Ledger::get_archived_snapshots(); ?>
					<?php if ( ! empty( $archives ) ) : ?>
						<h3><?php esc_html_e( 'Archived Monthly Maintenance Snapshots', 'eosite-careledger-reports' ); ?></h3>
						<div class="eosite-cled-table-wrap" style="margin-bottom:14px;">
							<table class="eosite-cled-table">
								<thead><tr><th><?php esc_html_e( 'Month', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'QA Score', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Availability / TTFB', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Updates / 404s', 'eosite-careledger-reports' ); ?></th></tr></thead>
								<tbody>
									<?php foreach ( $archives as $arc ) : ?>
										<tr>
											<td><code><?php echo esc_html( (string) ( $arc['month'] ?? '' ) ); ?></code></td>
											<td><strong><?php echo absint( $arc['qa_score'] ?? 0 ); ?>%</strong></td>
											<td><?php echo esc_html( ( $arc['availability_pct'] ?? 100 ) . '% · ' . absint( $arc['avg_ttfb_ms'] ?? 0 ) . 'ms' ); ?></td>
											<td><?php echo absint( $arc['updates_count'] ?? 0 ) . ' / ' . absint( $arc['open_404s'] ?? 0 ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
					<?php $eco_items = Eosite_Cled_Ledger::get_ecosystem_telemetry(); ?>
					<?php if ( ! empty( $eco_items ) ) : ?>
						<h3><?php esc_html_e( 'Connected EOSITE Stack Health', 'eosite-careledger-reports' ); ?></h3>
						<div class="eosite-cled-sheet-stats">
							<?php foreach ( $eco_items as $ei ) : ?>
								<div><span><?php echo esc_html( $ei['label'] ); ?></span><strong><?php echo esc_html( $ei['value'] ); ?></strong></div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<h3><?php esc_html_e( 'Chronological Update Audit Ledger', 'eosite-careledger-reports' ); ?></h3>
					<div class="eosite-cled-table-wrap">
						<table class="eosite-cled-table">
							<thead><tr><th><?php esc_html_e( 'Date (UTC)', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Component Update', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Actor', 'eosite-careledger-reports' ); ?></th></tr></thead>
							<tbody>
								<?php if ( empty( $ledger ) ) : ?>
									<tr><td colspan="3"><?php esc_html_e( 'All WordPress core, plugin, and theme updates will be recorded here automatically.', 'eosite-careledger-reports' ); ?></td></tr>
								<?php else : ?>
									<?php foreach ( array_slice( $ledger, 0, 20 ) as $u ) : ?>
										<tr>
											<td><code><?php echo esc_html( (string) ( $u['ts'] ?? '' ) ); ?></code></td>
											<td><?php echo esc_html( (string) ( $u['summary'] ?? '' ) ); ?></td>
											<td><?php echo esc_html( (string) ( $u['actor'] ?? '' ) ); ?></td>
										</tr>
									<?php endforeach; ?>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</section>

			<section class="eosite-cled-tab-pane" data-pane="launchqa">
				<div class="eosite-cled-panel" style="margin-bottom:14px;">
					<div class="eosite-cled-panel-head">
						<h2><?php esc_html_e( '25-Point Pre-Launch QA Flight Deck', 'eosite-careledger-reports' ); ?></h2>
						<div class="eosite-cled-row-actions">
							<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-test-mail-btn"><?php esc_html_e( 'Test wp_mail() SMTP', 'eosite-careledger-reports' ); ?></button>
							<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-dom-probe-btn"><?php esc_html_e( 'Probe Live HTML & SSL', 'eosite-careledger-reports' ); ?></button>
							<button type="button" class="eosite-cled-btn-sm" id="eosite-cled-broken-links-btn"><?php esc_html_e( 'Scan Internal Links', 'eosite-careledger-reports' ); ?></button>
							<button type="button" class="eosite-cled-btn-sm eosite-cled-copy" data-copy="<?php echo esc_attr( $md_cert ); ?>"><?php esc_html_e( 'Copy Certificate Markdown', 'eosite-careledger-reports' ); ?></button>
						</div>
					</div>
					<pre class="eosite-cled-code-pre" id="eosite-cled-dom-output" hidden></pre>
					<div class="eosite-cled-filters">
						<button type="button" class="eosite-cled-filter is-active" data-status="ALL"><?php esc_html_e( 'All 25 Checks', 'eosite-careledger-reports' ); ?></button>
						<button type="button" class="eosite-cled-filter" data-status="FAIL"><?php esc_html_e( 'Failures', 'eosite-careledger-reports' ); ?> (<?php echo absint( $qa['fail'] ); ?>)</button>
						<button type="button" class="eosite-cled-filter" data-status="WARN"><?php esc_html_e( 'Warnings', 'eosite-careledger-reports' ); ?> (<?php echo absint( $qa['warn'] ); ?>)</button>
						<button type="button" class="eosite-cled-filter" data-status="PASS"><?php esc_html_e( 'Passed', 'eosite-careledger-reports' ); ?> (<?php echo absint( $qa['pass'] ); ?>)</button>
					</div>
					<div class="eosite-cled-table-wrap">
						<table class="eosite-cled-table" id="eosite-cled-qa-table">
							<thead><tr><th>#</th><th><?php esc_html_e( 'Category', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Flight Check', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Status', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Result & Remediation', 'eosite-careledger-reports' ); ?></th></tr></thead>
							<tbody>
								<?php foreach ( $qa['checks'] as $row ) : ?>
									<tr data-status="<?php echo esc_attr( $row['status'] ); ?>">
										<td><code><?php echo esc_html( $row['id'] ); ?></code></td>
										<td><span class="eosite-cled-pill"><?php echo esc_html( $row['cat'] ); ?></span></td>
										<td><strong><?php echo esc_html( $row['label'] ); ?></strong></td>
										<td><span class="eosite-cled-pill <?php echo 'PASS' === $row['status'] ? 'is-good' : ( 'FAIL' === $row['status'] ? 'is-crit' : 'is-warn' ); ?>"><?php echo esc_html( $row['status'] ); ?></span></td>
										<td>
											<div><?php echo esc_html( $row['detail'] ); ?></div>
											<?php if ( 'PASS' !== $row['status'] ) : ?>
												<div class="eosite-cled-fix"><?php esc_html_e( 'Fix:', 'eosite-careledger-reports' ); ?> <?php echo esc_html( $row['fix'] ); ?></div>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>

				<div class="eosite-cled-panel">
					<div class="eosite-cled-panel-head">
						<h2><?php esc_html_e( 'Manual Agency Sign-Off (Included in Launch Certificate)', 'eosite-careledger-reports' ); ?></h2>
						<button type="button" class="eosite-cled-btn eosite-cled-btn-primary" id="eosite-cled-save-manual"><?php esc_html_e( 'Save Sign-Off', 'eosite-careledger-reports' ); ?></button>
					</div>
					<div class="eosite-cled-manual-grid">
						<?php foreach ( $manual as $mk => $ml ) : ?>
							<label class="eosite-cled-manual-item">
								<input type="checkbox" data-cled-manual="<?php echo esc_attr( $mk ); ?>" <?php checked( ! empty( $checked_m[ $mk ] ) ); ?>>
								<span><?php echo esc_html( $ml ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section class="eosite-cled-tab-pane" data-pane="redirects">
				<div class="eosite-cled-panel">
					<div class="eosite-cled-panel-head">
						<h2><?php esc_html_e( '404 Broken URL Monitor & 301 Exporter', 'eosite-careledger-reports' ); ?></h2>
						<div class="eosite-cled-row-actions">
							<button type="button" class="eosite-cled-btn-sm eosite-cled-copy" data-copy="<?php echo esc_attr( $rules_301['htaccess'] ); ?>"><?php esc_html_e( 'Copy .htaccess 301s', 'eosite-careledger-reports' ); ?></button>
							<button type="button" class="eosite-cled-btn-sm eosite-cled-copy" data-copy="<?php echo esc_attr( $rules_301['nginx'] ); ?>"><?php esc_html_e( 'Copy Nginx 301s', 'eosite-careledger-reports' ); ?></button>
							<button type="button" class="eosite-cled-btn-sm eosite-cled-btn-warn" id="eosite-cled-clear-404"><?php esc_html_e( 'Clear Log', 'eosite-careledger-reports' ); ?></button>
						</div>
					</div>
					<div class="eosite-cled-table-wrap">
						<table class="eosite-cled-table">
							<thead><tr><th><?php esc_html_e( 'Missing Path', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Hits', 'eosite-careledger-reports' ); ?></th><th><?php esc_html_e( 'Last Seen', 'eosite-careledger-reports' ); ?></th></tr></thead>
							<tbody>
								<?php if ( empty( $hits ) ) : ?>
									<tr><td colspan="3"><?php esc_html_e( 'No broken 404 paths recorded yet.', 'eosite-careledger-reports' ); ?></td></tr>
								<?php else : ?>
									<?php foreach ( $hits as $h ) : ?>
										<tr>
											<td><code><?php echo esc_html( (string) $h['path'] ); ?></code></td>
											<td><strong><?php echo absint( $h['hits'] ); ?></strong></td>
											<td><?php echo esc_html( (string) $h['last_ts'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</section>

			<section class="eosite-cled-tab-pane" data-pane="debuglog">
				<div class="eosite-cled-panel">
					<div class="eosite-cled-panel-head"><h2><?php esc_html_e( 'WP_CONTENT_DIR / debug.log Tail (Last 35 Lines)', 'eosite-careledger-reports' ); ?></h2></div>
					<?php if ( empty( $dbg_lines ) ) : ?>
						<p class="eosite-cled-muted"><?php esc_html_e( 'Clean — no debug.log file or PHP log entries detected.', 'eosite-careledger-reports' ); ?></p>
					<?php else : ?>
						<pre class="eosite-cled-code-pre"><?php echo esc_html( implode( "\n", $dbg_lines ) ); ?></pre>
					<?php endif; ?>
				</div>
			</section>

			<div class="eosite-cled-toast eosite-cled-no-print" id="eosite-cled-toast" role="status" aria-live="polite"></div>
		</div>
		<?php
	}
}
