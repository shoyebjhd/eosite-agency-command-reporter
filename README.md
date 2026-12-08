# EOSITE CareLedger – Agency Client Reports & Launch QA

![WordPress 6.2–7.1](https://img.shields.io/badge/WordPress-6.2%E2%80%937.1-21759b?style=flat-square)
![PHP 7.4–8.3](https://img.shields.io/badge/PHP-7.4%E2%80%938.3-777bb4?style=flat-square)
![License GPLv2+](https://img.shields.io/badge/License-GPLv2%2B-10b981?style=flat-square)
![Release v2.6.0](https://img.shields.io/badge/Release-v2.6.0-6366f1?style=flat-square)

Agency maintenance suite: cross-plugin EOSITE Stack Telemetry Bridge, white-label PDF & email digests, broken link auditor, 25-point QA & Cmd+K.

- **Direct WordPress Install ZIP (v2.6.0):** [eosite-careledger-reports.zip](https://github.com/shoyebjhd/eosite-agency-command-reporter/releases/latest/download/eosite-careledger-reports.zip)
- **Try Live in Browser (WordPress Playground):** [Launch Interactive Demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/shoyebjhd/eosite-agency-command-reporter/main/.wordpress-org/blueprints/blueprint.json)
- **EOSITE Open-Source Hub & Companion Tools:** [https://eosite.com/open-source/#eosite-careledger-reports](https://eosite.com/open-source/#eosite-careledger-reports)
- **Plugin Slug / Text Domain:** `eosite-careledger-reports`
- **Author:** [Abdullah Al Shoyeb](https://eosite.com/about/) (`@abdullahalshoyeb` / `@shoyebjhd`)

## Highlights in v2.6.0

- New in v2.6.0: **EOSITE Stack Telemetry Bridge** aggregating live Bastion, Autoload Profiler, ImageForge, and StoreProbe stats into client reports & digests
- New in v2.6.0: **Internal Broken Link Auditor** (`wp eosite-cled broken-links`), **Brand & QA JSON Blueprint Export/Import**, true LRU 404 tracking, and editor-safe `Cmd+K` Spotlight
- Scheduled Monthly Client Digest Email, 1-Click `wp_mail()` SMTP Test, `@media print` PDF reports, Update Ledger, 25-Point QA Flight Deck & `SplFileObject` debug.log tail
- WordPress 7.1 + PHP 8.3 verified: 0 PCP errors, 0 warnings

## Quick Installation

1. Download the ready-to-install ZIP from the [Latest Release](https://github.com/shoyebjhd/eosite-agency-command-reporter/releases/latest/download/eosite-careledger-reports.zip).
2. In your WordPress Admin, open **Plugins -> Add New -> Upload Plugin**.
3. Upload `eosite-careledger-reports.zip`, click **Install Now**, and activate.

For full documentation, FAQs, WP-CLI commands, and External Services disclosures, see [`readme.txt`](./readme.txt).

## License

Licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
