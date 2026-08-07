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
	const ADMIN_STYLE       = 'lw-foldora-checkout-order-toggle-admin';
	const ADMIN_SCRIPT      = 'lw-foldora-checkout-order-toggle-admin';

	private $page_hook = '';

	public function init() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	public function add_settings_page() {
		$this->page_hook = add_menu_page(
			__( 'LW Foldora Checkout Order Toggle', 'lw-foldora-checkout-order-toggle' ),
			__( 'LW Foldora Checkout Order Toggle', 'lw-foldora-checkout-order-toggle' ),
			'manage_woocommerce',
			'lw-foldora-checkout-order-toggle',
			array( $this, 'render_settings_page' ),
			$this->get_menu_icon(),
			56
		);
	}

	public function enqueue_admin_assets( $hook_suffix ) {
		if ( $this->page_hook !== $hook_suffix && 'settings_page_lw-foldora-checkout-order-toggle' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			self::ADMIN_STYLE,
			LWCOT_URL . 'assets/admin/settings.css',
			array(),
			LWCOT_VERSION
		);

		wp_enqueue_script(
			self::ADMIN_SCRIPT,
			LWCOT_URL . 'assets/admin/settings.js',
			array(),
			LWCOT_VERSION,
			true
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

		$options = $this->get_options();
		?>
		<div class="wrap lwcot-admin-page">
			<div class="lwcot-admin-shell">
				<div class="lwcot-banner-wrap">
					<img class="lwcot-settings-banner" src="<?php echo esc_url( LWCOT_URL . 'assets/admin/settings-banner-2200x226.png' ); ?>" alt="" width="2200" height="226">
				</div>

				<div class="lwcot-admin-badges" aria-label="<?php echo esc_attr__( 'Plugin status', 'lw-foldora-checkout-order-toggle' ); ?>">
					<span class="lwcot-badge lwcot-badge-green"><span aria-hidden="true">✓</span><?php echo esc_html__( 'Active', 'lw-foldora-checkout-order-toggle' ); ?></span>
					<span class="lwcot-badge lwcot-badge-purple"><span aria-hidden="true">◇</span><?php echo esc_html__( 'HPOS compatible', 'lw-foldora-checkout-order-toggle' ); ?></span>
					<span class="lwcot-badge lwcot-badge-neutral"><?php echo esc_html__( 'Classic Checkout', 'lw-foldora-checkout-order-toggle' ); ?></span>
				</div>

				<form method="post" action="options.php" class="lwcot-settings-form">
					<?php settings_fields( 'lwcot_settings' ); ?>
					<div class="lwcot-settings-workspace">
						<main class="lwcot-settings-main">
							<?php $this->render_device_section( $options ); ?>
							<?php $this->render_behavior_section( $options ); ?>
							<?php $this->render_labels_section( $options ); ?>
							<div class="lwcot-save-row">
								<button type="reset" class="button lwcot-secondary-button" data-lwcot-reset><?php echo esc_html__( 'Restore unsaved changes', 'lw-foldora-checkout-order-toggle' ); ?></button>
								<?php submit_button( __( 'Save settings', 'lw-foldora-checkout-order-toggle' ), 'primary lwcot-save-button', 'submit', false ); ?>
							</div>
						</main>
						<?php $this->render_live_preview( $options ); ?>
					</div>
				</form>

				<?php $this->render_related_plugins(); ?>
				<?php $this->render_footer(); ?>
			</div>
		</div>
		<?php
	}

	private function render_device_section( $options ) {
		?>
		<details class="lwcot-accordion">
			<summary>
				<span class="lwcot-section-index" aria-hidden="true">✓</span>
				<span class="lwcot-section-text">
					<span class="lwcot-section-title"><?php echo esc_html__( 'Device visibility', 'lw-foldora-checkout-order-toggle' ); ?></span>
					<span class="lwcot-section-summary"><?php echo esc_html__( 'Choose where checkout order detail controls appear.', 'lw-foldora-checkout-order-toggle' ); ?></span>
				</span>
				<span class="lwcot-section-status lwcot-status-ready"><?php echo esc_html__( 'Configured', 'lw-foldora-checkout-order-toggle' ); ?></span>
			</summary>
			<div class="lwcot-accordion-body">
				<p class="lwcot-section-description"><?php echo esc_html__( 'Turn the order detail toggle on separately for mobile, tablet, and desktop checkout layouts. The default keeps mobile enabled and larger layouts untouched.', 'lw-foldora-checkout-order-toggle' ); ?></p>
				<div class="lwcot-field-stack">
					<?php
					$this->render_toggle_control( 'enable_mobile', __( 'Mobile', 'lw-foldora-checkout-order-toggle' ), $this->get_field_description( 'enable_mobile' ), ! empty( $options['enable_mobile'] ) );
					$this->render_toggle_control( 'enable_tablet', __( 'Tablet', 'lw-foldora-checkout-order-toggle' ), $this->get_field_description( 'enable_tablet' ), ! empty( $options['enable_tablet'] ) );
					$this->render_toggle_control( 'enable_desktop', __( 'Desktop', 'lw-foldora-checkout-order-toggle' ), $this->get_field_description( 'enable_desktop' ), ! empty( $options['enable_desktop'] ) );
					?>
				</div>
			</div>
		</details>
		<?php
	}

	private function render_behavior_section( $options ) {
		?>
		<details class="lwcot-accordion">
			<summary>
				<span class="lwcot-section-index" aria-hidden="true">✓</span>
				<span class="lwcot-section-text">
					<span class="lwcot-section-title"><?php echo esc_html__( 'Toggle behavior', 'lw-foldora-checkout-order-toggle' ); ?></span>
					<span class="lwcot-section-summary"><?php echo esc_html__( 'Set the initial checkout detail state.', 'lw-foldora-checkout-order-toggle' ); ?></span>
				</span>
				<span class="lwcot-section-status lwcot-status-ready"><?php echo esc_html__( 'Configured', 'lw-foldora-checkout-order-toggle' ); ?></span>
			</summary>
			<div class="lwcot-accordion-body">
				<p class="lwcot-section-description"><?php echo esc_html__( 'Collapsed keeps shoppers closer to shipping, payment, and place-order actions. Expanded shows product rows and subtotal immediately.', 'lw-foldora-checkout-order-toggle' ); ?></p>
				<div class="lwcot-form-row">
					<label for="lwcot_default_state"><?php echo esc_html__( 'Default state', 'lw-foldora-checkout-order-toggle' ); ?></label>
					<select id="lwcot_default_state" name="<?php echo esc_attr( self::OPTION_NAME . '[default_state]' ); ?>">
						<option value="collapsed" <?php selected( $options['default_state'], 'collapsed' ); ?>>
							<?php echo esc_html__( 'Collapsed', 'lw-foldora-checkout-order-toggle' ); ?>
						</option>
						<option value="expanded" <?php selected( $options['default_state'], 'expanded' ); ?>>
							<?php echo esc_html__( 'Expanded', 'lw-foldora-checkout-order-toggle' ); ?>
						</option>
					</select>
				</div>
			</div>
		</details>
		<?php
	}

	private function render_labels_section( $options ) {
		?>
		<details class="lwcot-accordion">
			<summary>
				<span class="lwcot-section-index" aria-hidden="true">✓</span>
				<span class="lwcot-section-text">
					<span class="lwcot-section-title"><?php echo esc_html__( 'Button labels', 'lw-foldora-checkout-order-toggle' ); ?></span>
					<span class="lwcot-section-summary"><?php echo esc_html__( 'Edit the customer-facing checkout toggle text.', 'lw-foldora-checkout-order-toggle' ); ?></span>
				</span>
				<span class="lwcot-section-status lwcot-status-ready"><?php echo esc_html__( 'Configured', 'lw-foldora-checkout-order-toggle' ); ?></span>
			</summary>
			<div class="lwcot-accordion-body">
				<p class="lwcot-section-description"><?php echo esc_html__( 'These labels appear only when the toggle is enabled for the shopper device. Keep them short so the checkout controls stay compact.', 'lw-foldora-checkout-order-toggle' ); ?></p>
				<?php
				$this->render_text_control( 'expand_text', __( 'Toggle label when collapsed', 'lw-foldora-checkout-order-toggle' ), $options['expand_text'] );
				$this->render_text_control( 'collapse_text', __( 'Toggle label when expanded', 'lw-foldora-checkout-order-toggle' ), $options['collapse_text'] );
				$this->render_text_control( 'cart_text', __( 'Back to cart label', 'lw-foldora-checkout-order-toggle' ), $options['cart_text'] );
				?>
			</div>
		</details>
		<?php
	}

	private function render_live_preview( $options ) {
		$is_expanded = 'expanded' === $options['default_state'];
		?>
		<aside class="lwcot-live-preview" aria-labelledby="lwcot-preview-title">
			<div class="lwcot-preview-header">
				<h2 id="lwcot-preview-title"><?php echo esc_html__( 'Live preview', 'lw-foldora-checkout-order-toggle' ); ?></h2>
				<span class="lwcot-preview-sync"><span aria-hidden="true"></span><?php echo esc_html__( 'Synced with settings', 'lw-foldora-checkout-order-toggle' ); ?></span>
			</div>
			<p class="lwcot-preview-intro"><?php echo esc_html__( 'The preview below shows the actual plugin output and updates as settings change.', 'lw-foldora-checkout-order-toggle' ); ?></p>
			<div
				class="lwcot-preview-stage<?php echo $is_expanded ? ' is-expanded' : ''; ?>"
				data-lwcot-preview
				data-on-label="<?php echo esc_attr__( 'On', 'lw-foldora-checkout-order-toggle' ); ?>"
				data-off-label="<?php echo esc_attr__( 'Off', 'lw-foldora-checkout-order-toggle' ); ?>"
				data-collapsed-label="<?php echo esc_attr__( 'Collapsed', 'lw-foldora-checkout-order-toggle' ); ?>"
				data-expanded-label="<?php echo esc_attr__( 'Expanded', 'lw-foldora-checkout-order-toggle' ); ?>"
				data-default-expand="<?php echo esc_attr__( 'View order details', 'lw-foldora-checkout-order-toggle' ); ?>"
				data-default-collapse="<?php echo esc_attr__( 'Hide order details', 'lw-foldora-checkout-order-toggle' ); ?>"
				data-default-cart="<?php echo esc_attr__( 'Back to cart', 'lw-foldora-checkout-order-toggle' ); ?>"
			>
				<div class="lwcot-preview-devices" aria-label="<?php echo esc_attr__( 'Device visibility', 'lw-foldora-checkout-order-toggle' ); ?>">
				<?php $this->render_preview_device( 'mobile', __( 'Mobile', 'lw-foldora-checkout-order-toggle' ), ! empty( $options['enable_mobile'] ) ); ?>
				<?php $this->render_preview_device( 'tablet', __( 'Tablet', 'lw-foldora-checkout-order-toggle' ), ! empty( $options['enable_tablet'] ) ); ?>
				<?php $this->render_preview_device( 'desktop', __( 'Desktop', 'lw-foldora-checkout-order-toggle' ), ! empty( $options['enable_desktop'] ) ); ?>
			</div>

				<div class="lwcot-preview-controls">
					<span class="lwcot-preview-cart"><span aria-hidden="true">←</span><span data-lwcot-preview-cart-text><?php echo esc_html( $options['cart_text'] ); ?></span></span>
					<button type="button" class="lwcot-preview-toggle" aria-expanded="<?php echo $is_expanded ? 'true' : 'false'; ?>" data-lwcot-preview-toggle>
						<span data-lwcot-preview-toggle-text><?php echo esc_html( $is_expanded ? $options['collapse_text'] : $options['expand_text'] ); ?></span>
						<span aria-hidden="true" data-lwcot-preview-arrow><?php echo $is_expanded ? '↑' : '↓'; ?></span>
					</button>
				</div>

				<div class="lwcot-preview-order">
					<div class="lwcot-preview-order-head">
						<strong><?php echo esc_html__( 'Order details', 'lw-foldora-checkout-order-toggle' ); ?></strong>
						<span data-lwcot-preview-state><?php echo esc_html( $is_expanded ? __( 'Expanded', 'lw-foldora-checkout-order-toggle' ) : __( 'Collapsed', 'lw-foldora-checkout-order-toggle' ) ); ?></span>
					</div>
					<div class="lwcot-preview-order-row lwcot-preview-detail-row" data-lwcot-preview-detail><span><?php echo esc_html__( 'Sample product', 'lw-foldora-checkout-order-toggle' ); ?></span><strong>NT$1,700</strong></div>
					<div class="lwcot-preview-order-row lwcot-preview-detail-row" data-lwcot-preview-detail><span><?php echo esc_html__( 'Subtotal', 'lw-foldora-checkout-order-toggle' ); ?></span><strong>NT$1,700</strong></div>
					<div class="lwcot-preview-order-row"><span><?php echo esc_html__( 'Shipping', 'lw-foldora-checkout-order-toggle' ); ?></span><strong>NT$80</strong></div>
					<div class="lwcot-preview-order-row"><span><?php echo esc_html__( 'Discount', 'lw-foldora-checkout-order-toggle' ); ?></span><strong>-NT$100</strong></div>
					<div class="lwcot-preview-order-row lwcot-preview-total"><span><?php echo esc_html__( 'Order total', 'lw-foldora-checkout-order-toggle' ); ?></span><strong>NT$1,680</strong></div>
				</div>
				<p class="lwcot-preview-safe-note"><?php echo esc_html__( 'Shipping, discounts, totals, payment methods, and place-order actions remain visible.', 'lw-foldora-checkout-order-toggle' ); ?></p>
			</div>
			<div class="lwcot-preview-proof">
				<strong><?php echo esc_html__( 'The actual checkout collapse state', 'lw-foldora-checkout-order-toggle' ); ?></strong>
				<p><?php echo esc_html__( 'Device visibility, the initial state, and button label changes are reflected in this order detail preview.', 'lw-foldora-checkout-order-toggle' ); ?></p>
			</div>
		</aside>
		<?php
	}

	private function render_preview_device( $key, $label, $enabled ) {
		?>
		<span class="lwcot-preview-device<?php echo $enabled ? '' : ' is-off'; ?>" data-lwcot-preview-device="<?php echo esc_attr( $key ); ?>">
			<strong><?php echo esc_html( $label ); ?></strong>
			<span data-lwcot-preview-device-state><?php echo esc_html( $enabled ? __( 'On', 'lw-foldora-checkout-order-toggle' ) : __( 'Off', 'lw-foldora-checkout-order-toggle' ) ); ?></span>
		</span>
		<?php
	}

	private function render_related_plugins() {
		$plugins = array(
			array(
				'name'        => __( 'Postcode Autofill', 'lw-foldora-checkout-order-toggle' ),
				'description' => __( 'Automatically complete checkout addresses.', 'lw-foldora-checkout-order-toggle' ),
				'icon'        => 'related-postcode.gif',
				'url'         => 'https://wordpress.org/plugins/lw-postcode-autofill/',
			),
			array(
				'name'        => __( 'RunningCart Progress Bar', 'lw-foldora-checkout-order-toggle' ),
				'description' => __( 'Show free-shipping progress clearly.', 'lw-foldora-checkout-order-toggle' ),
				'icon'        => 'related-runningcart.png',
				'url'         => 'https://wordpress.org/plugins/lw-runningcart-progress-bar/',
			),
			array(
				'name'        => __( 'Mobile Sticky Product Selector', 'lw-foldora-checkout-order-toggle' ),
				'description' => __( 'Help shoppers select options and buy faster.', 'lw-foldora-checkout-order-toggle' ),
				'icon'        => 'related-speedy.gif',
				'url'         => 'https://wordpress.org/plugins/lw-mobile-sticky-product-selector/',
			),
		);
		?>
		<section class="lwcot-related-plugins" aria-labelledby="lwcot-related-title">
			<div class="lwcot-related-header">
				<h2 id="lwcot-related-title"><?php echo esc_html__( 'Related plugins', 'lw-foldora-checkout-order-toggle' ); ?></h2>
				<p><?php echo esc_html__( 'Extend checkout, shipping, and conversion tools for your store.', 'lw-foldora-checkout-order-toggle' ); ?></p>
			</div>
			<div class="lwcot-related-grid">
				<?php foreach ( $plugins as $plugin ) : ?>
					<article class="lwcot-related-card">
						<span class="lwcot-related-icon"><img src="<?php echo esc_url( LWCOT_URL . 'assets/admin/' . $plugin['icon'] ); ?>" alt=""></span>
						<span class="lwcot-related-copy"><strong><?php echo esc_html( $plugin['name'] ); ?></strong><small><?php echo esc_html( $plugin['description'] ); ?></small></span>
						<a href="<?php echo esc_url( $plugin['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'View plugin ↗', 'lw-foldora-checkout-order-toggle' ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}

	private function render_footer() {
		?>
		<footer class="lwcot-settings-footer">
			<span><strong><?php echo esc_html__( 'Need help?', 'lw-foldora-checkout-order-toggle' ); ?></strong> <?php echo esc_html__( 'Support email:', 'lw-foldora-checkout-order-toggle' ); ?> <a href="<?php echo esc_url( 'mailto:info@lovewoo.tw' ); ?>">info@lovewoo.tw</a></span>
			<span><?php echo esc_html__( 'LW Foldora Checkout Order Toggle for WooCommerce works with WooCommerce Classic Checkout.', 'lw-foldora-checkout-order-toggle' ); ?></span>
			<span><?php echo esc_html__( 'Copyright © LoveWoo. All rights reserved.', 'lw-foldora-checkout-order-toggle' ); ?></span>
		</footer>
		<?php
	}

	private function render_toggle_control( $key, $label, $description, $checked ) {
		$field_id = 'lwcot_' . $key;
		?>
		<div class="lwcot-toggle-row">
			<div>
				<label class="lwcot-toggle-title" for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $label ); ?></label>
				<p><?php echo esc_html( $description ); ?></p>
			</div>
			<label class="lwcot-switch" aria-label="<?php echo esc_attr( $label ); ?>">
				<input id="<?php echo esc_attr( $field_id ); ?>" type="checkbox" name="<?php echo esc_attr( self::OPTION_NAME . '[' . $key . ']' ); ?>" value="1" <?php checked( $checked, true ); ?>>
				<span></span>
			</label>
		</div>
		<?php
	}

	private function render_text_control( $key, $label, $value ) {
		$field_id = 'lwcot_' . $key;
		?>
		<div class="lwcot-form-row">
			<label for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $label ); ?></label>
			<input id="<?php echo esc_attr( $field_id ); ?>" type="text" name="<?php echo esc_attr( self::OPTION_NAME . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text">
		</div>
		<?php
	}

	private function get_menu_icon() {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none"><rect x="3" y="4" width="14" height="12" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M6 8h8M6 11h5M13.5 11.5l1.6 1.6 1.6-1.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';

		return 'data:image/svg+xml;base64,' . base64_encode( $svg );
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
