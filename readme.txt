=== CareLedger ===
Contributors: abdullahalshoyeb
Tags: maintenance report, client report, command palette, agency, 404 monitor
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.3.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Agency maintenance command palette (Cmd+K), automatic update audit ledger, broken 404 monitor with 301 exports & white-label client PDF reports.

== Description ==

**CareLedger** replaces expensive external maintenance SaaS portals with an ultra-lightweight, zero-frontend-bloat agency care center built inside `wp-admin`. Press **Cmd+K / Ctrl+K** anywhere to jump to settings, inspect captured broken 404 URLs, copy instant summary notes, and print branded Client PDF Maintenance Reports.

### Key Features

* **Global Cmd+K / Ctrl+K Spotlight Palette:** Navigate plugins, posts, users, Permalinks, WooCommerce orders, or tools instantly via keyboard Arrow + Enter inside `wp-admin`.
* **Automatic Update Audit Ledger:** Chronologically records every Core, plugin, and theme update with timestamp and acting admin user.
* **404 Broken URL Monitor & 301 Exporter:** Logs broken HTML requests passively and generates copy-ready Apache `.htaccess` and Nginx `301` redirect rules.
* **White-Label Client PDF & Text Summary:** Customize agency name, client name, accent color, and executive summary, then print PDF or copy a client-ready text report in one click.

== Installation ==

1. Upload `careledger.zip` via **Plugins -> Add New -> Upload Plugin** and activate.
2. Press `Cmd+K` / `Ctrl+K` anywhere in wp-admin or open **Tools -> CareLedger**.

== Changelog ==

= 2.3.1 =
* Replaced full debug.log reads with a bounded 64KB fseek tail reader preventing memory exhaustion on busy WooCommerce stores.

= 2.3.0 =
* Added PHP Debug Log Tail Inspector tab safely displaying recent WP_CONTENT_DIR/debug.log lines inside WP-Admin.

= 2.2.0 =
* Added WP-Admin mobile & tablet responsiveness (`<= 782px`) with stacked report header layout and scrollable ledger tables.

= 2.1.0 =
* Added 1-click Copy Client Summary button in CareLedger hero actions alongside printable PDF reports.

= 2.0.0 =
* Visual Studio dashboard with brand color picker, printable client PDF sheet, Apache/Nginx 301 exporter, and Cmd+K Spotlight palette.
