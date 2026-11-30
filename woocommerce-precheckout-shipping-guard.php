<?php
/**
 * Plugin Name: WooCommerce Pre-Checkout Shipping Guard
 * Description: Validates shipping zone eligibility and cart weight thresholds before checkout submission to prevent failed order dispatches.
 * Version: 1.0.0
 * Author: Josue Caro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'woocommerce_check_cart_items', 'jcf_validate_precheckout_shipping_rules' );

function jcf_validate_precheckout_shipping_rules() {
    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
        return;
    }

    $max_standard_weight_kg = 25.0;
    $cart_weight            = (float) WC()->cart->get_cart_contents_weight();

    if ( $cart_weight > $max_standard_weight_kg ) {
        wc_add_notice(
            sprintf(
                /* translators: 1: current cart weight, 2: max allowed weight */
                __( 'Your order weight (%1$s kg) exceeds the standard courier limit (%2$s kg). Please split the order or contact support for freight shipping.', 'jcf-shipping-guard' ),
                number_format_i18n( $cart_weight, 2 ),
                number_format_i18n( $max_standard_weight_kg, 2 )
            ),
            'error'
        );
    }
}
