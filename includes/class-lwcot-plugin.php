<?php
/**
 * Frontend runtime for LW Foldora Checkout Order Toggle for WooCommerce.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LoveWoo_Checkout_Order_Toggle_Plugin {
	const SCRIPT_HANDLE = 'lw-foldora-checkout-order-toggle';
	const STYLE_HANDLE  = 'lw-foldora-checkout-order-toggle';

	private static $instance = null;
	private $settings;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		$this->settings = new LoveWoo_Checkout_Order_Toggle_Settings();

		add_filter( 'plugin_action_links_' . plugin_basename( LWCOT_FILE ), array( $this, 'add_plugin_action_links' ) );
		add_action( 'before_woocommerce_init', array( $this, 'declare_hpos_compatibility' ) );
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'plugins_loaded', array( $this, 'init_when_woocommerce_active' ) );
	}

	public function add_plugin_action_links( $links ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return $links;
		}

		$settings_link = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'admin.php?page=lw-foldora-checkout-order-toggle' ) ),
			esc_html__( 'Settings', 'lw-foldora-checkout-order-toggle' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}

	public function load_textdomain() {
		load_plugin_textdomain(
			'lw-foldora-checkout-order-toggle',
			false,
			dirname( plugin_basename( LWCOT_FILE ) ) . '/languages'
		);
	}

	public function declare_hpos_compatibility() {
		if ( ! class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			return;
		}

		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'custom_order_tables',
			LWCOT_FILE,
			true
		);
	}

	public function init_when_woocommerce_active() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'render_missing_woocommerce_notice' ) );
			return;
		}

		$this->settings->init();

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_checkout_assets' ) );
		add_action( 'woocommerce_review_order_before_cart_contents', array( $this, 'render_control_row' ) );
		add_action( 'admin_notices', array( $this, 'render_checkout_block_notice' ) );
	}

	public function render_missing_woocommerce_notice() {
		if ( ! $this->can_view_admin_notice() || ! $this->is_settings_page_screen() ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'LW Foldora Checkout Order Toggle for WooCommerce requires WooCommerce to be installed and active before checkout order detail toggles can be used.', 'lw-foldora-checkout-order-toggle' );
		echo '</p></div>';
	}

	public function enqueue_checkout_assets() {
		if ( ! $this->should_load_on_current_request() || ! $this->settings->is_enabled_for_any_device() ) {
			return;
		}

		$options = $this->settings->get_options();
		$config  = array(
			'deviceVisibility' => array(
				'desktop' => ! empty( $options['enable_desktop'] ),
				'tablet'  => ! empty( $options['enable_tablet'] ),
				'mobile'  => ! empty( $options['enable_mobile'] ),
			),
			'defaultState'     => $options['default_state'],
			'cartUrl'          => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
			'cartText'         => $options['cart_text'],
			'expandText'       => $options['expand_text'],
			'collapseText'     => $options['collapse_text'],
		);

		wp_enqueue_style(
			self::STYLE_HANDLE,
			LWCOT_URL . 'assets/css/frontend.css',
			array(),
			LWCOT_VERSION
		);

		wp_enqueue_script(
			self::SCRIPT_HANDLE,
			LWCOT_URL . 'assets/js/frontend.js',
			array( 'jquery' ),
			LWCOT_VERSION,
			true
		);

		wp_add_inline_script(
			self::SCRIPT_HANDLE,
			'window.LWCOTConfig = window.LWCOTConfig || ' . wp_json_encode( apply_filters( 'lovewoo_checkout_order_toggle_frontend_config', $config, $options ) ) . ';',
			'before'
		);
	}

	public function render_control_row() {
		return;
	}

	public function render_checkout_block_notice() {
		if ( ! $this->can_view_admin_notice() || ! $this->is_settings_page_screen() || ! $this->settings->is_checkout_block_in_use() ) {
			return;
		}

		echo '<div class="notice notice-info"><p>';
		echo esc_html__( 'LW Foldora Checkout Order Toggle for WooCommerce currently supports WooCommerce Classic Checkout. Checkout Block pages are detected and skipped.', 'lw-foldora-checkout-order-toggle' );
		echo '</p></div>';
	}

	private function can_view_admin_notice() {
		return current_user_can( 'manage_woocommerce' ) || current_user_can( 'manage_options' );
	}

	private function is_settings_page_screen() {
		if ( function_exists( 'get_current_screen' ) ) {
			$screen = get_current_screen();

			if ( $screen && in_array( $screen->id, array( 'settings_page_lw-foldora-checkout-order-toggle', 'toplevel_page_lw-foldora-checkout-order-toggle' ), true ) ) {
				return true;
			}
		}

		return false;
	}

	private function should_load_on_current_request() {
		if ( is_admin() || ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
			return false;
		}

		if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
			return false;
		}

		return ! $this->settings->is_checkout_block_in_use();
	}
}
