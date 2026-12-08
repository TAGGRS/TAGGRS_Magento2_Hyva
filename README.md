# Taggrs GTM DataLayer for Magento 2 with Hyvä theme
This extension collect eccommerce data from Magento 2 and pushes it to the Google Tag Manager DataLayer.

## Requirements
- [taggrs/magento2-data-layer](https://github.com/TAGGRS/TAGGRS_Magento2) 1.1.0 or higher
- Hyvä theme 1.3 or higher; Hyvä Checkout (Magewire 1 or Magewire/Livewire 3) is supported
- Magento 2.4.7, 2.4.8 or 2.4.9

## Installation
Set your Magento store to maintenance mode.
```bash
bin/magento maintenance:enable
```
Install the extension via composer.
```bash
composer require taggrs/magento2-hyva-data-layer
```
Enable module and perform database upgrade.
```bash
bin/magento setup:upgrade
```
Perform dependency-injection compilation.
```bash
bin/magento setup:di:compile
```
Deploy static content.
```bash
bin/magento setup:static-content:deploy
```
Disable maintenance mode.
```bash
bin/magento maintenance:disable
```

This extension needs no separate configuration from the Taggrs_DataLayer extension. Please refer to the docs of the original extension. 

https://github.com/TAGGRS/TAGGRS_Magento2/blob/main/README.md

## Changelog

### 1.1.0 (2026-12-08)
- Requires `taggrs/magento2-data-layer` 1.1.0 or higher: the add-to-cart observer and the minicart remove plugin now
  use the shared builders of that module (same `item_id` / `item_variant`, price and `value` logic as Luma).
- Hyvä Checkout: `select_promotion`, `add_shipping_info` and `add_payment_info` are detected for Magewire 1 and for
  Magewire / Livewire 3 requests. Also handles `Request` objects passed to `fetch`, a missing `fetch` config and
  double initialisation.
- `add_shipping_info` / `add_payment_info` fire once per checkout, also after a page reload.
- Hyvä 1.5: `select_promotion` on the cart page fires again (the coupon form no longer sends a `remove` field).
- Inline scripts are registered with Hyvä's CSP (`$hyvaCsp`) when available, and still work on older Hyvä versions.
- Tested with Magento 2.4.9, Hyvä 1.5.5 and Magewire 1.13.3; checked against Magento 2.4.7 / Hyvä 1.3.9 / Magewire 1.11.1.

### 1.0.13 (2026-06-23)
- Non-AJAX `add_to_cart` moved to the core module; session data layer only fetched when the `taggrs_dl_pending`
  cookie is set.
- Fixed wrong `item_id` values.

### 1.0.0 – 1.0.1 (2025)
Initial releases.
