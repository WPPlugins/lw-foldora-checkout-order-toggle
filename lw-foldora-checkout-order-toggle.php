<?php
/**
 * Plugin Name: LW Foldora Checkout Order Toggle for WooCommerce
 * Description: Let shoppers expand or collapse Classic Checkout order details by device while payment information and the place-order button remain visible.
 * Version: 1.0.9
 * Author: LoveWoo
 * Text Domain: lw-foldora-checkout-order-toggle
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 10.8.1
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LWCOT_VERSION', '1.0.9' );
define( 'LWCOT_FILE', __FILE__ );
define( 'LWCOT_PATH', plugin_dir_path( __FILE__ ) );
define( 'LWCOT_URL', plugin_dir_url( __FILE__ ) );

require_once LWCOT_PATH . 'includes/class-lwcot-settings.php';
require_once LWCOT_PATH . 'includes/class-lwcot-plugin.php';

LoveWoo_Checkout_Order_Toggle_Plugin::instance();
