<p align="center">
  <a href="https://wordpress.org/plugins/costa-rica-checkout-for-woocommerce/">
    <img src=".wordpress-org/banner-1544x500.png" alt="Costa Rica Checkout for WooCommerce" width="100%">
  </a>
</p>

<h1 align="center">Costa Rica Checkout for WooCommerce</h1>

<p align="center">
  SINPE Móvil payments, Hacienda and BCCR exchange rates, provinces, cantons and districts,<br>
  and ID numbers for WooCommerce stores in Costa Rica. 🇨🇷
</p>

<p align="center">
  <a href="https://wordpress.org/plugins/costa-rica-checkout-for-woocommerce/"><img src="https://img.shields.io/wordpress/plugin/v/costa-rica-checkout-for-woocommerce?label=WordPress.org&logo=wordpress&color=3858e9" alt="WordPress.org version"></a>
  <a href="https://wordpress.org/plugins/costa-rica-checkout-for-woocommerce/"><img src="https://img.shields.io/wordpress/plugin/tested/costa-rica-checkout-for-woocommerce?logo=wordpress" alt="Tested up to"></a>
  <img src="https://img.shields.io/badge/WooCommerce-10.0%2B-96588a?logo=woocommerce&logoColor=white" alt="WooCommerce 10.0+">
  <img src="https://img.shields.io/wordpress/plugin/required-php/costa-rica-checkout-for-woocommerce?logo=php&logoColor=white" alt="PHP 8.1+">
  <a href="https://github.com/arielcr/costa-rica-checkout-for-woocommerce/actions/workflows/ci.yml"><img src="https://github.com/arielcr/costa-rica-checkout-for-woocommerce/actions/workflows/ci.yml/badge.svg?branch=main" alt="CI"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-GPL--2.0--or--later-blue" alt="License: GPL-2.0-or-later"></a>
</p>

<p align="center">
  <a href="https://wordpress.org/plugins/costa-rica-checkout-for-woocommerce/"><b>Download on WordPress.org</b></a>
  ·
  <a href="#features">Features</a>
  ·
  <a href="#screenshots">Screenshots</a>
  ·
  <a href="#for-developers">For developers</a>
  ·
  <a href="#development">Development</a>
</p>

---

## Why

Selling online in Costa Rica with WooCommerce means solving a few things it doesn't ship with:

- Customers pay with **SINPE Móvil**, a bank transfer to a phone number from their bank app.
- Many stores sell in **US dollars**, but SINPE Móvil is paid in **colones** at the exchange rate of the day.
- Addresses use **province, canton and district**, and WooCommerce only knows the provinces.
- **Electronic invoices** need the customer's ID type and number (cédula física, cédula jurídica, DIMEX or NITE).

This plugin brings those together, as modules you turn on or off in **WooCommerce → Settings → Costa Rica**. It's free, with no "Pro" version, no locked features and no tracking.

## Features

### 💸 SINPE Móvil payments

- Manual payment method for the block and classic checkouts: customers pay from their bank app and the store confirms the payment from the order screen.
- Shows the SINPE Móvil number, the account holder, the **exact amount in colones** and the reference on the order received page and in the on-hold email.
- Stores that sell in dollars get the amount in colones at the rate of the day (sell or buy, plus an optional surcharge), rounded up and **frozen in the order**.
- Customers upload the payment receipt (JPG, PNG, WEBP or PDF). Receipts are stored privately, outside the Media Library.
- "Confirm payment" and "Reject payment" buttons in the order, an email to the store when a receipt arrives, and an optional maximum amount per order.

### 💱 Exchange rate

- US dollar buy and sell rates from the **Ministerio de Hacienda** (no credentials), the **Banco Central de Costa Rica** (with your own BCCR token) or a manual rate.
- **Off by default**: no external request until you enable the module. Once on, it updates in the background every 12 hours, and checkout always reads the saved rate.
- Keeps the last good rate if the source fails, and warns the store when the rate gets too old.
- Show it on any page with the `[crkit_exchange_rate]` shortcode or the "Exchange rate (Costa Rica)" block.

### 📍 Provinces, cantons and districts

- The **official 2025 administrative division** (Decreto Ejecutivo 44882-MGP): 7 provinces, 84 cantons and 492 districts.
- Dependent province → canton → district selects in the classic checkout and My Account; a district select for the chosen province in the block checkout.
- The canton is saved as the city and the district code as the postcode, so shipping zones and other plugins keep working with standard address fields.
- Addresses read "District, Canton, Province" in the order screen, emails and My Account.

### 🪪 ID number (cédula)

- ID type and number in both checkouts, checked against the format Hacienda sets for each type (including the alphanumeric cédulas jurídicas announced in 2026).
- Optional, required, or required only when the customer checks **"I need an electronic invoice"**.
- Shown with the billing address everywhere WooCommerce prints it, editable in My Account, and repeated in the order emails when an invoice is requested.
- Ready for e-invoicing plugins through `crkit_get_order_identification()`.

> [!NOTE]
> The plugin does **not** verify SINPE Móvil payments automatically (there is no public API for it) and does **not** issue electronic invoices. It stores what your invoicing plugin needs.

## Screenshots

<table>
  <tr>
    <td width="50%" valign="top"><img src=".wordpress-org/screenshot-1.png" alt="Module toggles"><br><sub>Enable only the modules your store needs.</sub></td>
    <td width="50%" valign="top"><img src=".wordpress-org/screenshot-2.png" alt="Block checkout with SINPE Móvil"><br><sub>Block checkout with SINPE Móvil, the amount in colones and the district.</sub></td>
  </tr>
  <tr>
    <td valign="top"><img src=".wordpress-org/screenshot-3.png" alt="Order received page"><br><sub>Payment steps, the exact amount and the receipt upload.</sub></td>
    <td valign="top"><img src=".wordpress-org/screenshot-4.png" alt="SINPE Móvil box in the order screen"><br><sub>The receipt and the confirm and reject buttons in the order.</sub></td>
  </tr>
  <tr>
    <td valign="top"><img src=".wordpress-org/screenshot-5.png" alt="Exchange rate settings"><br><sub>Exchange rate settings with the current rate and "Update now".</sub></td>
    <td valign="top"><img src=".wordpress-org/screenshot-6.png" alt="ID number in the block checkout"><br><sub>ID type and number, with the electronic invoice checkbox.</sub></td>
  </tr>
  <tr>
    <td valign="top"><img src=".wordpress-org/screenshot-7.png" alt="Classic checkout selects"><br><sub>Dependent province, canton and district selects.</sub></td>
    <td valign="top"><img src=".wordpress-org/screenshot-8.png" alt="Exchange rate on a page"><br><sub>The exchange rate shortcode and block on a page.</sub></td>
  </tr>
</table>

## Requirements

| | Minimum |
|---|---|
| WordPress | 6.7 (the included Spanish translations load from 6.8) |
| WooCommerce | 10.0 |
| PHP | 8.1 |

Works with the block and classic checkouts, and with High-Performance Order Storage (HPOS) on or off. Includes Spanish translations for Costa Rica (es_CR) and Spain (es_ES).

## Installation

1. In WordPress, go to **Plugins → Add New**, search for **Costa Rica Checkout** and install it. You can also [download the zip from WordPress.org](https://wordpress.org/plugins/costa-rica-checkout-for-woocommerce/).
2. Go to **WooCommerce → Settings → Costa Rica** and enable the modules you need. Stores that sell in dollars need the Exchange rate module for SINPE Móvil.
3. Go to **WooCommerce → Settings → Payments → SINPE Móvil**, enter your number and the account holder, and enable the method.

## For developers

Read the customer's ID from your e-invoicing plugin:

```php
$identification = crkit_get_order_identification( $order ); // WC_Order or order ID.

if ( $identification && $identification['electronic_invoice'] ) {
	$type   = $identification['type'];   // 01 física, 02 jurídica, 03 DIMEX, 04 NITE.
	$number = $identification['number']; // No hyphens or spaces.
}
```

Use the exchange rate:

```php
$sell   = crkit_get_exchange_rate( 'sell' );     // ?float, colones per US dollar.
$amount = crkit_convert_to_crc( 49.99, 'USD' );   // ?float, null when no rate is available.
```

<details>
<summary><b>Actions and filters</b></summary>

| Hook | Type | Arguments |
|---|---|---|
| `crkit_sinpe_payment_pending` | action | `$order`, `$quote` |
| `crkit_sinpe_receipt_uploaded` | action | `$order_id`, `$receipt` |
| `crkit_sinpe_payment_confirmed` | action | `$order_id`, `$order` |
| `crkit_sinpe_payment_rejected` | action | `$order_id`, `$order`, `$status` |
| `crkit_exchange_rate_updated` | action | `$rate`, `$previous` |
| `crkit_exchange_rate_update_failed` | action | `$exception`, `$source` |
| `crkit_order_identification_saved` | action | `$data`, `$order` |
| `crkit_customer_district_saved` | action | `$customer`, `$group`, `$location` |
| `crkit_loaded` | action | `$plugin` |
| `crkit_exchange_rate` | filter | `$value`, `$type`, `$rate` |
| `crkit_convert_to_crc` | filter | `$converted`, `$amount`, `$currency`, `$type` |
| `crkit_rate_providers` | filter | `$providers`, `$settings` |
| `crkit_order_identification` | filter | `$data`, `$order` |
| `crkit_registered_modules` | filter | `$modules` |

</details>

The payment instructions and emails are templates: copy them from `templates/` to `your-theme/costa-rica-checkout-for-woocommerce/`, keeping the folder structure, to change them.

## Privacy and external services

The only external requests go to the Ministerio de Hacienda or the BCCR, and only after you enable the Exchange rate module. No customer or order data is sent. Receipts and ID numbers are included in WordPress's personal data export and erasure tools. The [readme](readme.txt) lists each service with its terms and privacy policy.

## Development

You need Node (version in [`.nvmrc`](.nvmrc)), Composer, PHP 8.1+ and Docker.

```bash
git clone https://github.com/arielcr/costa-rica-checkout-for-woocommerce.git
cd costa-rica-checkout-for-woocommerce
nvm use
npm ci && composer install
npm run build
npm run env:start   # WordPress + WooCommerce at http://localhost:8888 (admin / password)
npm run seed        # demo store: products, classic and block checkout pages, sample settings
```

| Command | What it does |
|---|---|
| `composer lint` | PHP_CodeSniffer (WordPress Coding Standards + PHPCompatibilityWP) |
| `composer analyze` | PHPStan, level 6 |
| `npm run lint:js` | ESLint for the JavaScript sources |
| `composer test` | Unit tests (PHPUnit + Brain Monkey) |
| `npm run test:php:integration:storage` | Integration tests on real WordPress and WooCommerce, in the three order storage modes |
| `npm run test:e2e` | End-to-end tests with Playwright |
| `npm run test:e2e:matrix` | The full matrix: PHP 8.1 and 8.3 × colones and dollars × three order storage modes |
| `npm run plugin-check` | WordPress.org Plugin Check on the built package |
| `npm run zip` | Builds the distributable zip |

CI runs the linters, static analysis, unit and integration tests (also on the minimum WordPress and WooCommerce versions) and Plugin Check on every pull request. Pushing a `vX.Y.Z` tag publishes the release to WordPress.org.

Design decisions are recorded in [`docs/DECISIONS.md`](docs/DECISIONS.md) and test evidence in [`docs/TESTING.md`](docs/TESTING.md).

## Contributing

Bug reports and pull requests are welcome. Please [open an issue](https://github.com/arielcr/costa-rica-checkout-for-woocommerce/issues) before larger changes. Commits follow [Conventional Commits](https://www.conventionalcommits.org/), and pull requests need the linters and tests passing.

You can also help translate the plugin on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/costa-rica-checkout-for-woocommerce/).

## License

[GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Made in Costa Rica by [Ariel Orozco](https://profiles.wordpress.org/arielcr/).
