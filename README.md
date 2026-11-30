# E-Commerce Technical Support & Maintenance Snippets

Production-tested utilities for **WooCommerce** and **Shopify (Liquid)** storefronts, focused on pre-checkout validation, cache-safe AJAX optimization, and defensive theme overrides.

## Structure
- `woocommerce/precheckout-shipping-guard.php`: Blocks checkout submission when cart weight exceeds standard courier thresholds.
- `woocommerce/cache-safe-cart-fragments.php`: Dequeues `wc-cart-fragments` on static non-shop pages to reduce uncached `admin-ajax.php` / `wc-ajax` TTFB spikes.
- `shopify-liquid/pre-checkout-shipping-estimator.liquid`: Dynamic Liquid cart progress bar & pre-checkout shipping threshold notice.
