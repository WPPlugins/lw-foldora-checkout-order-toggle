<?php
/**
 * LoveWoo plugin catalog displayed below the settings form.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lwcot_catalog_filters = array(
	'all'    => __( 'All', 'lw-foldora-checkout-order-toggle' ),
	'free'   => __( 'Free', 'lw-foldora-checkout-order-toggle' ),
	'hybrid' => __( 'Free with Pro upgrade', 'lw-foldora-checkout-order-toggle' ),
	'pro'    => __( 'Pro', 'lw-foldora-checkout-order-toggle' ),
);

$lwcot_catalog_site       = 'https://lovewoo.tw/';
$lwcot_catalog_directory  = 'https://wordpress.org/plugins/';
$lwcot_catalog_brand      = __( 'LoveWoo website', 'lw-foldora-checkout-order-toggle' );
$lwcot_catalog_image_base = LWCOT_URL . 'assets/admin/catalog/';
$lwcot_catalog_entries    = array(
	array( 'free', 'postcode-autofill', __( 'Postcode Autofill', 'lw-foldora-checkout-order-toggle' ), $lwcot_catalog_directory . 'lw-postcode-autofill/' ),
	array( 'free', 'runningcart', __( 'RunningCart Progress Bar', 'lw-foldora-checkout-order-toggle' ), $lwcot_catalog_directory . 'lw-runningcart-progress-bar/' ),
	array( 'free', 'foldora-checkout-order-toggle', __( 'Foldora Checkout Order Toggle', 'lw-foldora-checkout-order-toggle' ), $lwcot_catalog_directory . 'lw-foldora-checkout-order-toggle/' ),
	array( 'hybrid', 'mobile-sticky-product-selector', __( 'Mobile Sticky Product Selector', 'lw-foldora-checkout-order-toggle' ), $lwcot_catalog_directory . 'lw-mobile-sticky-product-selector/' ),
	array( 'hybrid', 'upsell-combo', __( 'Upsell Combo', 'lw-foldora-checkout-order-toggle' ), '' ),
	array( 'hybrid', 'ab-testing', __( 'A/B Testing', 'lw-foldora-checkout-order-toggle' ), '' ),
	array( 'hybrid', 'cvs-pickup', __( 'CVS Pickup', 'lw-foldora-checkout-order-toggle' ), '' ),
	array( 'hybrid', 'fast-login', __( 'Fast Login', 'lw-foldora-checkout-order-toggle' ), '' ),
	array( 'hybrid', 'sales-popup', __( 'Sales Popup', 'lw-foldora-checkout-order-toggle' ), '' ),
	array( 'pro', 'line-pay-pro', 'LINE Pay Pro', $lwcot_catalog_site ),
	array( 'pro', 'payuni-payment-pro', 'PAYUNi Payment Pro', $lwcot_catalog_site ),
	array( 'pro', 'tappay-apple-pay-pro', 'TapPay Apple Pay Pro', $lwcot_catalog_site ),
);
?>
<section class="lwcot-catalog" aria-labelledby="lwcot-catalog-heading">
	<div class="lwcot-catalog-head">
		<h2 id="lwcot-catalog-heading"><?php echo esc_html__( 'LoveWoo plugin catalog', 'lw-foldora-checkout-order-toggle' ); ?></h2>
		<span><?php echo esc_html__( 'Click to enlarge', 'lw-foldora-checkout-order-toggle' ); ?></span>
	</div>
	<div class="lwcot-catalog-filters" role="group" aria-label="<?php echo esc_attr__( 'Filter by edition', 'lw-foldora-checkout-order-toggle' ); ?>" hidden>
		<?php foreach ( $lwcot_catalog_filters as $lwcot_catalog_edition => $lwcot_catalog_filter_label ) : ?>
			<button type="button" data-lwcot-catalog-filter="<?php echo esc_attr( $lwcot_catalog_edition ); ?>" aria-pressed="<?php echo 'all' === $lwcot_catalog_edition ? 'true' : 'false'; ?>"><?php echo esc_html( $lwcot_catalog_filter_label ); ?></button>
		<?php endforeach; ?>
	</div>
	<div class="lwcot-catalog-grid">
		<?php foreach ( $lwcot_catalog_entries as list( $lwcot_catalog_edition, $lwcot_catalog_artwork, $lwcot_catalog_title, $lwcot_catalog_destination ) ) : ?>
			<?php
			$lwcot_catalog_image      = $lwcot_catalog_image_base . $lwcot_catalog_artwork . '-mini-banner.webp';
			$lwcot_catalog_link_label = 'pro' === $lwcot_catalog_edition ? $lwcot_catalog_brand : 'WordPress.org';
			?>
			<article class="lwcot-catalog-entry" data-lwcot-catalog-edition="<?php echo esc_attr( $lwcot_catalog_edition ); ?>">
				<a class="lwcot-catalog-image" href="<?php echo esc_url( $lwcot_catalog_image ); ?>" data-lwcot-catalog-artwork>
					<img src="<?php echo esc_url( $lwcot_catalog_image ); ?>" alt="<?php echo esc_attr( $lwcot_catalog_title ); ?>" width="600" height="300" loading="lazy" decoding="async">
				</a>
				<?php if ( $lwcot_catalog_destination ) : ?>
					<a class="lwcot-catalog-link" href="<?php echo esc_url( $lwcot_catalog_destination ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $lwcot_catalog_title . ' · ' . $lwcot_catalog_link_label ); ?>"><?php echo esc_html( $lwcot_catalog_link_label ); ?> <span aria-hidden="true">↗</span></a>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>
	<dialog class="lwcot-catalog-dialog" aria-labelledby="lwcot-catalog-dialog-title">
		<div class="lwcot-catalog-dialog-head">
			<h2 id="lwcot-catalog-dialog-title"></h2>
			<form method="dialog">
				<button class="button lwcot-catalog-close" aria-label="<?php echo esc_attr__( 'Close image', 'lw-foldora-checkout-order-toggle' ); ?>" autofocus><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button>
			</form>
		</div>
		<img alt="" width="600" height="300">
	</dialog>
</section>
