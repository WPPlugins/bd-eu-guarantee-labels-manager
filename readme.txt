=== BD EU Guarantee Labels Manager for WooCommerce ===
Contributors: bogastyle
Tags: woocommerce, warranty, guarantee, eu, product-label
Requires at least: 6.0
Tested up to: 7.1
WC requires at least: 5.0
WC tested up to: 11.2.1
Requires PHP: 7.1
Stable tag: 1.1.17
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display a harmonised EU commercial guarantee label on WooCommerce product pages when the manufacturer guarantee is longer than two years.

== Description ==

BD EU Guarantee Labels Manager for WooCommerce displays a compact EU guarantee label on WooCommerce product pages when the manufacturer guarantee is longer than two years. Clicking the compact label opens the full label with the brand, model/SKU and guarantee duration.

== Features ==

* Enter the guarantee duration in the WooCommerce product editor under Product data → General.
* Automatically display the label before the Add to Cart button when the guarantee is longer than two years.
* Automatically detect the product brand from supported brand taxonomies, with the site name as a fallback.
* Keep guarantee values stored in product metadata.

== Installation ==

1. Install and activate WooCommerce.
2. Upload and activate BD EU Guarantee Labels Manager for WooCommerce.
3. Edit a WooCommerce product and open Product data → General.
4. Enter a guarantee duration greater than 2 years in “Manufacturer guarantee (years)”.
5. Save the product. The label is displayed automatically on the product page.

== Frequently Asked Questions ==

= Why is the label not visible? =

The label is displayed only when the guarantee value is greater than two years. Check that the product has a value such as 3, 5 or 10 in the guarantee field.

= Where does the brand name come from? =

The plugin checks supported brand taxonomies, including Perfect WooCommerce Brands (`pwb-brand`) and WooCommerce Brands (`product_brand`). If no brand is found, the site name is used.

= Can I change the label position or print it? =

Configurable placement, shortcode placement, advanced brand settings, Quick Edit, Bulk Edit and A4 printing are available in the Premium edition.

= Are product guarantee values deleted when the plugin is removed? =

No. The plugin does not delete product guarantee metadata when it is deactivated or uninstalled.

== Screenshots ==

1. Manufacturer guarantee field in the WooCommerce product editor.
2. Product SKU field in the WooCommerce product editor.
3. Product brand selection in the WooCommerce product editor.
4. Compact EU guarantee label displayed on the product page.
5. Full harmonised EU guarantee label in the popup window.

== Changelog ==

= 1.1.17 =
* Normalize whole-number guarantee values for display, so values such as 7.0000 appear as 7.
* Fit long brand names and product SKU/model identifiers within the label header to prevent overlap.
* Prepare updated WordPress.org directory assets and screenshots.

= 1.1.16 =
* Updated Free and Premium package documentation and clarified the Free edition feature list.
* Updated translation catalog metadata.

= 1.1.15 =
* Require an active, valid Freemius license when requesting A4 label printing. Frontend labels remain visible regardless of license status.

= 1.1.12 =
* Prepared the Free + Premium integration for Freemius deployment.
* Free edition: product-editor guarantee field and automatic label placement before Add to Cart.
* Premium edition adds advanced editing, configurable placement and A4 printing.

= 1.1.11 =
* Previous Premium release candidate.
