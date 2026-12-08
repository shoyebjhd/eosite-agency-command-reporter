# EOSITE CareLedger – Agency Client Reports & Launch QA

![WordPress 6.2–7.1](https://img.shields.io/badge/WordPress-6.2%E2%80%937.1-21759b?style=flat-square)
![PHP 7.4–8.3](https://img.shields.io/badge/PHP-7.4%E2%80%938.3-777bb4?style=flat-square)
![License GPLv2+](https://img.shields.io/badge/License-GPLv2%2B-10b981?style=flat-square)
![Release v2.5.0](https://img.shields.io/badge/Release-v2.5.0-6366f1?style=flat-square)

Agency maintenance suite: white-label PDF & monthly email client reports, 25-point Pre-Launch QA, SMTP test, 404 301 exporter & Cmd+K Spotlight.

- **Direct WordPress Install ZIP (v2.5.0):** [eosite-careledger-reports.zip](https://github.com/shoyebjhd/eosite-agency-command-reporter/releases/latest/download/eosite-careledger-reports.zip)
- **EOSITE Open-Source Hub & Companion Tools:** [https://eosite.com/open-source/#eosite-careledger-reports](https://eosite.com/open-source/#eosite-careledger-reports)
- **Plugin Slug / Text Domain:** `eosite-careledger-reports`
- **Author:** [Abdullah Al Shoyeb](https://eosite.com/about/) (`@abdullahalshoyeb` / `@shoyebjhd`)

## Highlights in v2.5.0

- New in v2.5.0: **Scheduled Monthly Client Digest Email** (`eosite_cled_monthly_digest` WP-Cron) + instant **Send Digest Now** button (`POST /eosite-cled/v1/send-digest`)
- New in v2.5.0: **1-Click `wp_mail()` SMTP Deliverability Test** inside Launch QA (`POST /eosite-cled/v1/test-mail`) and `SplFileObject` memory-bounded `debug.log` tail reader
- Unifies White-Label PDF Client Reports, automatic Update Audit Ledger, 25-Point Pre-Launch QA Flight Deck, 404 301 exporter, and global WP-Admin `Cmd+K` Spotlight
- WordPress 7.1 + PHP 8.3 verified: 0 PCP errors, 0 warnings

## Quick Installation

1. Download the ready-to-install ZIP from the [Latest Release](https://github.com/shoyebjhd/eosite-agency-command-reporter/releases/latest/download/eosite-careledger-reports.zip).
2. In your WordPress Admin, open **Plugins -> Add New -> Upload Plugin**.
3. Upload `eosite-careledger-reports.zip`, click **Install Now**, and activate.

For full documentation, FAQs, WP-CLI commands, and External Services disclosures, see [`readme.txt`](./readme.txt).

## License

Licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
