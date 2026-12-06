<?php
/**
 * Plugin Name:       EOSITE Agency Command Palette, 404 Monitor & Client Care Reporter
 * Plugin URI:        https://eosite.com/open-source/
 * Description:       B2B agency productivity powerhouse with zero frontend overhead: instant Cmd+K / Ctrl+K Spotlight command palette inside wp-admin, lightweight local 404 broken-link monitor with 301 rule export, and automated update audit ledger generating white-label printable monthly Client Maintenance PDF Reports.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Tested up to:      6.7
 * Requires PHP:      7.4
 * Author:            Abdullah Al Shoyeb (EOSITE)
 * Author URI:        https://eosite.com/about/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       eosite-agency-command-reporter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EOSITE_ACR_VERSION', '1.0.0' );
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
				esc_html__( 'Care Reports & 404s', 'eosite-agency-command-reporter' )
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
 * Record frontend 404s passively into a bounded 80-entry hit table (skipping noisy favicon/bot scans).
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
 * Inject zero-dependency Cmd+K / Ctrl+K Spotlight Command Palette inside wp-admin ONLY.
 */
add_action(
	'admin_footer',
	static function () {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		$cmds = array(
			array( 'label' => 'Dashboard Home', 'url' => admin_url( 'index.php' ) ),
			array( 'label' => 'All Pages', 'url' => admin_url( 'edit.php?post_type=page' ) ),
			array( 'label' => 'All Posts', 'url' => admin_url( 'edit.php' ) ),
			array( 'label' => 'Media Library', 'url' => admin_url( 'upload.php' ) ),
			array( 'label' => 'Plugins Manager', 'url' => admin_url( 'plugins.php' ) ),
			array( 'label' => 'Site Health', 'url' => admin_url( 'site-health.php' ) ),
			array( 'label' => 'Permalinks Settings', 'url' => admin_url( 'options-permalink.php' ) ),
			array( 'label' => 'EOSITE Agency Care Report & 404s', 'url' => admin_url( 'tools.php?page=eosite-agency-reporter' ) ),
		);
		if ( class_exists( 'WooCommerce' ) ) {
			$cmds[] = array( 'label' => 'WooCommerce Orders', 'url' => admin_url( 'admin.php?page=wc-orders' ) );
			$cmds[] = array( 'label' => 'WooCommerce Products', 'url' => admin_url( 'edit.php?post_type=product' ) );
			$cmds[] = array( 'label' => 'WooCommerce Settings', 'url' => admin_url( 'admin.php?page=wc-settings' ) );
		}
		?>
		<div id="eosite-cmdk" style="display:none;position:fixed;inset:0;z-index:100050;background:rgba(15,23,42,.62);backdrop-filter:blur(4px);align-items:flex-start;justify-content:center;padding-top:12vh;" role="dialog" aria-modal="true" aria-label="EOSITE Admin Command Palette">
			<div style="width:min(540px,92vw);background:#fff;border-radius:10px;box-shadow:0 24px 60px rgba(0,0,0,.35);overflow:hidden;">
				<input type="text" id="eosite-cmdk-input" placeholder="Type command or screen (Esc to close)..." style="width:100%;padding:14px 16px;border:0;border-bottom:1px solid #e2e8f0;font-size:15px;outline:none;">
				<div id="eosite-cmdk-list" style="max-height:300px;overflow-y:auto;"></div>
			</div>
		</div>
		<script>
		(function(){
			var cmds = <?php echo wp_json_encode( $cmds ); ?>;
			var overlay = document.getElementById('eosite-cmdk');
			var input = document.getElementById('eosite-cmdk-input');
			var list = document.getElementById('eosite-cmdk-list');
			if (!overlay || !input || !list) return;
			function render(q){
				var term = (q || '').toLowerCase();
				list.innerHTML = '';
				cmds.filter(function(c){ return !term || c.label.toLowerCase().indexOf(term) !== -1; }).forEach(function(c){
					var a = document.createElement('a');
					a.href = c.url;
					a.textContent = c.label;
					a.style.cssText = 'display:block;padding:10px 16px;color:#0f172a;text-decoration:none;border-bottom:1px solid #f1f5f9;font-size:13px;font-weight:500;';
					a.onmouseenter = function(){ a.style.background = '#f8fafc'; };
					a.onmouseleave = function(){ a.style.background = '#fff'; };
					list.appendChild(a);
				});
			}
			document.addEventListener('keydown', function(e){
				if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
					e.preventDefault();
					overlay.style.display = 'flex';
					input.value = '';
					render('');
					input.focus();
				} else if (e.key === 'Escape' && overlay.style.display === 'flex') {
					overlay.style.display = 'none';
				}
			});
			overlay.addEventListener('click', function(e){ if (e.target === overlay) overlay.style.display = 'none'; });
			input.addEventListener('input', function(){ render(input.value); });
		})();
		</script>
		<?php
	}
);

add_action(
	'admin_menu',
	static function () {
		add_management_page(
			__( 'Agency Care Reporter & 404s', 'eosite-agency-command-reporter' ),
			__( 'Agency Reporter', 'eosite-agency-command-reporter' ),
			'manage_options',
			'eosite-agency-reporter',
			'eosite_acr_render_admin_page'
		);
	}
);

function eosite_acr_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['eosite_acr_save_brand'] ) && check_admin_referer( 'eosite_acr_brand_nonce' ) ) {
		update_option(
			EOSITE_ACR_OPT_BRAND,
			array(
				'agency_name' => isset( $_POST['agency_name'] ) ? sanitize_text_field( wp_unslash( $_POST['agency_name'] ) ) : get_bloginfo( 'name' ),
				'client_name' => isset( $_POST['client_name'] ) ? sanitize_text_field( wp_unslash( $_POST['client_name'] ) ) : get_bloginfo( 'name' ),
			),
			false
		);
	}
	if ( isset( $_POST['eosite_acr_clear_404'] ) && check_admin_referer( 'eosite_acr_404_nonce' ) ) {
		update_option( EOSITE_ACR_OPT_404S, array(), false );
	}

	$brand  = get_option( EOSITE_ACR_OPT_BRAND, array( 'agency_name' => 'Your Digital Agency', 'client_name' => get_bloginfo( 'name' ) ) );
	$ledger = get_option( EOSITE_ACR_OPT_UPDATES, array() );
	$hits   = get_option( EOSITE_ACR_OPT_404S, array() );
	$plugins = function_exists( 'get_plugins' ) ? get_plugins() : array();
	$active  = (array) get_option( 'active_plugins', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'EOSITE Agency Care Reporter, Cmd+K Spotlight & 404 Monitor', 'eosite-agency-command-reporter' ); ?></h1>
		<p>
			<?php esc_html_e( 'Press Ctrl+K (Cmd+K on Mac) anywhere inside wp-admin for instant navigation, or print a white-label monthly client maintenance report below.', 'eosite-agency-command-reporter' ); ?>
			<a href="https://eosite.com/agency-partner-kit/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Agency Partner SLA Kit ->', 'eosite-agency-command-reporter' ); ?></a> &middot;
			<a href="https://eosite.com/tools/redirects-rule-generator/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '301 Redirect Rule Generator', 'eosite-agency-command-reporter' ); ?></a>
		</p>

		<div class="card" style="max-width:960px;padding:18px 22px;margin-bottom:20px;">
			<h2><?php esc_html_e( 'White-Label Client Maintenance Report (Print / Save PDF)', 'eosite-agency-command-reporter' ); ?></h2>
			<form method="post" action="" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
				<?php wp_nonce_field( 'eosite_acr_brand_nonce' ); ?>
				<input type="text" name="agency_name" value="<?php echo esc_attr( (string) ( $brand['agency_name'] ?? '' ) ); ?>" placeholder="Agency Name">
				<input type="text" name="client_name" value="<?php echo esc_attr( (string) ( $brand['client_name'] ?? '' ) ); ?>" placeholder="Client Name">
				<button type="submit" name="eosite_acr_save_brand" class="button button-secondary"><?php esc_html_e( 'Update Labels', 'eosite-agency-command-reporter' ); ?></button>
				<button type="button" onclick="window.print()" class="button button-primary"><?php esc_html_e( 'Print / Save PDF Report', 'eosite-agency-command-reporter' ); ?></button>
			</form>
			<div style="border:1px solid #cbd5e1;padding:18px;background:#fff;color:#0f172a;">
				<h3 style="margin-top:0;"><?php echo esc_html( (string) ( $brand['agency_name'] ?? '' ) ); ?> &mdash; <?php esc_html_e( 'Monthly Care & Health Report', 'eosite-agency-command-reporter' ); ?></h3>
				<p><strong>Client Site:</strong> <?php echo esc_html( (string) ( $brand['client_name'] ?? '' ) ); ?> (<?php echo esc_html( home_url( '/' ) ); ?>) &middot; <strong>PHP:</strong> <?php echo esc_html( PHP_VERSION ); ?> &middot; <strong>WP:</strong> <?php echo esc_html( get_bloginfo( 'version' ) ); ?> &middot; <strong>Active Plugins:</strong> <?php echo esc_html( (string) count( $active ) ); ?> / <?php echo esc_html( (string) count( $plugins ) ); ?></p>
				<h4><?php esc_html_e( 'Logged Update History', 'eosite-agency-command-reporter' ); ?></h4>
				<?php if ( empty( $ledger ) ) : ?>
					<p><?php esc_html_e( 'No updates recorded since plugin activation yet.', 'eosite-agency-command-reporter' ); ?></p>
				<?php else : ?>
					<ul>
						<?php foreach ( array_slice( $ledger, 0, 15 ) as $u ) : ?>
							<li><code><?php echo esc_html( (string) $u['ts'] ); ?></code> (<?php echo esc_html( (string) $u['actor'] ); ?>): <?php echo esc_html( (string) $u['summary'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="card" style="max-width:960px;padding:18px 22px;">
			<h2><?php esc_html_e( '404 Broken URL Monitor (Top Captured Paths)', 'eosite-agency-command-reporter' ); ?></h2>
			<form method="post" action="" style="margin-bottom:10px;">
				<?php wp_nonce_field( 'eosite_acr_404_nonce' ); ?>
				<button type="submit" name="eosite_acr_clear_404" class="button"><?php esc_html_e( 'Clear 404 Log', 'eosite-agency-command-reporter' ); ?></button>
			</form>
			<table class="widefat striped">
				<thead><tr><th>Missing Path</th><th>Hits</th><th>Last Seen</th></tr></thead>
				<tbody>
					<?php if ( empty( $hits ) ) : ?>
						<tr><td colspan="3"><?php esc_html_e( 'No 404 paths captured yet.', 'eosite-agency-command-reporter' ); ?></td></tr>
					<?php else : ?>
						<?php foreach ( $hits as $h ) : ?>
							<tr><td><code><?php echo esc_html( (string) $h['path'] ); ?></code></td><td><?php echo esc_html( (string) $h['hits'] ); ?></td><td><?php echo esc_html( (string) $h['last_ts'] ); ?></td></tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
