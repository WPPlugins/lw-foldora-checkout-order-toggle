=== LW Foldora Checkout Order Toggle for WooCommerce ===
Contributors: lovewoo
Tags: woocommerce, checkout, order review, checkout optimization, mobile checkout
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.0.9
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let shoppers expand or collapse Classic Checkout order details by device while payment information and the place-order button remain visible.

== Description ==

= A cleaner order summary helps customers complete checkout faster. =

LW Foldora Checkout Order Toggle for WooCommerce lets shoppers expand or collapse Classic Checkout order details by device while keeping payment information and the place-order button visible.

The plugin is designed for Classic Checkout. It adds a small order detail toggle control around the checkout order review table and can hide product detail rows, the order review table header, and the cart subtotal row while preserving shipping rows, coupon rows, fee rows, the order total, payment methods, terms, and the place-order button.

Store owners can choose whether the toggle controls are enabled on desktop, tablet, and mobile layouts. The default setup keeps desktop and tablet layouts unchanged while enabling the toggle on mobile checkout layouts.

This plugin does not replace WooCommerce checkout templates and does not modify checkout submit, order creation, shipping calculation, coupon handling, order status, payment methods, or payment lifecycle.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`.
2. Activate `LW Foldora Checkout Order Toggle for WooCommerce`.
3. Open LW Foldora Checkout Order Toggle from the WordPress admin menu.
4. Choose the device layouts that should show checkout order detail toggle controls.

== Frequently Asked Questions ==

= Does this plugin support WooCommerce Checkout Block? =

No. This version is focused on WooCommerce Classic Checkout. Checkout Block pages are detected and skipped.

= Does this plugin change payment, shipping, or order creation? =

No. The plugin only changes the visibility of selected order review rows in the browser. It does not change checkout submission, payment processing, shipping calculation, coupon handling, order status, or order meta.

= Which rows can be collapsed? =

The plugin can collapse the order review table header, product item rows, and the cart subtotal row. Shipping, coupon, fee, and order total rows remain visible.

= What are the default device settings? =

Desktop is off, tablet is off, and mobile is on. This keeps larger checkout layouts unchanged by default.

== Screenshots ==

1. Live mobile Classic Checkout demo: tap the control to expand and collapse product details while shipping, totals, payment, and the place-order action remain available.
2. Settings preview: choose where the toggle appears and how order details are displayed by default.
3. Expanded and collapsed order details side by side, with shipping, the total, payment, and the place-order button visible in both states.

== Changelog ==

= 1.0.9 =
* Groups device visibility, default state, and customer-facing labels into one compact order-detail toggle panel.
* Updates the Traditional Chinese plugin description and settings interface.
* Adds the LoveWoo plugin catalog with local artwork, edition filters, and accessible image previews.
* Refreshes the plugin icon and adds two screenshots.
* Keeps the Classic Checkout frontend toggle, payment, shipping, coupon, order, HPOS, and template behavior unchanged.

= 1.0.8 =
* Localizes the installed-plugin name, description, admin menu, settings interface, and related-plugin names according to the WordPress user language.
* Keeps Traditional Chinese and English interfaces single-language instead of showing bilingual copy.
* Uses one privacy-safe animated Classic Checkout demonstration for the actual expand-and-collapse behavior.
* Keeps the approved LoveWoo settings layout, live preview, related-plugin area, and support footer consistent with RunningCart.
* Preserves WooCommerce checkout submission, payment processing, shipping calculations, coupon handling, order creation, order status, order meta, HPOS behavior, and templates.

= 1.0.7 =
* Updates the settings page to the approved LoveWoo interface with a synchronized live preview, Classic Checkout status, related public plugins, and support footer.
* Rebuilds the bundled Traditional Chinese translation catalog with correct UTF-8 encoding.
* Keeps all existing settings and Classic Checkout behavior unchanged.
* Does not modify WooCommerce checkout submission, payment processing, shipping calculations, coupon handling, order creation, order status, order meta, HPOS behavior, or templates.

= 1.0.6 =
* Refreshes the packaged admin settings interface for beta and WordPress.org distribution.
* Removes obsolete Traditional Chinese intro text from bundled translation files.
* Does not modify WooCommerce checkout submission, payment processing, shipping calculations, coupon handling, order creation, order status, order meta, or templates.

= 1.0.5 =
* Adds a Settings shortcut link to the plugin row in the WordPress Plugins screen.
* Does not modify WooCommerce checkout submission, payment processing, shipping calculations, coupon handling, order creation, order status, order meta, or templates.

= 1.0.4 =
* Removes the extra introductory paragraph from the admin settings page.
* Reinforces the narrower settings-column width in the admin settings page.
* Does not modify WooCommerce checkout submission, payment processing, shipping calculations, coupon handling, order creation, order status, order meta, or templates.

= 1.0.3 =
* Refreshes the admin settings stylesheet version so WordPress admin pages load the narrower settings-column layout consistently.
* Reinforces the settings page column width without changing checkout behavior.
* Does not modify WooCommerce checkout submission, payment processing, shipping calculations, coupon handling, order creation, order status, order meta, or templates.

= 1.0.2 =
* Refreshes the admin settings page with the shared LoveWoo visual style, including a 2200 x 226 settings banner.
* Adds compact accordion rows with aligned green check badges and a narrower settings column for easier scanning.
* Removes the settings-page preview panel and Pro teaser from this free-plugin interface.
* Does not modify WooCommerce checkout submission, payment processing, shipping calculations, coupon handling, order creation, order status, order meta, or templates.

= 1.0.1 =
* Adds bundled Traditional Chinese admin translations for the settings page title, menu label, and introductory settings-page copy.
* Keeps the plugin header, public English identity, settings field labels, frontend toggle defaults, and checkout behavior unchanged.
* Does not modify WooCommerce checkout submission, payment processing, shipping calculations, coupon handling, order creation, order status, order meta, or templates.

= 1.0.0 =
* Initial WordPress.org release.
* Adds Classic Checkout order detail toggle controls by device type.
* Adds desktop, tablet, and mobile visibility settings.
* Keeps shipping rows, coupon rows, fee rows, order total, payment methods, terms, and place-order actions visible.
* Declares HPOS compatibility because the plugin does not read or write order data.
