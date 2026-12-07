<?php
/**
 * Plugin Name:       CareLedger
 * Plugin URI:        https://eosite.com/open-source/
 * Description:       B2B agency & maintenance suite with zero frontend weight: global Cmd+K / Ctrl+K Spotlight command palette in wp-admin with keyboard navigation, automated Core/Plugin/Theme update audit ledger, lightweight 404 broken-URL monitor with 1-click Apache/Nginx 301 redirect export, and white-label Client PDF Maintenance Reports.
 * Version:           2.3.1
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Abdullah Al Shoyeb
 * Author URI:        https://eosite.com/about/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       careledger
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EOSITE_ACR_VERSION', '2.3.1' );
define( 'CLEDGER_URL', plugin_dir_url( __FILE__ ) );
define( 'EOSITE_ACR_OPT_UPDATES', 'eosite_acr_update_ledger' );
define( 'EOSITE_ACR_OPT_404S', 'eosite_acr_404_ring' );
define( 'EOSITE_ACR_OPT_BRAND', 'eosite_acr_agency_brand' );

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	static function ( $links ) {
		array_unshift(
			$links,
			sprintf(
				'<a href="%s">%s</a>',
				esc_url( admin_url( 'tools.php?page=eosite-agency-reporter' ) ),
				esc_html__( 'CareLedger Studio', 'careledger' )
			)
		);
		return $links;
	}
);

/**
 * Record every WordPress core, plugin, and theme update automatically into a bounded ledger.
 */
add_action(
	'upgrader_process_complete',
	static function ( $upgrader, $options ) {
		if ( ! is_array( $options ) || empty( $options['type'] ) ) {
			return;
		}
		$ledger = get_option( EOSITE_ACR_OPT_UPDATES, array() );
		if ( ! is_array( $ledger ) ) {
			$ledger = array();
		}
		$user    = wp_get_current_user();
		$actor   = ( $user && $user->exists() ) ? $user->user_login : 'system-cron';
		$summary = sanitize_text_field( (string) ( $options['type'] ?? 'component' ) . ' ' . ( $options['action'] ?? 'update' ) );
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
				'actor'   => sanitize_user( (string) $actor ),
				'summary' => substr( $summary, 0, 220 ),
			)
		);
		update_option( EOSITE_ACR_OPT_UPDATES, array_slice( $ledger, 0, 80 ), false );
	},
	10,
	2
);

/**
 * Record frontend 404s passively into a bounded 80-entry hit table (skipping bot probe noise).
 */
add_action(
	'template_redirect',
	static function () {
		if ( ! is_404() || is_admin() ) {
			return;
		}
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		if ( '' === $uri || preg_match( '/\.(map|env|php)$/i', $uri ) ) {
			return;
		}
		$log = get_option( EOSITE_ACR_OPT_404S, array() );
		if ( ! is_array( $log ) ) {
			$log = array();
		}
		$key = md5( $uri );
		if ( isset( $log[ $key ] ) ) {
			$log[ $key ]['hits']    = (int) $log[ $key ]['hits'] + 1;
			$log[ $key ]['last_ts'] = gmdate( 'Y-m-d H:i' ) . ' UTC';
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
		update_option( EOSITE_ACR_OPT_404S, $log, false );
	}
);

/**
 * Enqueue Spotlight Cmd+K globally inside wp-admin + Studio UI on CareLedger screen.
 *
 * @param string $hook Current admin screen suffix.
 */
add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		if ( current_user_can( 'edit_posts' ) ) {
			wp_enqueue_style( 'cledger-cmdk', CLEDGER_URL . 'assets/cmdk.css', array(), EOSITE_ACR_VERSION );
			wp_enqueue_script( 'cledger-cmdk', CLEDGER_URL . 'assets/cmdk.js', array(), EOSITE_ACR_VERSION, true );

			$cmds = array(
				array( 'cat' => 'Core', 'label' => __( 'Dashboard Home', 'careledger' ), 'url' => admin_url( 'index.php' ) ),
				array( 'cat' => 'Content', 'label' => __( 'All Pages', 'careledger' ), 'url' => admin_url( 'edit.php?post_type=page' ) ),
				array( 'cat' => 'Content', 'label' => __( 'All Posts', 'careledger' ), 'url' => admin_url( 'edit.php' ) ),
				array( 'cat' => 'Content', 'label' => __( 'Add New Post', 'careledger' ), 'url' => admin_url( 'post-new.php' ) ),
				array( 'cat' => 'Media', 'label' => __( 'Media Library', 'careledger' ), 'url' => admin_url( 'upload.php' ) ),
				array( 'cat' => 'System', 'label' => __( 'Plugins Manager', 'careledger' ), 'url' => admin_url( 'plugins.php' ) ),
				array( 'cat' => 'System', 'label' => __( 'Themes', 'careledger' ), 'url' => admin_url( 'themes.php' ) ),
				array( 'cat' => 'System', 'label' => __( 'Users', 'careledger' ), 'url' => admin_url( 'users.php' ) ),
				array( 'cat' => 'System', 'label' => __( 'Site Health', 'careledger' ), 'url' => admin_url( 'site-health.php' ) ),
				array( 'cat' => 'Settings', 'label' => __( 'Permalinks Settings', 'careledger' ), 'url' => admin_url( 'options-permalink.php' ) ),
				array( 'cat' => 'Agency', 'label' => __( 'CareLedger Reports & 404s', 'careledger' ), 'url' => admin_url( 'tools.php?page=eosite-agency-reporter' ) ),
			);
			if ( class_exists( 'WooCommerce' ) ) {
				$cmds[] = array( 'cat' => 'Woo', 'label' => __( 'WooCommerce Orders', 'careledger' ), 'url' => admin_url( 'admin.php?page=wc-orders' ) );
				$cmds[] = array( 'cat' => 'Woo', 'label' => __( 'WooCommerce Products', 'careledger' ), 'url' => admin_url( 'edit.php?post_type=product' ) );
				$cmds[] = array( 'cat' => 'Woo', 'label' => __( 'WooCommerce Settings', 'careledger' ), 'url' => admin_url( 'admin.php?page=wc-settings' ) );
			}
			wp_localize_script(
				'cledger-cmdk',
				'CLEDGER_CMDK',
				array(
					'cmds'        => $cmds,
					'placeholder' => __( 'Jump to any WP-Admin screen, WooCommerce or Tools (Up/Down + Enter)...', 'careledger' ),
				)
			);
		}

		if ( 'tools_page_eosite-agency-reporter' === $hook ) {
			wp_enqueue_style( 'cledger-admin', CLEDGER_URL . 'assets/admin.css', array(), EOSITE_ACR_VERSION );
			wp_enqueue_script( 'cledger-admin', CLEDGER_URL . 'assets/admin.js', array(), EOSITE_ACR_VERSION, true );
			wp_localize_script(
				'cledger-admin',
				'CLEDGER_DATA',
				array(
					'copied' => __( '301 Redirect rules copied cleanly!', 'careledger' ),
				)
			);
		}
	}
);

add_action(
	'admin_menu',
	static function () {
		add_management_page(
			__( 'CareLedger Studio', 'careledger' ),
			__( 'CareLedger', 'careledger' ),
			'manage_options',
			'eosite-agency-reporter',
			'eosite_acr_render_admin_page'
		);
	}
);

/**
 * Render Tools -> CareLedger Studio.
 */
function eosite_acr_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$notice_msg = '';
	if ( isset( $_POST['eosite_acr_save_brand'] ) && check_admin_referer( 'eosite_acr_brand_nonce' ) ) {
		update_option(
			EOSITE_ACR_OPT_BRAND,
			array(
				'agency_name'  => isset( $_POST['agency_name'] ) ? sanitize_text_field( wp_unslash( $_POST['agency_name'] ) ) : get_bloginfo( 'name' ),
				'client_name'  => isset( $_POST['client_name'] ) ? sanitize_text_field( wp_unslash( $_POST['client_name'] ) ) : get_bloginfo( 'name' ),
				'accent_color' => isset( $_POST['accent_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['accent_color'] ) ) : '#4f46e5',
				'exec_note'    => isset( $_POST['exec_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['exec_note'] ) ) : '',
			),
			false
		);
		$notice_msg = __( 'White-label agency profile saved.', 'careledger' );
	}
	if ( isset( $_POST['eosite_acr_clear_404'] ) && check_admin_referer( 'eosite_acr_404_nonce' ) ) {
		update_option( EOSITE_ACR_OPT_404S, array(), false );
		$notice_msg = __( '404 broken URL log cleared.', 'careledger' );
	}

	$brand = get_option(
		EOSITE_ACR_OPT_BRAND,
		array(
			'agency_name'  => __( 'Your Digital Agency', 'careledger' ),
			'client_name'  => get_bloginfo( 'name' ),
			'accent_color' => '#4f46e5',
			'exec_note'    => __( 'All core packages, security patches, and uptime telemetry verified cleanly for the current billing cycle.', 'careledger' ),
		)
	);
	$accent  = ! empty( $brand['accent_color'] ) ? (string) $brand['accent_color'] : '#4f46e5';
	$ledger  = get_option( EOSITE_ACR_OPT_UPDATES, array() );
	$hits    = get_option( EOSITE_ACR_OPT_404S, array() );
	if ( ! is_array( $ledger ) ) {
		$ledger = array();
	}
	if ( ! is_array( $hits ) ) {
		$hits = array();
	}
	$plugins = function_exists( 'get_plugins' ) ? get_plugins() : array();
	$active  = (array) get_option( 'active_plugins', array() );

	$ht_rules    = array( '# CareLedger 301 Redirects Export' );
	$nginx_rules = array( '# CareLedger Nginx Redirects Export' );
	foreach ( array_slice( $hits, 0, 20 ) as $h ) {
		$p             = (string) ( $h['path'] ?? '' );
		$ht_rules[]    = 'Redirect 301 ' . $p . ' ' . home_url( '/' );
		$nginx_rules[] = 'location = ' . $p . ' { return 301 /; }';
	}
	$client_summary = sprintf(
		"CareLedger Maintenance Summary (%s — %s)\nWP Core: %s | PHP: %s | Active Plugins: %d/%d | Updates Logged: %d | Open 404s: %d\nNote: %s",
		gmdate( 'M Y' ),
		home_url( '/' ),
		get_bloginfo( 'version' ),
		PHP_VERSION,
		count( $active ),
		count( $plugins ),
		count( $ledger ),
		count( $hits ),
		(string) ( $brand['exec_note'] ?? '' )
	);
	?>
	<div class="wrap cl-studio">
		<div class="cl-toast <?php echo '' !== $notice_msg ? 'is-visible' : ''; ?>" id="cl-toast" role="status"><?php echo esc_html( $notice_msg ); ?></div>

		<div class="cl-hero">
			<div>
				<div class="cl-kicker">
					<span class="cl-dot"></span>
					<?php esc_html_e( 'CMD+K SPOTLIGHT, 404 MONITOR & CLIENT REPORTS', 'careledger' ); ?>
					<span class="cl-ver">v<?php echo esc_html( EOSITE_ACR_VERSION ); ?></span>
				</div>
				<h1><?php esc_html_e( 'CareLedger Agency Studio', 'careledger' ); ?></h1>
				<p><?php esc_html_e( 'Press Ctrl+K / Cmd+K anywhere in wp-admin for instant navigation, export Apache/Nginx 301 redirects from 404s, and print white-label Client Maintenance PDF Reports.', 'careledger' ); ?></p>
			</div>
			<div class="cl-hero-actions">
				<button type="button" class="cl-btn cl-btn-ghost cl-copy-rules" data-rules="<?php echo esc_attr( $client_summary ); ?>"><?php esc_html_e( 'Copy Client Summary', 'careledger' ); ?></button>
				<button type="button" id="cl-open-cmdk" class="cl-btn cl-btn-ghost"><?php esc_html_e( 'Launch Cmd+K Spotlight', 'careledger' ); ?></button>
				<button type="button" id="cl-print-btn" class="cl-btn cl-btn-primary"><?php esc_html_e( 'Print / Save PDF Report', 'careledger' ); ?></button>
			</div>
		</div>

		<div class="cl-kpi-grid">
			<div class="cl-card">
				<div class="cl-kpi-lbl"><?php esc_html_e( 'Updates Recorded', 'careledger' ); ?></div>
				<div class="cl-kpi-val"><?php echo esc_html( (string) count( $ledger ) ); ?></div>
				<div class="cl-kpi-sub"><?php esc_html_e( 'Core, plugins & themes audit trail', 'careledger' ); ?></div>
			</div>
			<div class="cl-card">
				<div class="cl-kpi-lbl"><?php esc_html_e( 'Active Plugins', 'careledger' ); ?></div>
				<div class="cl-kpi-val"><?php echo esc_html( (string) count( $active ) ); ?> <span>/ <?php echo esc_html( (string) count( $plugins ) ); ?></span></div>
				<div class="cl-kpi-sub"><?php esc_html_e( 'Installed environment inventory', 'careledger' ); ?></div>
			</div>
			<div class="cl-card">
				<div class="cl-kpi-lbl"><?php esc_html_e( '404 Paths Captured', 'careledger' ); ?></div>
				<div class="cl-kpi-val"><?php echo esc_html( (string) count( $hits ) ); ?></div>
				<div class="cl-kpi-sub"><?php esc_html_e( 'Ready for 301 redirect cleanup', 'careledger' ); ?></div>
			</div>
			<div class="cl-card">
				<div class="cl-kpi-lbl"><?php esc_html_e( 'Runtime Stack', 'careledger' ); ?></div>
				<div class="cl-kpi-val">WP <?php echo esc_html( get_bloginfo( 'version' ) ); ?></div>
				<div class="cl-kpi-sub">PHP <?php echo esc_html( PHP_VERSION ); ?> &bull; <?php echo is_ssl() ? 'HTTPS' : 'HTTP'; ?></div>
			</div>
		</div>

		<div class="cl-tabs">
			<button type="button" class="cl-tab is-active" data-tab="report"><?php esc_html_e( 'Client PDF Report & Branding', 'careledger' ); ?></button>
			<button type="button" class="cl-tab" data-tab="redirects"><?php esc_html_e( '404 Monitor & 301 Rules', 'careledger' ); ?> (<?php echo esc_html( (string) count( $hits ) ); ?>)</button>
			<button type="button" class="cl-tab" data-tab="debuglog"><?php esc_html_e( 'PHP Debug Log Tail', 'careledger' ); ?></button>
		</div>

		<div class="cl-tab-pane is-active" data-pane="report">
			<div class="cl-panel cl-no-print">
				<h2><?php esc_html_e( 'White-Label Customization', 'careledger' ); ?></h2>
				<form method="post" action="" class="cl-brand-form">
					<?php wp_nonce_field( 'eosite_acr_brand_nonce' ); ?>
					<input type="text" name="agency_name" value="<?php echo esc_attr( (string) ( $brand['agency_name'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Agency Name', 'careledger' ); ?>">
					<input type="text" name="client_name" value="<?php echo esc_attr( (string) ( $brand['client_name'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Client Name', 'careledger' ); ?>">
					<input type="color" name="accent_color" value="<?php echo esc_attr( $accent ); ?>" title="<?php esc_attr_e( 'Brand Accent Color', 'careledger' ); ?>">
					<input type="text" name="exec_note" class="large-text" value="<?php echo esc_attr( (string) ( $brand['exec_note'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Monthly Executive Note...', 'careledger' ); ?>">
					<button type="submit" name="eosite_acr_save_brand" class="cl-btn cl-btn-primary"><?php esc_html_e( 'Update Preview', 'careledger' ); ?></button>
				</form>
			</div>

			<div class="cl-report-sheet" style="border-top: 6px solid <?php echo esc_attr( $accent ); ?>;">
				<div class="cl-sheet-head">
					<div>
						<div class="cl-sheet-kicker" style="color:<?php echo esc_attr( $accent ); ?>;"><?php echo esc_html( (string) ( $brand['agency_name'] ?? '' ) ); ?></div>
						<h2><?php esc_html_e( 'Monthly WordPress Maintenance & Health Report', 'careledger' ); ?></h2>
					</div>
					<div class="cl-sheet-meta">
						<strong><?php echo esc_html( (string) ( $brand['client_name'] ?? '' ) ); ?></strong><br>
						<span><?php echo esc_html( gmdate( 'F Y' ) ); ?> &bull; <?php echo esc_html( home_url( '/' ) ); ?></span>
					</div>
				</div>
				<p class="cl-sheet-note"><?php echo esc_html( (string) ( $brand['exec_note'] ?? '' ) ); ?></p>
				<div class="cl-sheet-stats">
					<div><span>PHP Version</span><strong><?php echo esc_html( PHP_VERSION ); ?></strong></div>
					<div><span>WordPress Core</span><strong><?php echo esc_html( get_bloginfo( 'version' ) ); ?></strong></div>
					<div><span>Active Plugins</span><strong><?php echo esc_html( count( $active ) . ' / ' . count( $plugins ) ); ?></strong></div>
					<div><span>SSL / HTTPS</span><strong><?php echo is_ssl() ? 'Verified Active' : 'Check Config'; ?></strong></div>
				</div>
				<h3><?php esc_html_e( 'Update Audit Ledger', 'careledger' ); ?></h3>
				<?php if ( empty( $ledger ) ) : ?>
					<p><?php esc_html_e( 'All core, plugin, and theme updates will appear here chronologically.', 'careledger' ); ?></p>
				<?php else : ?>
					<table class="cl-table">
						<thead><tr><th><?php esc_html_e( 'Date (UTC)', 'careledger' ); ?></th><th><?php esc_html_e( 'Component', 'careledger' ); ?></th><th><?php esc_html_e( 'Actor', 'careledger' ); ?></th></tr></thead>
						<tbody>
							<?php foreach ( array_slice( $ledger, 0, 20 ) as $u ) : ?>
								<tr>
									<td><code><?php echo esc_html( (string) ( $u['ts'] ?? '' ) ); ?></code></td>
									<td><?php echo esc_html( (string) ( $u['summary'] ?? '' ) ); ?></td>
									<td><?php echo esc_html( (string) ( $u['actor'] ?? '' ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>

		<div class="cl-tab-pane" data-pane="redirects">
			<div class="cl-panel">
				<div class="cl-panel-head">
					<h2><?php esc_html_e( '404 Broken URL Monitor & 301 Exporter', 'careledger' ); ?></h2>
					<div class="cl-hero-actions">
						<button type="button" class="cl-btn-sm cl-copy-rules" data-rules="<?php echo esc_attr( implode( "\n", $ht_rules ) ); ?>"><?php esc_html_e( 'Copy .htaccess 301s', 'careledger' ); ?></button>
						<button type="button" class="cl-btn-sm cl-copy-rules" data-rules="<?php echo esc_attr( implode( "\n", $nginx_rules ) ); ?>"><?php esc_html_e( 'Copy Nginx 301s', 'careledger' ); ?></button>
						<form method="post" action="" style="display:inline;">
							<?php wp_nonce_field( 'eosite_acr_404_nonce' ); ?>
							<button type="submit" name="eosite_acr_clear_404" class="cl-btn-sm cl-btn-danger"><?php esc_html_e( 'Clear Log', 'careledger' ); ?></button>
						</form>
					</div>
				</div>
				<table class="cl-table">
					<thead><tr><th><?php esc_html_e( 'Missing Path', 'careledger' ); ?></th><th><?php esc_html_e( 'Hits', 'careledger' ); ?></th><th><?php esc_html_e( 'Last Seen', 'careledger' ); ?></th></tr></thead>
					<tbody>
						<?php if ( empty( $hits ) ) : ?>
							<tr><td colspan="3"><?php esc_html_e( 'No 404 paths captured yet.', 'careledger' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $hits as $h ) : ?>
								<tr><td><code><?php echo esc_html( (string) $h['path'] ); ?></code></td><td><strong><?php echo esc_html( (string) $h['hits'] ); ?></strong></td><td><?php echo esc_html( (string) $h['last_ts'] ); ?></td></tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="cl-tab-pane" data-pane="debuglog">
			<div class="cl-panel">
				<h2><?php esc_html_e( 'WP_CONTENT_DIR / debug.log Tail (Last 25 Lines)', 'careledger' ); ?></h2>
				<?php
				$dbg_file  = trailingslashit( WP_CONTENT_DIR ) . 'debug.log';
				$dbg_lines = false;
				if ( file_exists( $dbg_file ) && is_readable( $dbg_file ) ) {
					$dbg_size = (int) @filesize( $dbg_file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
					$fh       = @fopen( $dbg_file, 'rb' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen, WordPress.PHP.NoSilencedErrors.Discouraged
					if ( $fh ) {
						$chunk_len = 65536;
						if ( $dbg_size > $chunk_len ) {
							fseek( $fh, $dbg_size - $chunk_len );
						}
						$tail_raw = (string) fread( $fh, $chunk_len ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread
						fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
						$dbg_lines = array_values( array_filter( explode( "\n", str_replace( "\r\n", "\n", $tail_raw ) ), static function ( $l ) { return '' !== trim( $l ); } ) );
					}
				}
				if ( ! is_array( $dbg_lines ) || empty( $dbg_lines ) ) :
					?>
					<p><?php esc_html_e( 'Clean — no debug.log entries present.', 'careledger' ); ?></p>
				<?php else : ?>
					<pre style="background:#0b1120;color:#fca5a5;padding:14px;border-radius:8px;overflow:auto;max-height:380px;font-size:12px;"><?php echo esc_html( implode( "\n", array_slice( $dbg_lines, -25 ) ) ); ?></pre>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}
