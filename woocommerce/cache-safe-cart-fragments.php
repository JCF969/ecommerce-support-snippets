<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Dequeue WooCommerce cart fragments on non-eCommerce pages (e.g., blog, landing pages)
 * to eliminate uncached wc-ajax=get_refreshed_fragments bottlenecks.
 */
add_action( 'wp_enqueue_scripts', 'jcf_optimize_wc_cart_fragments', 99 );
function jcf_optimize_wc_cart_fragments() {
    if ( ! function_exists( 'is_woocommerce' ) ) { return; }
    if ( ! is_woocommerce() && ! is_cart() && ! is_checkout() ) {
        wp_dequeue_script( 'wc-cart-fragments' );
    }
}
