<?php
/**
 * Settings page for LW Foldora Checkout Order Toggle for WooCommerce.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LoveWoo_Checkout_Order_Toggle_Settings {
	const OPTION_NAME       = 'lovewoo_checkout_order_toggle_options';
	const LEGACY_OPTION     = 'lwcdt_options';
	const LEGACY_OPTION_ALT = 'lovewoo_checkout_detail_toggle_options';

	public function init() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	public function add_settings_page() {
		add_options_page(
			__( 'LW Foldora Checkout Order Toggle', 'lw-foldora-checkout-order-toggle' ),
			__( 'LW Foldora Checkout Order Toggle', 'lw-foldora-checkout-order-toggle' ),
			'manage_woocommerce',
			'lw-foldora-checkout-order-toggle',
			array( $this, 'render_settings_page' )
		);
	}

	public function register_settings() {
		register_setting(
			'lwcot_settings',
			self::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_options' ),
				'default'           => $this->get_defaults(),
			)
		);

		add_settings_section(
			'lwcot_device_visibility',
			__( 'Device visibility', 'lw-foldora-checkout-order-toggle' ),
			array( $this, 'render_section_description' ),
			'lw-foldora-checkout-order-toggle'
		);

		$fields = array(
			'enable_mobile'  => __( 'Mobile', 'lw-foldora-checkout-order-toggle' ),
			'enable_tablet'  => __( 'Tablet', 'lw-foldora-checkout-order-toggle' ),
			'enable_desktop' => __( 'Desktop', 'lw-foldora-checkout-order-toggle' ),
			'default_state'  => __( 'Default state', 'lw-foldora-checkout-order-toggle' ),
			'expand_text'    => __( 'Toggle label when collapsed', 'lw-foldora-checkout-order-toggle' ),
			'collapse_text'  => __( 'Toggle label when expanded', 'lw-foldora-checkout-order-toggle' ),
			'cart_text'      => __( 'Back to cart label', 'lw-foldora-checkout-order-toggle' ),
		);

		foreach ( $fields as $key => $label ) {
			add_settings_field(
				'lwcot_' . $key,
				$label,
				array( $this, 'render_field' ),
				'lw-foldora-checkout-order-toggle',
				'lwcot_device_visibility',
				array( 'key' => $key )
			);
		}
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'LW Foldora Checkout Order Toggle', 'lw-foldora-checkout-order-toggle' ); ?></h1>
			<p class="description">
				<?php echo esc_html__( 'A handy tool that collapses checkout order details with one click while keeping shipping methods, discounts, totals, payment methods, and the place order button visible, helping customers reach the checkout area faster with a shorter layout.', 'lw-foldora-checkout-order-toggle' ); ?>
			</p>
			<p class="description">
				<?php echo esc_html__( 'You can choose whether the toggle appears on mobile, tablet, or desktop layouts. The plugin does not modify payment processing, shipping calculations, coupons, order creation, or WooCommerce templates.', 'lw-foldora-checkout-order-toggle' ); ?>
			</p>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'lwcot_settings' );
				do_settings_sections( 'lw-foldora-checkout-order-toggle' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public function render_section_description() {
		echo '<p>';
		echo esc_html__( 'Choose which device layouts should show the order detail toggle. This version is focused on WooCommerce Classic Checkout.', 'lw-foldora-checkout-order-toggle' );
		echo '</p>';
	}

	public function render_field( $args ) {
		$key     = isset( $args['key'] ) ? $args['key'] : '';
		$options = $this->get_options();
		$name    = self::OPTION_NAME . '[' . $key . ']';

		if ( in_array( $key, array( 'enable_desktop', 'enable_tablet', 'enable_mobile' ), true ) ) {
			printf(
				'<label><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label>',
				esc_attr( $name ),
				checked( ! empty( $options[ $key ] ), true, false ),
				esc_html( $this->get_field_description( $key ) )
			);
			return;
		}

		if ( 'default_state' === $key ) {
			?>
			<select name="<?php echo esc_attr( $name ); ?>">
				<option value="collapsed" <?php selected( $options['default_state'], 'collapsed' ); ?>>
					<?php echo esc_html__( 'Collapsed', 'lw-foldora-checkout-order-toggle' ); ?>
				</option>
				<option value="expanded" <?php selected( $options['default_state'], 'expanded' ); ?>>
					<?php echo esc_html__( 'Expanded', 'lw-foldora-checkout-order-toggle' ); ?>
				</option>
			</select>
			<?php
			return;
		}

		printf(
			'<input type="text" name="%1$s" value="%2$s" class="regular-text">',
			esc_attr( $name ),
			esc_attr( $options[ $key ] )
		);
	}

	public function sanitize_options( $input ) {
		$input    = is_array( $input ) ? wp_unslash( $input ) : array();
		$defaults = $this->get_defaults();

		$default_state = isset( $input['default_state'] ) ? sanitize_key( $input['default_state'] ) : $defaults['default_state'];
		if ( ! in_array( $default_state, array( 'collapsed', 'expanded' ), true ) ) {
			$default_state = $defaults['default_state'];
		}

		return array(
			'enable_desktop' => empty( $input['enable_desktop'] ) ? 0 : 1,
			'enable_tablet'  => empty( $input['enable_tablet'] ) ? 0 : 1,
			'enable_mobile'  => empty( $input['enable_mobile'] ) ? 0 : 1,
			'default_state'  => $default_state,
			'expand_text'    => $this->sanitize_label( isset( $input['expand_text'] ) ? $input['expand_text'] : $defaults['expand_text'], $defaults['expand_text'] ),
			'collapse_text'  => $this->sanitize_label( isset( $input['collapse_text'] ) ? $input['collapse_text'] : $defaults['collapse_text'], $defaults['collapse_text'] ),
			'cart_text'      => $this->sanitize_label( isset( $input['cart_text'] ) ? $input['cart_text'] : $defaults['cart_text'], $defaults['cart_text'] ),
		);
	}

	public function get_options() {
		$options = get_option( self::OPTION_NAME, null );
		if ( ! is_array( $options ) ) {
			$options = $this->get_legacy_options();
		}

		return wp_parse_args( is_array( $options ) ? $options : array(), $this->get_defaults() );
	}

	public function get_defaults() {
		$defaults = array(
			'enable_desktop' => 0,
			'enable_tablet'  => 0,
			'enable_mobile'  => 1,
			'default_state'  => 'collapsed',
			'expand_text'    => __( 'View order details', 'lw-foldora-checkout-order-toggle' ),
			'collapse_text'  => __( 'Hide order details', 'lw-foldora-checkout-order-toggle' ),
			'cart_text'      => __( 'Back to cart', 'lw-foldora-checkout-order-toggle' ),
		);

		return apply_filters( 'lovewoo_checkout_order_toggle_default_options', $defaults );
	}

	public function is_enabled_for_any_device() {
		$options = $this->get_options();

		return ! empty( $options['enable_desktop'] ) || ! empty( $options['enable_tablet'] ) || ! empty( $options['enable_mobile'] );
	}

	public function is_checkout_block_in_use() {
		if ( ! function_exists( 'wc_get_page_id' ) || ! function_exists( 'has_block' ) ) {
			return false;
		}

		$checkout_page_id = wc_get_page_id( 'checkout' );
		if ( $checkout_page_id <= 0 ) {
			return false;
		}

		return has_block( 'woocommerce/checkout', $checkout_page_id );
	}

	private function get_legacy_options() {
		$legacy = get_option( self::LEGACY_OPTION, null );
		if ( ! is_array( $legacy ) ) {
			$legacy = get_option( self::LEGACY_OPTION_ALT, null );
		}

		if ( ! is_array( $legacy ) ) {
			return array();
		}

		return array(
			'enable_desktop' => 0,
			'enable_tablet'  => 0,
			'enable_mobile'  => isset( $legacy['enabled'] ) ? ( empty( $legacy['enabled'] ) ? 0 : 1 ) : 1,
			'default_state'  => isset( $legacy['default_state'] ) ? sanitize_key( $legacy['default_state'] ) : 'collapsed',
			'expand_text'    => isset( $legacy['expand_text'] ) ? $legacy['expand_text'] : __( 'View order details', 'lw-foldora-checkout-order-toggle' ),
			'collapse_text'  => isset( $legacy['collapse_text'] ) ? $legacy['collapse_text'] : __( 'Hide order details', 'lw-foldora-checkout-order-toggle' ),
			'cart_text'      => isset( $legacy['cart_text'] ) ? $legacy['cart_text'] : __( 'Back to cart', 'lw-foldora-checkout-order-toggle' ),
		);
	}

	private function get_field_description( $key ) {
		$descriptions = array(
			'enable_mobile'  => __( 'Show the order detail toggle on mobile checkout layouts.', 'lw-foldora-checkout-order-toggle' ),
			'enable_tablet'  => __( 'Show the order detail toggle on tablet checkout layouts.', 'lw-foldora-checkout-order-toggle' ),
			'enable_desktop' => __( 'Show the order detail toggle on desktop checkout layouts.', 'lw-foldora-checkout-order-toggle' ),
		);

		return isset( $descriptions[ $key ] ) ? $descriptions[ $key ] : '';
	}

	private function sanitize_label( $value, $fallback ) {
		$value = sanitize_text_field( $value );

		return '' === $value ? $fallback : $value;
	}
}
