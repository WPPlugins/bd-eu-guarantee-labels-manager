# BD EU Guarantee Labels Manager for WooCommerce — Free edition

## What it does

Displays a harmonised EU commercial guarantee label on WooCommerce product pages when the entered manufacturer guarantee is longer than two years. The compact label opens a larger view with brand, model/SKU and guarantee duration.

## Setup

1. Activate WooCommerce and BD EU Guarantee Labels Manager for WooCommerce.
2. Edit a product and open **Product data → General**.
3. Enter the guarantee in **Manufacturer guarantee (years)** (for example, `3`, `5`, `10` or `2.5`).
4. Save the product. The label is displayed automatically before the Add to cart button.

## Brand detection

The plugin checks the PWB (`pwb-brand`) taxonomy first. If no brand is assigned there, it checks the standard WooCommerce Brands (`product_brand`) taxonomy. If neither provides a brand, the site name is used.

## Limitations

The Free edition does not include Quick Edit, Bulk Edit, configurable label positions, configurable brand sources, shortcode placement or label printing.

Guarantee values are stored in product meta under `_garan_guarantee_years`. The plugin does not delete product data on deactivation or uninstall.
