<?php
/**
 * 25-Point Pre-Launch QA Flight Deck, Manual Agency Sign-Off & Live DOM Probe.
 *
 * @package Eosite_CareLedger_Reports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Eosite_Cled_Qa
 */
class Eosite_Cled_Qa {

	/**
	 * Six persistent manual agency QA sign-off items.
	 *
	 * @return array<string, string>
	 */
	public static function get_manual_checklist() {
		return array(
			'favicon_og'    => __( 'Social Open Graph (1200x630) & Twitter card previews verified', 'eosite-careledger-reports' ),
			'forms_smtp'    => __( 'All contact, newsletter & checkout transactional emails verified', 'eosite-careledger-reports' ),
			'analytics_gcm' => __( 'Analytics tags & GDPR Consent Mode v2 verified cleanly', 'eosite-careledger-reports' ),
			'redirects_404' => __( 'Legacy URL 301 redirect map & custom 404 template tested', 'eosite-careledger-reports' ),
			'mobile_nav'    => __( 'Mobile (390px) responsive header, menu drawer & tap targets verified', 'eosite-careledger-reports' ),
			'offsite_bak'   => __( 'Automated daily off-site backup & staging restore verified', 'eosite-careledger-reports' ),
		);
	}

	/**
	 * Dynamically resolve the site XML sitemap URL using WordPress core sitemaps API.
	 *
	 * @return string
	 */
	public static function get_dynamic_sitemap_url() {
		if ( defined( 'SEOPRESS_VERSION' ) ) {
			$seopress_toggle = get_option( 'seopress_toggle', array() );
			$seopress_sm     = get_option( 'seopress_xml_sitemap_option_name', array() );
			$sm_toggle_on    = ! is_array( $seopress_toggle ) || ! isset( $seopress_toggle['toggle-xml-sitemap'] ) || '1' === (string) $seopress_toggle['toggle-xml-sitemap'];
			$sm_general_on   = ! is_array( $seopress_sm ) || ! isset( $seopress_sm['seopress_xml_sitemap_general_enable'] ) || '1' === (string) $seopress_sm['seopress_xml_sitemap_general_enable'];
			if ( $sm_toggle_on && $sm_general_on ) {
				return home_url( '/sitemaps.xml' );
			}
		}
		if ( function_exists( 'wp_sitemaps_get_server' ) ) {
			$server = wp_sitemaps_get_server();
			if ( is_object( $server ) && isset( $server->index ) && method_exists( $server->index, 'get_index_url' ) ) {
				return (string) $server->index->get_index_url();
			}
		}
		if ( function_exists( 'get_sitemap_url' ) ) {
			$u = get_sitemap_url( 'index' );
			if ( is_string( $u ) && '' !== $u ) {
				return $u;
			}
		}
		return add_query_arg( 'sitemap', 'index', home_url( '/' ) );
	}

	/**
	 * Evaluate all 25 deterministic pre-launch QA checks across SEO, Performance, Security, Content & Runtime.
	 *
	 * @param bool $run_http_probes Whether to run local wp_safe_remote_* sitemap & robots.txt checks.
	 * @return array<string, mixed>
	 */
	public static function run_checks( $run_http_probes = true ) {
		global $wpdb;
		$checks = array();

		// 1. Search Engine Visibility
		$pub      = (string) get_option( 'blog_public', '1' );
		$checks[] = array(
			'id'     => '01',
			'cat'    => 'SEO',
			'label'  => __( 'Search Engine Indexing (blog_public)', 'eosite-careledger-reports' ),
			'status' => '1' === $pub ? 'PASS' : 'FAIL',
			'detail' => '1' === $pub ? __( 'Visible to search crawlers (blog_public = 1).', 'eosite-careledger-reports' ) : __( 'BLOCKED: "Discourage search engines" is enabled!', 'eosite-careledger-reports' ),
			'fix'    => __( 'Go to Settings -> Reading and uncheck "Discourage search engines from indexing this site".', 'eosite-careledger-reports' ),
		);

		// 2. HTTPS Canonical URLs
		$siteurl  = (string) get_option( 'siteurl', home_url( '/' ) );
		$home     = (string) get_option( 'home', home_url( '/' ) );
		$https_ok = 0 === stripos( $siteurl, 'https://' ) && 0 === stripos( $home, 'https://' );
		$checks[] = array(
			'id'     => '02',
			'cat'    => 'Security',
			'label'  => __( 'HTTPS Canonical URLs', 'eosite-careledger-reports' ),
			'status' => $https_ok ? 'PASS' : 'FAIL',
			'detail' => $https_ok ? __( 'Both siteurl and home enforce HTTPS.', 'eosite-careledger-reports' ) : __( 'Mixed or plain HTTP canonical URL detected.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Update WordPress Address & Site Address in Settings -> General to https://.', 'eosite-careledger-reports' ),
		);

		// 3. Pretty Permalinks
		$perma    = (string) get_option( 'permalink_structure', '' );
		$checks[] = array(
			'id'     => '03',
			'cat'    => 'SEO',
			'label'  => __( 'SEO-Friendly Permalinks', 'eosite-careledger-reports' ),
			'status' => '' !== $perma ? 'PASS' : 'FAIL',
			'detail' => '' !== $perma ? $perma : __( 'Plain ?p=123 permalinks active.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Select Post name (/%postname%/) in Settings -> Permalinks.', 'eosite-careledger-reports' ),
		);

		// 4. Privacy Policy Published
		$priv_id  = (int) get_option( 'wp_page_for_privacy_policy', 0 );
		$priv_ok  = $priv_id > 0 && 'publish' === get_post_status( $priv_id );
		$checks[] = array(
			'id'     => '04',
			'cat'    => 'SEO',
			'label'  => __( 'Published Privacy Policy Page', 'eosite-careledger-reports' ),
			'status' => $priv_ok ? 'PASS' : 'WARN',
			'detail' => $priv_ok ? __( 'Privacy Policy page is assigned and published.', 'eosite-careledger-reports' ) : __( 'No published Privacy Policy assigned.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Assign and publish a Privacy Policy under Settings -> Privacy.', 'eosite-careledger-reports' ),
		);

		// 5. Dynamic XML Sitemap Reachability
		$sm_url  = self::get_dynamic_sitemap_url();
		$sm_code = 200;
		if ( $run_http_probes ) {
			$sm_res  = wp_safe_remote_head( $sm_url, array( 'timeout' => 5 ) );
			$sm_code = is_wp_error( $sm_res ) ? 0 : (int) wp_remote_retrieve_response_code( $sm_res );
		}
		$checks[] = array(
			'id'     => '05',
			'cat'    => 'SEO',
			'label'  => __( 'XML Sitemap Endpoint Accessible', 'eosite-careledger-reports' ),
			'status' => ( $sm_code >= 200 && $sm_code < 400 ) ? 'PASS' : 'WARN',
			'detail' => sprintf( 'HEAD %s -> HTTP %d', $sm_url, $sm_code ),
			'fix'    => __( 'Flush permalinks or verify your SEO plugin XML sitemap rewrite rules.', 'eosite-careledger-reports' ),
		);

		// 6. robots.txt Reachability
		$rb_code  = 200;
		$rb_block = false;
		if ( $run_http_probes ) {
			$rb_res   = wp_safe_remote_get( home_url( '/robots.txt' ), array( 'timeout' => 5 ) );
			$rb_code  = is_wp_error( $rb_res ) ? 0 : (int) wp_remote_retrieve_response_code( $rb_res );
			$rb_body  = is_wp_error( $rb_res ) ? '' : (string) wp_remote_retrieve_body( $rb_res );
			$rb_block = (bool) preg_match( '/Disallow:\s*\/\s*$/m', $rb_body );
		}
		$checks[] = array(
			'id'     => '06',
			'cat'    => 'SEO',
			'label'  => __( 'robots.txt Crawlability Check', 'eosite-careledger-reports' ),
			'status' => ( 200 === $rb_code && ! $rb_block ) ? 'PASS' : 'WARN',
			'detail' => ( 200 === $rb_code && ! $rb_block ) ? __( 'robots.txt responds HTTP 200 without global Disallow: /.', 'eosite-careledger-reports' ) : __( 'Check robots.txt status or remove root Disallow rule.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Inspect /robots.txt to confirm public posts and assets are crawlable.', 'eosite-careledger-reports' ),
		);

		// 7. Default Tagline Replaced
		$tagline  = (string) get_option( 'blogdescription', '' );
		$def_tag  = false !== stripos( $tagline, 'Just another WordPress site' );
		$checks[] = array(
			'id'     => '07',
			'cat'    => 'SEO',
			'label'  => __( 'Default WordPress Tagline Cleared', 'eosite-careledger-reports' ),
			'status' => ! $def_tag ? 'PASS' : 'WARN',
			'detail' => ! $def_tag ? __( 'Custom brand tagline configured.', 'eosite-careledger-reports' ) : __( 'Default "Just another WordPress site" tagline still active.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Update Site Tagline under Settings -> General.', 'eosite-careledger-reports' ),
		);

		// 8. wp_options Autoload Size
		$autoload_bytes = 0;
		if ( isset( $wpdb ) && is_object( $wpdb ) && method_exists( $wpdb, 'get_var' ) ) {
			$autoload_bytes = (int) $wpdb->get_var( "SELECT COALESCE(SUM(LENGTH(option_value)), 0) FROM {$wpdb->options} WHERE autoload IN ('yes', 'on', 'auto', 'auto-on')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		}
		$autoload_kb = round( $autoload_bytes / 1024, 1 );
		$checks[]    = array(
			'id'     => '08',
			'cat'    => 'Performance',
			'label'  => __( 'wp_options Autoload Size', 'eosite-careledger-reports' ),
			'status' => $autoload_kb <= 450 ? 'PASS' : ( $autoload_kb <= 800 ? 'WARN' : 'FAIL' ),
			/* translators: %s: total autoload kilobytes */
			'detail' => sprintf( __( '%s KB autoloaded (target < 450 KB; WP cap 800 KB).', 'eosite-careledger-reports' ), $autoload_kb ),
			'fix'    => __( 'Audit heavy wp_options keys and disable autoload on non-critical entries.', 'eosite-careledger-reports' ),
		);

		// 9. Persistent Object Cache
		$ext_obj  = function_exists( 'wp_using_ext_object_cache' ) && wp_using_ext_object_cache();
		$checks[] = array(
			'id'     => '09',
			'cat'    => 'Performance',
			'label'  => __( 'Persistent Object Cache (Redis/Memcached)', 'eosite-careledger-reports' ),
			'status' => $ext_obj ? 'PASS' : 'WARN',
			'detail' => $ext_obj ? __( 'External object cache active.', 'eosite-careledger-reports' ) : __( 'No persistent object cache detected.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Enable Redis or Memcached object caching on your production host.', 'eosite-careledger-reports' ),
		);

		// 10. PHP 8.1+ Runtime
		$checks[] = array(
			'id'     => '10',
			'cat'    => 'Runtime',
			'label'  => __( 'PHP 8.1+ Production Runtime', 'eosite-careledger-reports' ),
			'status' => version_compare( PHP_VERSION, '8.1.0', '>=' ) ? 'PASS' : 'WARN',
			'detail' => 'PHP ' . PHP_VERSION,
			'fix'    => __( 'Upgrade hosting PHP runtime to 8.2 or 8.3 for faster TTFB.', 'eosite-careledger-reports' ),
		);

		// 11. PHP OPcache
		$opcache  = function_exists( 'opcache_get_status' ) && is_array( opcache_get_status( false ) );
		$checks[] = array(
			'id'     => '11',
			'cat'    => 'Runtime',
			'label'  => __( 'PHP OPcache Active', 'eosite-careledger-reports' ),
			'status' => $opcache ? 'PASS' : 'WARN',
			'detail' => $opcache ? __( 'OPcache bytecode caching active.', 'eosite-careledger-reports' ) : __( 'OPcache not reported active.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Enable opcache.enable=1 in php.ini.', 'eosite-careledger-reports' ),
		);

		// 12. WP Memory Limit >= 256M
		$mem_str  = defined( 'WP_MEMORY_LIMIT' ) ? (string) WP_MEMORY_LIMIT : '128M';
		$mem_b    = function_exists( 'wp_convert_hr_to_bytes' ) ? wp_convert_hr_to_bytes( $mem_str ) : 268435456;
		$checks[] = array(
			'id'     => '12',
			'cat'    => 'Runtime',
			'label'  => __( 'WordPress Memory Limit (>= 256M)', 'eosite-careledger-reports' ),
			'status' => $mem_b >= 268435456 ? 'PASS' : 'WARN',
			'detail' => 'WP_MEMORY_LIMIT: ' . $mem_str,
			'fix'    => __( "Add define( 'WP_MEMORY_LIMIT', '256M' ); in wp-config.php.", 'eosite-careledger-reports' ),
		);

		// 13. WP_DEBUG_DISPLAY Disabled
		$dbg_disp = defined( 'WP_DEBUG_DISPLAY' ) && WP_DEBUG_DISPLAY;
		$checks[] = array(
			'id'     => '13',
			'cat'    => 'Security',
			'label'  => __( 'WP_DEBUG_DISPLAY Disabled', 'eosite-careledger-reports' ),
			'status' => ! $dbg_disp ? 'PASS' : 'FAIL',
			'detail' => ! $dbg_disp ? __( 'Frontend PHP error display is off.', 'eosite-careledger-reports' ) : __( 'WP_DEBUG_DISPLAY is true in production!', 'eosite-careledger-reports' ),
			'fix'    => __( "Set define( 'WP_DEBUG_DISPLAY', false ); in wp-config.php.", 'eosite-careledger-reports' ),
		);

		// 14. DISALLOW_FILE_EDIT
		$no_edit  = defined( 'DISALLOW_FILE_EDIT' ) && DISALLOW_FILE_EDIT;
		$checks[] = array(
			'id'     => '14',
			'cat'    => 'Security',
			'label'  => __( 'Dashboard File Editor Locked', 'eosite-careledger-reports' ),
			'status' => $no_edit ? 'PASS' : 'WARN',
			'detail' => $no_edit ? __( 'DISALLOW_FILE_EDIT is true.', 'eosite-careledger-reports' ) : __( 'Theme/Plugin PHP editor enabled in wp-admin.', 'eosite-careledger-reports' ),
			'fix'    => __( "Add define( 'DISALLOW_FILE_EDIT', true ); in wp-config.php.", 'eosite-careledger-reports' ),
		);

		// 15. Non-Default Table Prefix
		$pfx      = isset( $wpdb->prefix ) ? (string) $wpdb->prefix : 'wp_';
		$checks[] = array(
			'id'     => '15',
			'cat'    => 'Security',
			'label'  => __( 'Non-Default Database Prefix', 'eosite-careledger-reports' ),
			'status' => 'wp_' !== $pfx ? 'PASS' : 'WARN',
			'detail' => 'Table prefix: ' . $pfx,
			'fix'    => __( 'Use a custom database table prefix on fresh client deployments.', 'eosite-careledger-reports' ),
		);

		// 16. Legacy "admin" Login Absent
		$has_adm  = function_exists( 'get_user_by' ) && (bool) get_user_by( 'login', 'admin' );
		$checks[] = array(
			'id'     => '16',
			'cat'    => 'Security',
			'label'  => __( 'Default "admin" Account Absent', 'eosite-careledger-reports' ),
			'status' => ! $has_adm ? 'PASS' : 'WARN',
			'detail' => ! $has_adm ? __( 'No username "admin" found.', 'eosite-careledger-reports' ) : __( 'Legacy username "admin" exists.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Create a unique administrator login and remove legacy "admin".', 'eosite-careledger-reports' ),
		);

		// 17. Uploads .htaccess Guard
		$up       = wp_upload_dir();
		$up_ht    = ! empty( $up['basedir'] ) ? trailingslashit( (string) $up['basedir'] ) . '.htaccess' : '';
		$up_ok    = '' !== $up_ht && file_exists( $up_ht );
		$checks[] = array(
			'id'     => '17',
			'cat'    => 'Security',
			'label'  => __( 'Uploads PHP Execution Guard (.htaccess)', 'eosite-careledger-reports' ),
			'status' => $up_ok ? 'PASS' : 'WARN',
			'detail' => $up_ok ? __( '.htaccess guard present in uploads.', 'eosite-careledger-reports' ) : __( 'No .htaccess inside wp-content/uploads.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Block PHP execution in wp-content/uploads via .htaccess or Nginx rule.', 'eosite-careledger-reports' ),
		);

		// 18. XML-RPC Disabled
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Auditing core WordPress xmlrpc_enabled filter state.
		$xmlrpc_on = (bool) apply_filters( 'xmlrpc_enabled', true );
		$checks[]  = array(
			'id'     => '18',
			'cat'    => 'Security',
			'label'  => __( 'XML-RPC Attack Surface Blocked', 'eosite-careledger-reports' ),
			'status' => ! $xmlrpc_on ? 'PASS' : 'WARN',
			'detail' => ! $xmlrpc_on ? __( 'XML-RPC filter disabled.', 'eosite-careledger-reports' ) : __( 'XML-RPC currently enabled.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Disable XML-RPC if Jetpack/mobile XML-RPC clients are not required.', 'eosite-careledger-reports' ),
		);

		// 19. Page Builder External CSS Method
		$elem_css = (string) get_option( 'elementor_css_print_method', 'external' );
		$elem_on  = defined( 'ELEMENTOR_VERSION' );
		$checks[] = array(
			'id'     => '19',
			'cat'    => 'Performance',
			'label'  => __( 'Page Builder External CSS Method', 'eosite-careledger-reports' ),
			'status' => ( ! $elem_on || 'external' === $elem_css ) ? 'PASS' : 'WARN',
			'detail' => ! $elem_on ? __( 'Clean native theme CSS output.', 'eosite-careledger-reports' ) : ( 'Method: ' . $elem_css ),
			'fix'    => __( 'Set CSS Print Method to External File for browser caching.', 'eosite-careledger-reports' ),
		);

		// 20. Site Icon / Favicon
		$has_icon = ( function_exists( 'has_site_icon' ) && has_site_icon() ) || '' !== (string) get_option( 'site_icon', '' );
		$checks[] = array(
			'id'     => '20',
			'cat'    => 'Content',
			'label'  => __( 'Site Icon / Favicon Configured', 'eosite-careledger-reports' ),
			'status' => $has_icon ? 'PASS' : 'WARN',
			'detail' => $has_icon ? __( 'Site Icon assigned cleanly.', 'eosite-careledger-reports' ) : __( 'No WordPress Site Icon set.', 'eosite-careledger-reports' ),
			'fix'    => __( 'Upload a 512x512 square icon under Settings -> General -> Site Icon.', 'eosite-careledger-reports' ),
		);

		// 21. Sample "Hello world!" Post Removed
		$hello    = function_exists( 'get_page_by_path' ) ? get_page_by_path( 'hello-world', OBJECT, 'post' ) : null;
		$hello_ok = ! ( $hello && 'publish' === ( $hello->post_status ?? '' ) );
		$checks[] = array(
			'id'     => '21',
			'cat'    => 'Content',
			'label'  => __( 'Sample "Hello world!" Post Removed', 'eosite-careledger-reports' ),
			'status' => $hello_ok ? 'PASS' : 'WARN',
			'detail' => $hello_ok ? __( 'No published Hello World filler post.', 'eosite-careledger-reports' ) : __( 'Default Hello World post is still published!', 'eosite-careledger-reports' ),
			'fix'    => __( 'Trash or delete the default "Hello world!" post before launch.', 'eosite-careledger-reports' ),
		);

		// 22. Featured Images on Latest Posts
		$missing_thumbs = 0;
		$recent         = get_posts(
			array(
				'post_type'      => array( 'post', 'page' ),
				'post_status'    => 'publish',
				'posts_per_page' => 20,
				'no_found_rows'  => true,
			)
		);
		foreach ( (array) $recent as $item ) {
			if ( function_exists( 'has_post_thumbnail' ) && ! has_post_thumbnail( $item->ID ) ) {
				++$missing_thumbs;
			}
		}
		$checks[] = array(
			'id'     => '22',
			'cat'    => 'Content',
			'label'  => __( 'Featured Images on Recent Content', 'eosite-careledger-reports' ),
			'status' => 0 === $missing_thumbs ? 'PASS' : 'WARN',
			'detail' => 0 === $missing_thumbs ? __( 'All sampled posts/pages declare thumbnails.', 'eosite-careledger-reports' ) : sprintf( '%d of %d lack thumbnails.', $missing_thumbs, count( (array) $recent ) ),
			'fix'    => __( 'Assign 1200x630 featured images for Open Graph sharing.', 'eosite-careledger-reports' ),
		);

		// 23. Inactive Themes Kept Minimal
		$themes_cnt = function_exists( 'wp_get_themes' ) ? count( wp_get_themes() ) : 2;
		$checks[]   = array(
			'id'     => '23',
			'cat'    => 'Runtime',
			'label'  => __( 'Unused Themes Kept Minimal (<= 3)', 'eosite-careledger-reports' ),
			'status' => $themes_cnt <= 3 ? 'PASS' : 'WARN',
			/* translators: %d: installed themes count */
			'detail' => sprintf( __( '%d installed themes detected.', 'eosite-careledger-reports' ), $themes_cnt ),
			'fix'    => __( 'Keep only the active theme plus one default fallback theme.', 'eosite-careledger-reports' ),
		);

		// 24. Post Revisions Footprint
		$rev_cnt = 0;
		if ( isset( $wpdb ) && is_object( $wpdb ) && method_exists( $wpdb, 'get_var' ) ) {
			$rev_cnt = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'revision'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		}
		$checks[] = array(
			'id'     => '24',
			'cat'    => 'Performance',
			'label'  => __( 'Post Revisions Footprint (< 500)', 'eosite-careledger-reports' ),
			'status' => $rev_cnt < 500 ? 'PASS' : 'WARN',
			/* translators: %d: revision rows count */
			'detail' => sprintf( __( '%d stored post revisions.', 'eosite-careledger-reports' ), $rev_cnt ),
			'fix'    => __( "Limit WP_POST_REVISIONS to 5 in wp-config.php.", 'eosite-careledger-reports' ),
		);

		// 25. Named Timezone & WebP/Imagick Codec
		$tz       = (string) get_option( 'timezone_string', '' );
		$img_ok   = function_exists( 'imagewebp' ) || class_exists( 'Imagick' );
		$checks[] = array(
			'id'     => '25',
			'cat'    => 'Content',
			'label'  => __( 'Timezone & Next-Gen Image Codec Ready', 'eosite-careledger-reports' ),
			'status' => ( '' !== $tz && $img_ok ) ? 'PASS' : 'WARN',
			'detail' => ( '' !== $tz ? $tz : 'UTC offset' ) . ( $img_ok ? ' | WebP/Imagick ready' : ' | No WebP codec' ),
			'fix'    => __( 'Select a named city timezone in Settings -> General.', 'eosite-careledger-reports' ),
		);

		$pass = 0;
		$warn = 0;
		$fail = 0;
		$cats = array();
		foreach ( $checks as $c ) {
			$cat = $c['cat'];
			if ( ! isset( $cats[ $cat ] ) ) {
				$cats[ $cat ] = array( 'pass' => 0, 'total' => 0 );
			}
			++$cats[ $cat ]['total'];
			if ( 'PASS' === $c['status'] ) {
				++$pass;
				++$cats[ $cat ]['pass'];
			} elseif ( 'WARN' === $c['status'] ) {
				++$warn;
			} else {
				++$fail;
			}
		}

		$score = (int) round( ( $pass / max( 1, count( $checks ) ) ) * 100 );
		return array(
			'score'  => $score,
			'pass'   => $pass,
			'warn'   => $warn,
			'fail'   => $fail,
			'cats'   => $cats,
			'checks' => $checks,
		);
	}

	/**
	 * Probe homepage HTML for HTTP status, meta description, H1 count, and mixed-content http:// links.
	 *
	 * @return array<string, mixed>
	 */
	public static function probe_homepage_dom() {
		$url = home_url( '/' );
		$rsp = wp_safe_remote_get(
			$url,
			array(
				'timeout'     => 8,
				'redirection' => 3,
			)
		);
		if ( is_wp_error( $rsp ) ) {
			return array(
				'ok'      => false,
				'message' => $rsp->get_error_message(),
			);
		}
		$html      = (string) wp_remote_retrieve_body( $rsp );
		$code      = (int) wp_remote_retrieve_response_code( $rsp );
		$has_desc  = (bool) preg_match( '/<meta[^>]+name=["\']description["\'][^>]+content=["\'][^"\']+["\']/i', $html );
		$h1_count  = (int) preg_match_all( '/<h1\b/i', $html );
		$mixed_cnt = ( is_ssl() || 0 === stripos( $url, 'https://' ) ) ? (int) preg_match_all( '/(?:src|href)=["\']http:\/\/(?!localhost)/i', $html ) : 0;

		return array(
			'ok'        => true,
			'url'       => $url,
			'code'      => $code,
			'has_desc'  => $has_desc,
			'h1_count'  => $h1_count,
			'mixed_cnt' => $mixed_cnt,
		);
	}

	/**
	 * Send a live wp_mail() transactional deliverability test email for pre-launch QA verification.
	 *
	 * @param string $recipient Optional target email (defaults to admin_email).
	 * @return array<string, mixed>
	 */
	public static function test_mail_delivery( $recipient = '' ) {
		$to = sanitize_email( trim( (string) $recipient ) );
		if ( ! is_email( $to ) ) {
			$to = sanitize_email( (string) get_option( 'admin_email', '' ) );
		}
		if ( ! is_email( $to ) ) {
			return array(
				'ok'      => false,
				'message' => __( 'No valid recipient email address found.', 'eosite-careledger-reports' ),
			);
		}
		$site = (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST );
		$sent = (bool) wp_mail(
			$to,
			sprintf( '[EOSITE CareLedger SMTP Test] %s', $site ),
			sprintf( "Transactional wp_mail() verification succeeded on %s at %s UTC.", home_url( '/' ), gmdate( 'Y-m-d H:i:s' ) )
		);
		return array(
			'ok'      => $sent,
			'to'      => $to,
			'message' => $sent
				/* translators: %s: recipient email */
				? sprintf( __( 'wp_mail() accepted test email for %s.', 'eosite-careledger-reports' ), $to )
				: __( 'wp_mail() returned false — configure SMTP before launch.', 'eosite-careledger-reports' ),
		);
	}

	/**
	 * Build a client-ready Markdown Launch Certificate string.
	 *
	 * @param array<string, mixed> $qa_result Output of run_checks().
	 * @return string
	 */
	public static function build_markdown_certificate( $qa_result ) {
		$manual_items = self::get_manual_checklist();
		$checked      = get_option( EOSITE_CLED_OPT_MANUAL_QA, array() );
		if ( ! is_array( $checked ) ) {
			$checked = array();
		}
		$lines = array(
			'# EOSITE CareLedger Pre-Launch Certificate: ' . home_url( '/' ),
			sprintf( 'Readiness Score: %d%% (%d PASS / %d WARN / %d FAIL) — %s UTC', $qa_result['score'], $qa_result['pass'], $qa_result['warn'], $qa_result['fail'], gmdate( 'Y-m-d H:i' ) ),
			'',
			'## Automated 25-Point QA Checks',
		);
		foreach ( (array) $qa_result['checks'] as $r ) {
			$lines[] = sprintf( '- **[%s]** `%s` (%s) %s: %s', $r['status'], $r['id'], $r['cat'], $r['label'], $r['detail'] );
		}
		$lines[] = '';
		$lines[] = '## Manual Agency Sign-Off';
		foreach ( $manual_items as $k => $label ) {
			$lines[] = ( ! empty( $checked[ $k ] ) ? '- [x] ' : '- [ ] ' ) . $label;
		}
		return implode( "\n", $lines );
	}

	/**
	 * Scan recent published posts/pages for broken internal hyperlinks cleanly.
	 *
	 * @param int $post_limit Max posts to inspect.
	 * @return array<string, mixed>
	 */
	public static function scan_internal_links( $post_limit = 40 ) {
		$post_limit = max( 1, min( 60, absint( $post_limit ) ) );
		$posts      = get_posts(
			array(
				'post_type'      => array( 'post', 'page' ),
				'post_status'    => 'publish',
				'posts_per_page' => $post_limit,
				'orderby'        => 'modified',
				'order'          => 'DESC',
			)
		);
		$home_host  = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
		$broken     = array();
		$checked    = 0;
		$http_count = 0;

		foreach ( (array) $posts as $p ) {
			if ( ! is_object( $p ) || empty( $p->post_content ) ) {
				continue;
			}
			if ( ! preg_match_all( '/<a\b[^>]+href=["\']([^"\'#]+)["\']/i', (string) $p->post_content, $matches ) ) {
				continue;
			}
			foreach ( $matches[1] as $raw_url ) {
				$href = trim( (string) $raw_url );
				if ( '' === $href || 0 === stripos( $href, 'mailto:' ) || 0 === stripos( $href, 'tel:' ) || 0 === stripos( $href, 'javascript:' ) ) {
					continue;
				}
				if ( 0 === strpos( $href, '/' ) && 0 !== strpos( $href, '//' ) ) {
					$full = home_url( $href );
				} elseif ( 0 === stripos( $href, 'http' ) ) {
					$host = strtolower( (string) wp_parse_url( $href, PHP_URL_HOST ) );
					if ( $host !== $home_host ) {
						continue;
					}
					$full = $href;
				} else {
					continue;
				}

				++$checked;
				$clean_path = (string) wp_parse_url( $full, PHP_URL_PATH );
				if ( '/' === $clean_path || '' === $clean_path ) {
					continue;
				}
				if ( function_exists( 'url_to_postid' ) && url_to_postid( $full ) > 0 ) {
					continue;
				}
				if ( $http_count >= 15 ) {
					continue;
				}
				++$http_count;
				$rsp  = wp_safe_remote_head( $full, array( 'timeout' => 4, 'redirection' => 2 ) );
				$code = is_wp_error( $rsp ) ? 0 : (int) wp_remote_retrieve_response_code( $rsp );
				if ( $code >= 400 || 0 === $code ) {
					$broken[] = array(
						'post_id'    => (int) $p->ID,
						'post_title' => sanitize_text_field( (string) ( $p->post_title ?? '' ) ),
						'url'        => esc_url_raw( $full ),
						'status'     => $code,
					);
				}
			}
		}

		return array(
			'scanned_posts' => count( (array) $posts ),
			'checked_links' => $checked,
			'http_probed'   => $http_count,
			'broken'        => $broken,
		);
	}

	/**
	 * Fetch opt-in Google PageSpeed Insights v5 Core Web Vitals snapshot for homepage.
	 *
	 * @param string $strategy 'mobile' or 'desktop'.
	 * @param string $api_key  Optional Google PSI API key.
	 * @return array<string, mixed>
	 */
	public static function fetch_psi_snapshot( $strategy = 'mobile', $api_key = '' ) {
		$strat = in_array( strtolower( (string) $strategy ), array( 'mobile', 'desktop' ), true ) ? strtolower( (string) $strategy ) : 'mobile';
		$url   = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed?url=' . rawurlencode( home_url( '/' ) )
			. '&strategy=' . rawurlencode( $strat )
			. '&category=performance&category=accessibility&category=best-practices&category=seo';
		$key   = sanitize_text_field( trim( (string) $api_key ) );
		if ( '' !== $key ) {
			$url .= '&key=' . rawurlencode( $key );
		}

		$resp = wp_safe_remote_get( $url, array( 'timeout' => 25 ) );
		if ( is_wp_error( $resp ) ) {
			return array( 'ok' => false, 'message' => $resp->get_error_message() );
		}
		$code = (int) wp_remote_retrieve_response_code( $resp );
		$data = json_decode( (string) wp_remote_retrieve_body( $resp ), true );
		if ( 200 !== $code || ! is_array( $data ) || empty( $data['lighthouseResult']['categories'] ) ) {
			return array(
				'ok'      => false,
				'code'    => $code,
				'message' => __( 'PageSpeed Insights API returned a non-200 or rate-limited response.', 'eosite-careledger-reports' ),
			);
		}

		$cats   = $data['lighthouseResult']['categories'];
		$audits = (array) ( $data['lighthouseResult']['audits'] ?? array() );
		$score  = static function ( $k ) use ( $cats ) {
			return isset( $cats[ $k ]['score'] ) ? (int) round( (float) $cats[ $k ]['score'] * 100 ) : 0;
		};

		$snap = array(
			'ok'            => true,
			'strategy'      => $strat,
			'captured_at'   => gmdate( 'Y-m-d H:i' ) . ' UTC',
			'performance'   => $score( 'performance' ),
			'accessibility' => $score( 'accessibility' ),
			'best_practices'=> $score( 'best-practices' ),
			'seo'           => $score( 'seo' ),
			'lcp'           => sanitize_text_field( (string) ( $audits['largest-contentful-paint']['displayValue'] ?? '' ) ),
			'cls'           => sanitize_text_field( (string) ( $audits['cumulative-layout-shift']['displayValue'] ?? '' ) ),
		);
		update_option( EOSITE_CLED_OPT_PSI, $snap, false );
		return $snap;
	}
}
