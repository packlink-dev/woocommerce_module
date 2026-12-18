# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/).

## [v4.5.0](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.10...v4.5.0) - 2026-12-11
### Changed
- "Register me" opens the Packlink PRO registration page for the selected country in a new tab, in the admin language (Spanish, Italian, French, German or English; any other language uses the language of the country's Packlink PRO site), because Packlink accounts can only be created on Packlink PRO (multi-factor authentication). Requires integration-core 4.6.0
- Declare compatibility with WordPress 7.2 and WooCommerce 11.3.2
### Removed
- The embedded registration form and its admin endpoint

## [v4.4.10](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.9...v4.4.10) - 2026-12-03
### Added
- Simulated prices: the shipping prices of every Packlink PRO plan for a sample parcel, shown next to the login and registration forms for merchants without an account and under "Discover our rates" on My shipping services for connected merchants (PREMIUM merchants see none). Requires integration-core 4.5.0
- Simulated prices of a connected merchant are quoted for the default parcel of its Packlink account; a merchant without a default parcel keeps the sample parcel

## [v4.4.9](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.8...v4.4.9) - 2026-12-01
### Fixed
- Carrier logos were missing in the plugin and at checkout (404) when the stored logo URL contained a repeated `packlink/` path segment (`resources/packlink/packlink/...`); the update repairs every stored logo URL
- The 2.3.0 data migration, when it ran again on current data, doubled the logo path and replaced custom service prices with an empty list; it now leaves data that is already migrated unchanged

## [v4.4.8](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.7...v4.4.8) - 2026-11-18
### Changed
- "Register free" link in the plugin description no longer carries the unused `tenant_id` parameter

## [v4.4.7](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.6...v4.4.7) - 2026-10-29
### Fixed
- Packlink PRO stayed active after WooCommerce was deactivated, with its page showing "Unknown error" and rejecting a valid API key; the plugin now deactivates itself with a message that it requires WooCommerce, and activating it without WooCommerce returns to the plugin list with that message instead of an error page

## [v4.4.6](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.5...v4.4.6) - 2026-10-23
### Fixed
- Block checkout rejecting the order with "Please choose a drop-off location." although a drop-off location was selected, when the payment method was changed before or after choosing the location

## [v4.4.5](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.4...v4.4.5) - 2026-10-21
### Changed
- "Register free" link in the plugin description points directly to the Packlink PRO registration page

## [v4.4.4](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.3...v4.4.4) - 2026-10-14
### Changed
- Rebrand the plugin to the new Packlink PRO logo and Figtree font, with black delivery type icons and a black drop-off map pin at checkout (upgrades the packlink/integration-core shared library to 4.4.3)

## [v4.4.3](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.2...v4.4.3) - 2026-09-24
### Fixed
- Shipment incident notifications were rejected instead of updating the order, and event names sent with a plural "shipments." prefix were rejected for every event type (upgrades the packlink/integration-core shared library)
### Added
- A log record for every notification the module refuses, and for notifications it accepts without synchronising, so they can be diagnosed without enabling debug logging

## [v4.4.2](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.1...v4.4.2) - 2026-09-14
### Fixed
- Shipping label download opening an empty page on stores whose server cannot fetch the label itself; labels are downloaded through WordPress's HTTP layer, with a fallback to the direct label link and the reason recorded in the log
- Customs invoice download and print failing once the order screen had been open for a few minutes, because the document link had expired; the link is requested when Download or Print is clicked, and a response that is not a PDF is refused
- Labels silently missing from a bulk label PDF when one of them could not be downloaded

## [v4.4.1](https://github.com/packlink-dev/woocommerce_module/compare/v4.4.0...v4.4.1) - 2026-09-11
### Fixed
- Drop-off location not saved on themes and page builders that render the checkout's delivery options outside the WooCommerce checkout form, which left the location missing from the order and sent the shipment to Packlink without a drop-off point
- Chosen Packlink service not recognised on carts split into several shipping packages, and an incomplete drop-off location overwriting the customer's delivery address

## [v4.4.0](https://github.com/packlink-dev/woocommerce_module/compare/v4.3.2...v4.4.0) - 2026-09-10
### Added
- Delivery Duty Paid (DDP) support at checkout
### Changed
- Upgrade packlink/integration-core to 4.4.0 (DDP support and customs validation)
### Fixed
- Customs settings validation, customs invoice weight and per-unit item values, per-order Packlink reference, and backfill of missing order status mappings

## [v4.3.2](https://github.com/packlink-dev/woocommerce_module/compare/v4.3.1...v4.3.2) - 2026-08-28
### Changed
- Declare compatibility with WordPress 7.0.3 and WooCommerce 11.0.1

## [v4.3.1](https://github.com/packlink-dev/woocommerce_module/compare/v4.3.0...v4.3.1) - 2026-08-12
### Changed
- Security update 

## [v4.3.0](https://github.com/packlink-dev/woocommerce_module/compare/v4.2.3...v4.3.0) - 2026-07-28
### Added
- Customs support for international shipments: Customs settings page with default values and data mapping to product attributes and customer fields, product HS code and country of origin fields, a customer tax ID / VAT number field on the admin customer profile, automatic customs invoice creation when an order is paid, and customs invoice download/print on the order details page

## [v4.2.3](https://github.com/packlink-dev/woocommerce_module/compare/v4.2.2...v4.2.3) - 2026-07-23
### Changed
- Fix checkout SyntaxError caused by unescaped apostrophes in drop-off translations

## [v4.2.2](https://github.com/packlink-dev/woocommerce_module/compare/v4.2.1...v4.2.2) - 2026-07-14
### Changed
- Fix fatal error when activating the plugin on WordPress Multisite installations with multiple sites

## [v4.2.1](https://github.com/packlink-dev/woocommerce_module/compare/v4.2.0...v4.2.1) - 2026-07-08
### Changed
- Add support for shipping in Brazil

## [v4.2.0](https://github.com/packlink-dev/woocommerce_module/compare/v4.1.2...v4.2.0) - 2026-07-07
### Changed
- Add compatibility with Divi, Astra, Makeaholic themes
- Add subscription banners
- Improve bulk printing labels

## [v4.1.2](https://github.com/packlink-dev/woocommerce_module/compare/v4.1.1...v4.1.2) - 2026-05-19
### Changed
- Fix PHP notice about textdomain being loaded too early in WordPress 6.7+
- Fix drop-off translations being overridden by incomplete auto-downloaded translations

## [v4.1.1](https://github.com/packlink-dev/woocommerce_module/compare/v4.1.0...v4.1.1) - 2026-04-29
### Changed
- Fix default integration name
- Fix print labels bulk action

## [v4.1.0](https://github.com/packlink-dev/woocommerce_module/compare/v4.0.1...v4.1.0) - 2026-04-21
### Changed
- Added store registration for Packlink
- Fixed missing translations for drop-off

## [v4.0.1](https://github.com/packlink-dev/woocommerce_module/compare/v4.0.0...v4.0.1) - 2026-03-19
### Changed
- Corrected service ID sent to the Packlink API 
- Improved postal code handling for AE 
- Improved drop-off button rendering 
- Fix send draft when manual sync is enabled 
- Added caching for shipping calculation parameters

## [v4.0.0](https://github.com/packlink-dev/woocommerce_module/compare/v3.6.5...v4.0.0) - 2026-03-10
### Changed
**BREAKING CHANGES**
- Dropped support for PHP 5.6. Minimum supported PHP version is now PHP 7.0
- Migrated Packlink task execution to WooCommerce Action Scheduler
- Replaced legacy TaskRunner/Queue implementation with the new TaskExecutor infrastructure from Core

## [v3.6.5](https://github.com/packlink-dev/woocommerce_module/compare/v3.6.4...v3.6.5) - 2026-03-09
### Changed
- Transformations applied to GR and LV postal codes

## [v3.6.4](https://github.com/packlink-dev/woocommerce_module/compare/v3.6.3...v3.6.4) - 2026-02-04
### Changed
- Rates for AU, CA, and US fixed
- Shop manager enabled to create draft
- Weight unit mismatch fixed
- Duplicate SQL queries fixed

## [v3.6.3](https://github.com/packlink-dev/woocommerce_module/compare/v3.6.2...v3.6.3) - 2026-01-21
### Changed
- Fix downloadable products no longer blocked for shipping
- Fix translations (DE, IT, ES, FR) when drop-off selected

## [v3.6.2](https://github.com/packlink-dev/woocommerce_module/compare/v3.6.1...v3.6.2) - 2026-01-15
### Changed
- Update core version to 3.7.2
- Fix error on filtering payment gateways

## [v3.6.1](https://github.com/packlink-dev/woocommerce_module/compare/v3.6.0...v3.6.1) - 2025-11-12
### Changed
- Fix drop-off button rendering on the checkout
- Add fallback mehnism for fetching cart subtotal

## [v3.6.0](https://github.com/packlink-dev/woocommerce_module/compare/v3.5.6...v3.6.0) - 2025-10-16
### Added
- Support for cash on delivery configuration 

## [v3.5.6](https://github.com/packlink-dev/woocommerce_module/compare/v3.5.5...v3.5.6) - 2025-08-05
### Changed
- Modify shipping services availability at checkout

## [v3.5.5](https://github.com/packlink-dev/woocommerce_module/compare/v3.5.4...v3.5.5) - 2025-07-17
### Changed
- Fix fatal error on older WooCommerce versions due to incompatible ProductTaxStatus usage
- Updated to the core version 3.6.4

## [v3.5.4](https://github.com/packlink-dev/woocommerce_module/compare/v3.5.3...v3.5.4) - 2025-06-24
### Changed
- Fix drop-off on checkout

## [v3.5.3](https://github.com/packlink-dev/woocommerce_module/compare/v3.5.2...v3.5.3) - 2025-06-11
### Changed
- Fix the issue with taxes during order creation when Block Checkout is enabled

## [v3.5.2](https://github.com/packlink-dev/woocommerce_module/compare/v3.5.1...v3.5.2) - 2025-05-26
### Changed
- Fix incorrect mapping of tags in inflate method

## [v3.5.1](https://github.com/logeecom/pl_woocommerce_module/compare/v3.5.0...v3.5.1) - 2025-04-10
### Changed
- Add security improvements

## [v3.5.0](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.16...v3.5.0) - 2025-03-27
### Added
- Support for the special services
- Manual refresh for shipping services
### Changed
- Updated to the latest Core version 3.5.0
- 
## [v3.4.16](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.15...v3.4.16) - 2025-03-12
### Changed
- Add unsupported countries Morocco, United Arab Emirates and Monaco

## [v3.4.15](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.14...v3.4.15) - 2025-02-21
### Changed
- Fix problem with state

## [v3.4.14](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.13...v3.4.14) - 2025-01-22
### Changed
- Fix problem with CustomOrdersTableController existence check

## [v3.4.13](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.12...v3.4.13) - 2024-10-23
### Changed
- Add validation to prevent shipping of orders with only virtual or/and downloadable products and display an error message

## [v3.4.12](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.11...v3.4.12) - 2024-09-30
### Changed
- Mark compatibility with WooCommerce 9.3.1 and WordPress 6.6.2

## [v3.4.11](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.10...v3.4.11) - 2024-08-27
### Changed
- Fix setting async request timeout using support controller
- Mark compatibility with WooCommerce 9.1.4 and WordPress 6.6.1

## [v3.4.10](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.9...v3.4.10) - 2024-07-03
### Changed
- Fix the issue with the drop-off button not displayed on the checkout

## [v3.4.9](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.8...v3.4.9) - 2024-07-29
### Changed
- Fix the issue with the drop-off button at the top of the page
- Fix the issue where the button no longer appeared after making changes on the checkout
- Add translations for default shipping cost
- Update compatible version of WooCommerce (9.0.2) and WordPress (6.5.5)
- Add unsupported country Algeria

## [v3.4.8](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.7...v3.4.8) - 2024-06-05
### Changed
- Update compatible version of WooCommerce (8.9.1) and WordPress (6.5.3)

## [v3.4.7](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.6...v3.4.7) - 2024-05-20
### Changed
- Important security enhancements and fixes

## [v3.4.6](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.5...v3.4.6) - 2024-05-15
### Changed
- Fix the issue with deleted shipping zones
- Fix the issue of updating shipping methods that are already updated

## [v3.4.5](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.4...v3.4.5) - 2024-04-11
### Changed
- Add unsupported countries Denmark, Norway, Saudi Arabia, Canada, Cyprus, Slovenia and Slovakia
- Set minimum height for the location picker popup

## [v3.4.4](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.3...v3.4.4) - 2024-03-26
### Changed
- Optimize checkout flow for picking drop off location

## [v3.4.3](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.2...v3.4.3) - 2024-03-11
### Changed
- Add unsupported countries: Estonia, Latvia and Romania

## [v3.4.2](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.1...v3.4.2) - 2024-02-26
### Changed
- Add unsupported countries (Bulgaria, Finland, Greece, Australia)
- Add French overseas territories
- Fix displaying error message on the checkout page

## [v3.4.1](https://github.com/logeecom/pl_woocommerce_module/compare/v3.4.0...v3.4.1) - 2024-01-17
### Changed
- Fix rendering order page
- Fix updating 'Send with Packlink' button text

## [v3.4.0](https://github.com/logeecom/pl_woocommerce_module/compare/v3.3.4...v3.4.0) - 2024-01-11
### Changed
- Add compatability with WooCommerce block checkout enhancement
- Update compatible version of WooCommerce (8.5.0) and WordPress (6.4.2)


## [v3.3.4](https://github.com/logeecom/pl_woocommerce_module/compare/v3.3.3...v3.3.4) - 2023-11-21
### Changed
- Updated to the latest Core changes regarding shipping cost calculations.

## [v3.3.3](https://github.com/logeecom/pl_woocommerce_module/compare/v3.3.2...v3.3.3) - 2023-10-19
### Changed
- Fix different logo image size on order page
- Update compatible version of WooCommerce (8.2.1) and WordPress (6.3.2)

## [v3.3.2](https://github.com/logeecom/pl_woocommerce_module/compare/v3.3.1...v3.3.2) - 2023-10-18
### Changed
- Fix the issue with drop off selection
- Update compatible version of WooCommerce (8.2)

## [v3.3.1](https://github.com/logeecom/pl_woocommerce_module/compare/v3.3.0...v3.3.1) - 2023-10-11
### Changed
- Add compatibility with WooCommerce 8.1 and WordPress 6.3

## [v3.3.0](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.18...v3.3.0) - 2023-07-24
### Changed
- Add compatibility with WooCommerce HPOS (High-Performance Order Storage) feature

## [v3.2.18](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.17...v3.2.18) - 2023-07-19
### Changed
- Fix issues with relay points
- Update phone number validation

## [v3.2.17](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.16...v3.2.17) - 2023-06-06
### Changed
- Update link to order draft on Packlink

## [v3.2.16](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.15...v3.2.16) - 2023-05-18
### Changed
- Fix view on Packlink link

## [v3.2.15](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.14...v3.2.15) - 2023-05-18
### Changed
- Fix layout on orders page

## [v3.2.14](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.13...v3.2.14) - 2023-03-08
### Added
- Add handling of shipment delivered webhook.

## [v3.2.13](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.11...v3.2.13) - 2022-12-13
### Changed
- Fix duplicating shipping methods.

## [v3.2.12](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.11...v3.2.12) - 2022-10-10
### Changed
- Stabilize version.

## [v3.2.10](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.8...v3.2.9) - 2022-07-19
### Changed
- Added compatibility with the new checkout page.

## [v3.2.9](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.8...v3.2.9) - 2022-05-30
### Changed
- Updated async process wakeup delay for manual sync.

## [v3.2.8](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.7...v3.2.8) - 2022-05-10
### Added
- Added carrier logos for Colis Prive and Shop2Shop shipping services.

## [v3.2.7](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.6...v3.2.7) - 2022-04-12
# Changed
- Optimized order sync for users experiencing CPU surcharge by adding an option to switch to manual synchronization.

## [v3.2.6](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.5...v3.2.6) - 2022-02-17
# Changed
- Updated to the latest Core changes regarding changing the value of the marketing calls flag.
- Updated compatible versions of WordPress (5.9.0) and WooCommerce (6.2.0).

## [v3.2.5](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.4...v3.2.5) - 2021-12-07
### Added
- Added configuration for page footer height.
### Changed
- Fixed shipping cost calculation.

## [v3.2.4](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.3...v3.2.4) - 2021-08-31
### Changed
- Updated CircleCI configuration.

## [v3.2.3](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.2...v3.2.3) - 2021-08-30
### Changed
- Updated CircleCI configuration.

## [v3.2.2](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.1...v3.2.2) - 2021-08-30
### Changed
- Updated the module to send the order number as the custom shipment reference.

## [v3.2.1](https://github.com/logeecom/pl_woocommerce_module/compare/v3.2.0...v3.2.1) - 2021-08-30
### Changed
- Updated to the new shipping statuses and sending custom shipment reference to the Packlink API.

## [v3.2.0](https://github.com/logeecom/pl_woocommerce_module/compare/v3.1.3...v3.2.0) - 2021-07-07
### Changed
- Updated to the module white-label changes.
- Updated to the multi-currency changes.

## [v3.1.3](https://github.com/logeecom/pl_woocommerce_module/compare/v3.1.2...v3.1.3) - 2021-03-01
### Changed
- Preserve shipping class costs configuration when updating Packlink carriers.
- Remove notifications on the configuration page.
- Fix order status cancelled update.

## [v3.1.0](https://github.com/logeecom/pl_woocommerce_module/compare/v3.0.7...v3.1.0) - 2020-12-17
### Changed
- Added postal code transformer that transforms postal code into supported postal code format for GB, NL, US and PT countries.
- Added support for new warehouse countries.

## [v3.0.7](https://github.com/logeecom/pl_woocommerce_module/compare/v3.0.6...v3.0.7) - 2020-11-11
### Changed
- Revert change of `findOldestQueuedItems` method.
- Fix `findOldestQueuedItems` test and add support for PHP unit 5.4.0.

## [v3.0.6](https://github.com/logeecom/pl_woocommerce_module/compare/v3.0.5...v3.0.6) - 2020-11-10
### Changed
- Update to the latest Core 3.0.6.
- Fix warnings on the cart page.

## [v3.0.5](https://github.com/logeecom/pl_woocommerce_module/compare/v3.0.4...v3.0.5) - 2020-10-21
### Changed
- Update to the latest Core 3.0.4.
- Add sending "disable_carriers" analytics.

## [v3.0.4](https://github.com/logeecom/pl_woocommerce_module/compare/v3.0.3...v3.0.4) - 2020-09-28
### Changed
- Check whether Packlink object is defined before initializing checkout script.
- Fix error when plugin translations for a language don't exist.

## [v3.0.3](https://github.com/logeecom/pl_woocommerce_module/compare/v3.0.2...v3.0.3) - 2020-09-04
### Changed
- Fixed location picker issue.

## [v3.0.2](https://github.com/logeecom/pl_woocommerce_module/compare/v3.0.1...v3.0.2) - 2020-09-02
### Changed
- Fixed translation issue in italian.

## [v3.0.1](https://github.com/logeecom/pl_woocommerce_module/compare/v3.0.0...v3.0.1) - 2020-08-28
### Changed
- Fixed changing shop order status upon shipment status update.

## [v3.0.0](https://github.com/logeecom/pl_woocommerce_module/compare/v2.2.4...v3.0.0) - 2020-08-26
###
- Added an option for selecting specific shipping zones for a shipping service

### Changed
- Applied the new UI design
- Changed pricing policies management

## [v2.2.4](https://github.com/logeecom/pl_woocommerce_module/compare/v2.2.3...v2.2.4) - 2020-06-29
### Added
- Added support for the network activated WooCommerce plugin.
### Changed
- Added Hungary to the list of supported countries.
- Updated to breaking changes regarding the queue item priority.
- Fixed not saved drop-off point details on the order.

## [v2.2.3](https://github.com/logeecom/pl_woocommerce_module/compare/v2.2.2...v2.2.3) - 2020-06-11
### Changed
- Added "Send with Packlink" button on order overview page.

## [v2.2.2](https://github.com/logeecom/pl_woocommerce_module/compare/v2.2.1...v2.2.2) - 2020-05-26
### Changed
- Added top margin to drop-off button on checkout page.
- Fix retrieving controller url.

## [v2.2.1](https://github.com/logeecom/pl_woocommerce_module/compare/v2.2.0...v2.2.1) - 2020-04-27
### Changed
- Prevent export of order with no shippable products.
- Check order status before export to Packlink.
- Fix order export if orders are not made with Packlink shipping method.

## [v2.2.0](https://github.com/logeecom/pl_woocommerce_module/compare/v2.1.2...v2.2.0) - 2020-03-06
### Changed
- Updated to the latest Packlink Integration Core v2.0.0. The most important changes:
  * Update interval for shipment details is optimized. Now, the data for active shipments will be updated once a day.
  * Optimized code
  * Added a background task for cleaning up the task runner queue for completed tasks.

### Added
- Added more supported countries for Packlink accounts and shipments.

## [v2.1.2](https://github.com/logeecom/pl_woocommerce_module/compare/v2.1.1...v2.1.2) - 2019-12-16
### Changed
- Fixed the mechanism for updating information about created shipments.

## [v2.1.1](https://github.com/logeecom/pl_woocommerce_module/compare/v2.1.0...v2.1.1) - 2019-11-18
### Changed
- Fixed the update plugin mechanism.
- Allow setting the lowest boundary for fixed price policies per shipping method.
- Changed the update interval for getting shipment data from Packlink API.
- Updated compatibility with the latest WP and WC versions.

## [v2.1.0](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.9...v2.1.0) - 2019-10-21
### Changed
- Added automatic re-configuration of the module based on WooCommerce and WordPress settings in cases when the module cannot run with the default shop and server settings.

## [v2.0.9](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.8...v2.0.9) - 2019-09-11
### Changed
- Fixed compatibility bug with the WooCommerce prior to 3.0.4 for order shipping and billing addresses.

## [v2.0.8](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.7...v2.0.8) - 2019-09-03
### Changed
- Fixed compatibility bug with the PHP versions prior to 5.5.

## [v2.0.7](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.6...v2.0.7) - 2019-08-30
### Changed
- Fixed compatibility bug with the WooCommerce prior to 3.2 for shipment methods that require drop-off location.

## [v2.0.6](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.5...v2.0.6) - 2019-08-29
### Changed
- Fixed backward compatibility with the WooCommerce prior to 3.2
- Fixed problem in updating shipping information from Packlink

## [v2.0.5](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.5...v2.0.4) - 2019-07-22
### Changed
- Added new registration links
- Fixed some CSS issues

## [v2.0.4](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.4...v2.0.3) - 2019-07-17
### Changed
- Updated to the latest core
- Changed escaping resource URLs
- Fixed sending full shipping address with address 2 part (in Core)
- Enhanced logging
- Added update message mechanism

## [v2.0.3](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.1...v2.0.2) - 2019-07-04
### Changed
- Replaced the core PDF merge library with the one acceptable for WordPress
- Prepared the code for the release

## [v2.0.2](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.2...v2.0.1) - 2019-06-01
### Changed
- Every Packlink API call now has a custom header that identifies the module (CR 14-01)
- Module now supports sending analytics events to the Packlink API (CR 14-02)

## [v2.0.1](https://github.com/logeecom/pl_woocommerce_module/compare/v2.0.1...v2.0.0) - 2019-05-29
### Changed
- Updated to the latest core changes
- Shipment labels are now fetched from Packlink only when order does not have labels set
and shipment status is in one of:
    * READY_TO_PRINT
    * READY_FOR_COLLECTION
    * IN_TRANSIT
    * DELIVERED

## [v2.0.0](https://github.com/logeecom/pl_woocommerce_module/tree/v2.0.0) - 2019-03-11
- First stable release of the new module
