=== EOSITE CareLedger – Agency Client Reports & Launch QA ===
Contributors: abdullahalshoyeb
Tags: client reports, agency, pre-launch checklist, 404 monitor, command palette
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Agency maintenance suite: white-label PDF & monthly email client reports, 25-point Pre-Launch QA, SMTP test, 404 301 exporter & Cmd+K Spotlight.

== Description ==

**EOSITE CareLedger – Agency Client Reports & Launch QA** gives WordPress agencies, freelance developers, and care-plan teams everything required to ship rock-solid sites and prove monthly retainer value—combining **White-Label PDF & Scheduled Email Client Reports**, an automatic **Update Audit Ledger**, a deterministic **25-Point Pre-Launch QA Flight Deck**, a **1-Click `wp_mail()` SMTP Deliverability Tester**, a passive **404 Broken URL Monitor**, a safe `debug.log` tail reader, and a global WP-Admin **`Cmd+K` / `Ctrl+K` Spotlight Command Palette**.

Built strictly as a local WP-Admin power suite, CareLedger loads **zero CSS or JavaScript on your public frontend** and requires **zero external SaaS accounts or per-site subscriptions**.

### Ideal Use Cases

* **Monthly WordPress Care Plan Reporting:** Automate scheduled monthly client summary digests via WP-Cron (or print crisp white-label PDF reports with your agency branding, accent color, update history, and stack health).
* **Zero-Mistake Go-Live Launches:** Run the deterministic 25-point Pre-Launch QA Flight Deck before DNS cutover to verify search indexing, permalinks, dynamic core XML sitemaps, `robots.txt`, HTTPS, `WP_DEBUG_DISPLAY`, `DISALLOW_FILE_EDIT`, `wp_options` autoload size, and outbound `wp_mail()` SMTP deliverability—then export a signed Markdown Launch Certificate.
* **Post-Launch 404 Cleanup:** Capture real visitor 404 misses (automatically ignoring `.env`, `.php`, `.map`, and `.sql` bot noise) and copy ready-to-paste Apache `.htaccess` or Nginx `301` redirects in one click.
* **Fast WP-Admin Navigation:** Press `Cmd+K` (macOS) or `Ctrl+K` (Windows/Linux) on any WP-Admin screen to jump immediately to Posts, Pages, Media, Plugins, WooCommerce Orders/Products, Site Health, or CareLedger tools.

### Key Capabilities

* **Scheduled Monthly Client Digest Email & Send-Now Trigger (New in 2.5.0):** Configure a recipient email and toggle **Monthly Client Digest** inside **Tools -> CareLedger QA** to send an automated plain-text monthly maintenance summary (`eosite_cled_monthly_digest` WP-Cron) covering Launch QA score, active plugins/themes, PHP/WP versions, and update counts—or click **Send Digest Now** via `POST /eosite-cled/v1/send-digest`.
* **1-Click `wp_mail()` SMTP Deliverability Test (New in 2.5.0):** Verify outbound transactional email delivery directly from the **25-Point Pre-Launch QA Flight Deck** via `POST /eosite-cled/v1/test-mail`, capturing `wp_mail_failed` error details immediately if SMTP is misconfigured.
* **White-Label Print/PDF Client Maintenance Reports:** Customize agency name, client name, brand accent color, and monthly executive summary note, then print or save a clean `@media print`-styled PDF summarizing Launch QA score, stack versions, active plugins, and chronological updates.
* **Automatic Update Audit Ledger:** Hooks `upgrader_process_complete` to record every WordPress core, plugin, and theme update with UTC timestamp and actor username (last 100 events).
* **25-Point Pre-Launch QA Flight Deck & Live DOM Probe:** Audits SEO, Performance, Security, Content, and PHP Runtime with Pass/Warn/Fail status filters, exact remediation instructions, a 6-point Manual Agency Sign-Off checklist, a live homepage DOM/mixed-content probe, and Markdown Launch Certificate export.
* **Passive 404 Broken URL Monitor & 301 Exporter:** Tracks top broken visitor paths without bot noise and generates copy-ready Apache `.htaccess` and Nginx `301` redirect blocks.
* **Memory-Bounded `SplFileObject` `debug.log` Tail Reader (Hardened in 2.5.0):** Reads only the final 64 KB of `WP_CONTENT_DIR/debug.log` (last 35 non-empty lines) via `SplFileObject` with zero raw `fopen()` calls and zero risk of PHP memory exhaustion even on multi-hundred-megabyte logs.
* **Global WP-Admin `Cmd+K` / `Ctrl+K` Spotlight Palette & WP-CLI:** Accessible keyboard command palette built with safe DOM APIs (zero `.innerHTML`), paired with WP-CLI commands (`wp eosite-cled qa`, `wp eosite-cled clear-404`).

### WP-CLI & REST API Reference

Run automated Pre-Launch QA checks during staging deployments:

`wp eosite-cled qa`
`wp eosite-cled clear-404`

Authenticated admin REST endpoints live under `eosite-cled/v1` (`/save-brand`, `/save-signoff`, `/dom-probe`, `/test-mail`, `/send-digest`, `/clear-404`).

### Privacy & External Services

== External services ==

This plugin runs locally on your WordPress server. Optional DOM, uptime, `robots.txt`, and XML sitemap checks query strictly your own site URLs using `wp_safe_remote_get()` / `wp_safe_remote_head()`. When an administrator explicitly clicks **Fetch Live PSI Scores**, the plugin sends your public site homepage URL (`home_url('/')`) to the **Google PageSpeed Insights API v5** (`https://www.googleapis.com/pagespeedonline/v5/runPagespeed`) to retrieve Core Web Vitals scores (governed by [Google APIs Terms of Service](https://developers.google.com/terms) and [Google Privacy Policy](https://policies.google.com/privacy)). Monthly client digests and SMTP tests dispatch strictly via WordPress core `wp_mail()`.

== Installation ==

1. Upload the `eosite-careledger-reports` folder to `/wp-content/plugins/` or install the ZIP via **Plugins -> Add New -> Upload Plugin**.
2. Activate and open **Tools -> CareLedger QA** (or press `Cmd+K` / `Ctrl+K` anywhere in WP-Admin).
3. Enter your agency name, client name, brand accent color, and optional Monthly Client Digest email under **White-Label Report & Ledger**.
4. Review the **25-Point Launch QA Flight Deck**, run **Test `wp_mail()` SMTP** and **Run Live DOM Probe**, and print/save your PDF client report or Markdown Launch Certificate.

== Frequently Asked Questions ==

= Does CareLedger load any CSS or JavaScript on the public frontend? =
No. Both the CareLedger Studio and the global `Cmd+K` / `Ctrl+K` Spotlight Command Palette load strictly inside WP-Admin for authorized administrators.

= How does the Scheduled Monthly Client Digest email work? =
Enable **Send Automated Monthly Client Digest Email** and specify your client or account manager recipient email under **White-Label Report & Ledger**. CareLedger schedules a lightweight monthly WP-Cron hook (`eosite_cled_monthly_digest`) that summarizes your Launch QA readiness score, WordPress/PHP stack versions, and recorded plugin/theme updates via `wp_mail()`. You can also click **Send Digest Now** anytime to preview delivery immediately.

= How does the 1-Click `wp_mail()` SMTP Deliverability Test work? =
Click **Test `wp_mail()` SMTP** inside **25-Point Launch QA**. CareLedger dispatches a concise test email to your site admin address via `wp_mail()` while temporarily listening on `wp_mail_failed`, reporting instant success or the exact PHPMailer/SMTP failure message.

= Will the `debug.log` tail reader crash my server if `debug.log` is 500 MB? =
No. CareLedger uses PHP's `SplFileObject` to seek straight to the final 64 KB of `debug.log` and extracts only the last 35 non-empty lines, keeping memory overhead negligible regardless of file size.

= How does XML sitemap verification work on custom permalink structures? =
CareLedger resolves your site's sitemap URL dynamically through WordPress core's `wp_sitemaps_get_server()` / `get_sitemap_url()` API instead of assuming a hardcoded `/wp-sitemap.xml` path.

= Does the 404 Monitor log automated `.env` or `wp-login` bot scans? =
No. CareLedger filters out common vulnerability scanner extensions and paths (`.env`, `.php`, `.sql`, `.map`, `.git`, `xmlrpc`, `wp-admin`) so your 404 list surfaces genuine broken visitor URLs worth redirecting.

= Can I export my Launch QA sign-off for project handoff documentation? =
Yes. Click **Copy Launch Certificate (MD)** inside the **25-Point Launch QA** tab to copy a clean Markdown readiness report including score, pass/warn/fail tallies, stack details, and completed manual sign-off checks.

= What happens when I uninstall CareLedger? =
Uninstalling removes all `eosite_cled_*` options and unschedules `eosite_cled_monthly_digest` cleanly with zero database leftovers.

== Screenshots ==

1. EOSITE CareLedger Studio hero, Launch Readiness gauge, and White-Label Client PDF Maintenance Report with Update Audit Ledger.
2. 25-Point Pre-Launch QA Flight Deck with status filters, SMTP deliverability test, remediation guidance, and Manual Agency Sign-Off checklist.
3. Passive 404 Broken URL Monitor with 1-click Apache .htaccess and Nginx 301 redirect rule exporter.
4. Safe PHP debug.log tail reader inspecting the latest runtime notices inside WP-Admin.

== Changelog ==

= 3.0.0 =
* Added **Monthly Archived Client Report Snapshots** (`GET/POST /eosite-cled/v1/snapshots` + `wp eosite-cled snapshot`) storing up to 12 immutable monthly agency health records directly in WP-Admin.
* Added **Automated Hourly Uptime & TTFB Monitor** (`eosite_cled_uptime_ping` WP-Cron + `POST /eosite-cled/v1/uptime-ping` + `wp eosite-cled uptime-ping`) tracking 72-check availability % and average TTFB ms.
* Added opt-in **Google PageSpeed Insights / Core Web Vitals Snapshot** (`POST /eosite-cled/v1/psi-snapshot`) embedding Performance, SEO, Accessibility, LCP, and CLS directly inside white-label PDF reports.

= 2.6.0 =
* Added **EOSITE Stack Telemetry Bridge** (`get_ecosystem_telemetry()`) aggregating live status from active sibling EOSITE plugins (Bastion Security, Autoload Profiler, ImageForge, StoreProbe) into white-label client reports and monthly digests.
* Added **Internal Broken Link Auditor** (`POST /eosite-cled/v1/broken-links` + `wp eosite-cled broken-links`) scanning published posts/pages for 4xx/dead internal links.
* Added **Agency Blueprint JSON Export/Import** (`GET/POST /eosite-cled/v1/blueprint`) for instant multi-site brand & QA setup portability.

= 2.5.0 =
* Added **Scheduled Monthly Client Digest Email** (`eosite_cled_monthly_digest` WP-Cron) with recipient configuration and instant **Send Digest Now** button (`POST /eosite-cled/v1/send-digest`).
* Added **1-Click `wp_mail()` SMTP Deliverability Test** inside the 25-Point Launch QA tab (`POST /eosite-cled/v1/test-mail`) with `wp_mail_failed` diagnostic reporting.
* Refactored `read_debug_log_tail()` to use memory-bounded `SplFileObject` instead of raw `fopen()`/`fread()`/`fclose()` calls, and updated `uninstall.php` to unschedule the monthly digest cron.

= 2.4.0 =
* Unified CareLedger Client Reporting and the 25-Point Pre-Launch QA Flight Deck into **EOSITE CareLedger – Agency Client Reports & Launch QA** (`eosite-careledger-reports`) with unified `eosite_cled_` prefixing and REST API (`eosite-cled/v1`).
* Replaced hardcoded `/wp-sitemap.xml` lookups with dynamic WordPress core sitemap URL discovery and migrated all local HTTP probes to `wp_safe_remote_head()` / `wp_safe_remote_get()`.
* Rebuilt the `Cmd+K` Spotlight Command Palette using zero `.innerHTML` DOM APIs and added print-optimized `@media print` client PDF styling.

= 2.3.1 =
* Separate legacy CareLedger and LaunchGate prototypes.

== Upgrade Notice ==

= 3.0.0 =
Major v3.0 release adding immutable monthly report archives, automated uptime & TTFB monitoring, and opt-in Google PageSpeed Insights snapshots inside client PDF reports.

= 2.6.0 =
Adds cross-plugin EOSITE suite telemetry in white-label reports, an internal broken link auditor, and portable JSON brand/QA blueprint import/export.

= 2.5.0 =
Adds Automated Monthly Client Digest Emails, a 1-click wp_mail() SMTP deliverability test in Launch QA, and SplFileObject debug.log reading with full WordPress 7.1 compatibility.
