<?php
/**
 * Uninstall cleanup for LW Foldora Checkout Order Toggle for WooCommerce.
 *
 * @package LoveWoo_Checkout_Order_Toggle
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'lovewoo_checkout_order_toggle_options' );
