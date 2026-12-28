<?php
/**
 * The mention next to prices (classic and block themes: every price printed by WooCommerce goes through
 * get_price_html, including the Store API used by the product blocks) and in the cart (classic and block cart).
 *
 * @package Existe_BE_Eco_Fees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shop pages.
 */
class Existe_XEF_Front {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'woocommerce_get_price_html', array( __CLASS__, 'price' ), 20, 2 );
		add_filter( 'woocommerce_get_item_data', array( __CLASS__, 'cart_item' ), 20, 2 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'styles' ) );
	}

	/**
	 * Add the mention after the price.
	 *
	 * @param string     $html    Price HTML.
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function price( $html, $product ) {
		if ( '' === (string) $html || ( is_admin() && ! wp_doing_ajax() ) || ! Existe_XEF_Settings::on( 'existe_xef_show_price' ) ) {
			return $html;
		}
		if ( ! Existe_XEF_Product::is_recupel( $product ) ) {
			return $html;
		}
		return $html . ' <small class="existe-xef-mention">' . esc_html( Existe_XEF_Labels::recupel_included() ) . '</small>';
	}

	/**
	 * Add the mention under the product name in the cart and at checkout.
	 *
	 * @param array $data      Item data shown under the name.
	 * @param array $cart_item Cart item.
	 * @return array
	 */
	public static function cart_item( $data, $cart_item ) {
		if ( ! Existe_XEF_Settings::on( 'existe_xef_show_cart' ) || empty( $cart_item['data'] ) || ! Existe_XEF_Product::is_recupel( $cart_item['data'] ) ) {
			return $data;
		}
		$data[] = array(
			'key'     => 'Recupel',
			'value'   => Existe_XEF_Labels::recupel_included(),
			'display' => esc_html( Existe_XEF_Labels::recupel_included() ),
		);
		return $data;
	}

	/**
	 * Small, discreet style; nothing loaded in the admin.
	 */
	public static function styles() {
		if ( ! Existe_XEF_Settings::on( 'existe_xef_show_price' ) ) {
			return;
		}
		wp_register_style( 'existe-xef', false, array(), EXISTE_XEF_VERSION );
		wp_enqueue_style( 'existe-xef' );
		wp_add_inline_style( 'existe-xef', '.existe-xef-mention{display:block;font-size:.75em;font-weight:400;opacity:.8;line-height:1.3;margin-top:.15em;white-space:normal}' );
	}
}
