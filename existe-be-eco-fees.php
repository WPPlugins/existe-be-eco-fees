<?php
/**
 * Plugin Name:       Existe BE Eco Fees for WooCommerce
 * Description:       Shows the Belgian Recupel mention (“cotisation Recupel incluse”, “Recupel-bijdrage inclusief”, “Recupel contribution included”) next to the prices of your electrical appliances, in the cart, on orders and on PDF invoices.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Requires Plugins:  woocommerce
 * WC tested up to:   11.4
 * Author:            Existe
 * Author URI:        https://existe.be/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       existe-be-eco-fees
 *
 * @package Existe_BE_Eco_Fees
 */

defined( 'ABSPATH' ) || exit;

define( 'EXISTE_XEF_VERSION', '1.0.0' );
define( 'EXISTE_XEF_FILE', __FILE__ );
define( 'EXISTE_XEF_DIR', plugin_dir_path( __FILE__ ) );
define( 'EXISTE_XEF_URL', plugin_dir_url( __FILE__ ) );

require_once EXISTE_XEF_DIR . 'includes/class-existe-xef-labels.php';
require_once EXISTE_XEF_DIR . 'includes/class-existe-xef-settings.php';
require_once EXISTE_XEF_DIR . 'includes/class-existe-xef-product.php';
require_once EXISTE_XEF_DIR . 'includes/class-existe-xef-front.php';
require_once EXISTE_XEF_DIR . 'includes/class-existe-xef-orders.php';

/**
 * Tell WooCommerce the plugin works with its order tables (HPOS) and its block cart and checkout:
 * order data is only read and written through the WooCommerce order item API.
 */
function existe_xef_declare_compatibility() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', EXISTE_XEF_FILE, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', EXISTE_XEF_FILE, true );
	}
}
add_action( 'before_woocommerce_init', 'existe_xef_declare_compatibility' );

/**
 * Start the plugin once all plugins are loaded.
 */
function existe_xef_boot() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	Existe_XEF_Settings::init();
	Existe_XEF_Product::init();
	Existe_XEF_Front::init();
	Existe_XEF_Orders::init();
}
add_action( 'plugins_loaded', 'existe_xef_boot' );

/**
 * Link to the settings from the Plugins screen.
 *
 * @param array $links Action links.
 * @return array
 */
function existe_xef_action_links( $links ) {
	$url = admin_url( 'admin.php?page=wc-settings&tab=products&section=existe_xef' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'existe-be-eco-fees' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'existe_xef_action_links' );
