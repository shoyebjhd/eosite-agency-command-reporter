# EOSITE CareLedger – Agency Client Reports & Launch QA

[![Plugin CI](https://github.com/shoyebjhd/eosite-agency-command-reporter/actions/workflows/ci.yml/badge.svg)](https://github.com/shoyebjhd/eosite-agency-command-reporter/actions/workflows/ci.yml)
![WordPress 6.2–7.2](https://img.shields.io/badge/WordPress-6.2%E2%80%937.2-21759b?style=flat-square)
![PHP 7.4–8.3](https://img.shields.io/badge/PHP-7.4%E2%80%938.3-777bb4?style=flat-square)
![License GPLv2+](https://img.shields.io/badge/License-GPLv2%2B-10b981?style=flat-square)
![Release v3.0.0](https://img.shields.io/badge/Release-v3.0.0-6366f1?style=flat-square)

Agency maintenance suite: immutable Monthly Report Archives, Uptime & TTFB Monitor, opt-in PSI snapshots, Stack Telemetry Bridge, 25-pt QA & Cmd+K.

- **Direct WordPress Install ZIP (v3.0.0):** [eosite-careledger-reports.zip](https://github.com/shoyebjhd/eosite-agency-command-reporter/releases/latest/download/eosite-careledger-reports.zip)
- **Try Live in Browser (WordPress Playground):** [Launch Interactive Demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/shoyebjhd/eosite-agency-command-reporter/main/.wordpress-org/blueprints/blueprint.json)
- **EOSITE Open-Source Hub & Companion Tools:** [https://eosite.com/open-source/#eosite-careledger-reports](https://eosite.com/open-source/#eosite-careledger-reports)
- **Plugin Slug / Text Domain:** `eosite-careledger-reports`
- **Author:** [Abdullah Al Shoyeb](https://eosite.com/about/) (`@abdullahalshoyeb` / `@shoyebjhd`)

## Highlights in v3.0.0

- New in v3.0.0: **Immutable Monthly Archived Client Report Snapshots** (`GET/POST /eosite-cled/v1/snapshots`), **Automated Hourly Uptime & TTFB Ping Monitor** (`wp eosite-cled uptime-ping`), and opt-in **Google PageSpeed Insights / CWV Snapshot**
- EOSITE Stack Telemetry Bridge, Internal Broken Link Auditor, Brand/QA JSON blueprints, 25-point Pre-Launch QA Flight Deck, 404 301 exporter & editor-safe `Cmd+K` Spotlight
- GitHub Actions PHP 7.4–8.3 CI + CORS-safe WordPress Playground live demo blueprint
- WordPress 7.2 + PHP 8.3 verified: 0 PCP errors, 0 warnings

## Quick Installation

1. Download the ready-to-install ZIP from the [Latest Release](https://github.com/shoyebjhd/eosite-agency-command-reporter/releases/latest/download/eosite-careledger-reports.zip).
2. In your WordPress Admin, open **Plugins -> Add New -> Upload Plugin**.
3. Upload `eosite-careledger-reports.zip`, click **Install Now**, and activate.

For full documentation, FAQs, WP-CLI commands, and External Services disclosures, see [`readme.txt`](./readme.txt).

## License

Licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
