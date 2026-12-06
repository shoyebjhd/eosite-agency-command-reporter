=== CareLedger - Admin Cmd+K, 404 & Client Reports ===
Contributors: abdullahalshoyeb
Tags: client reports, command palette, 404 monitor, maintenance, agency
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Zero-bloat wp-admin Cmd+K / Ctrl+K command palette, passive 404 broken-link log, update ledger & printable White-Label Client Care Reports.

== Description ==

**CareLedger** gives WordPress agencies and developers fast admin navigation and client maintenance transparency inside wp-admin without paying monthly SaaS fees or adding any frontend assets.

= Key Features =

* **Instant `Cmd+K` / `Ctrl+K` Admin Spotlight Palette:** Jump directly to Pages, Posts, Media, Plugins, Permalinks, Site Health, WooCommerce Orders/Products, or CareLedger screens from anywhere in `wp-admin`.
* **Automatic Update Audit Ledger:** Hooks `upgrader_process_complete` to record core, plugin, and theme update timestamps and logged-in actor handles in a bounded non-autoloaded option.
* **White-Label Printable PDF Client Care Reports:** Set your custom Agency Name & Client Name labels and click **Print / Save PDF Report** inside **Tools -> CareLedger**.
* **Passive 404 Broken URL Monitor:** Tracks public 404 hits cleanly (skipping `.php`, `.env`, and source map bot scans) in an 80-entry bounded buffer.

== Installation ==

1. Install and activate `careledger.zip` via **Plugins -> Add New**.
2. Press `Ctrl+K` (or `Cmd+K` on macOS) inside `wp-admin` to launch the command palette, or visit **Tools -> CareLedger**.

== Frequently Asked Questions ==

= Does CareLedger load any scripts or CSS on the public frontend? =
No. All UI and JavaScript render strictly inside authenticated `wp-admin` screens.

= Does it require external SaaS accounts or worker cron servers? =
No. Update logs, 404 monitoring, and printable reports execute 100% locally inside WordPress.

== Changelog ==

= 1.0.1 =
* WordPress.org standalone naming (`CareLedger`), clean text domain, and FAQ SEO additions.

= 1.0.0 =
* Initial release with wp-admin Cmd+K palette, update ledger, 404 hit table, and white-label PDF maintenance report.
