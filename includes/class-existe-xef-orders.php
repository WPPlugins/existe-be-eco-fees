<?php
/**
 * Orders: the products concerned are recorded on each order line when the order is created (checkout, block
 * checkout, admin), so later changes to the product never change past orders. The mention is then shown with
 * the line wherever WooCommerce prints order line details: confirmation page, e-mails, customer account,
 * order screen, and the PDF invoices of “PDF Invoices & Packing Slips for WooCommerce”.
 *
 * @package Existe_BE_Eco_Fees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Order lines.
 */
class Existe_XEF_Orders {

	const ITEM_META = '_existe_xef_recupel';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'woocommerce_checkout_create_order_line_item', array( __CLASS__, 'record_checkout' ), 10, 4 );
		add_action( 'woocommerce_ajax_add_order_item_meta', array( __CLASS__, 'record_admin' ), 10, 3 );
		add_filter( 'woocommerce_order_item_get_formatted_meta_data', array( __CLASS__, 'show' ), 20, 2 );
		add_filter( 'woocommerce_hidden_order_itemmeta', array( __CLASS__, 'hidden' ) );
	}

	/**
	 * Hide the stored marker on the order screen (the readable mention is shown instead).
	 *
	 * @param string[] $keys Hidden meta keys.
	 * @return string[]
	 */
	public static function hidden( $keys ) {
		$keys[] = self::ITEM_META;
		return $keys;
	}

	/**
	 * Record the mention on a new line (classic and block checkout).
	 *
	 * @param WC_Order_Item_Product $item          Line.
	 * @param string                $cart_item_key Cart key.
	 * @param array                 $values        Cart item.
	 * @param WC_Order              $order         Order.
	 */
	public static function record_checkout( $item, $cart_item_key = '', $values = array(), $order = null ) {
		self::record( $item );
	}

	/**
	 * Record the mention on a line added from the order screen.
	 *
	 * @param int                   $item_id Line ID.
	 * @param WC_Order_Item_Product $item    Line.
	 * @param WC_Order              $order   Order.
	 */
	public static function record_admin( $item_id, $item = null, $order = null ) {
		if ( $item instanceof WC_Order_Item_Product && self::record( $item ) ) {
			$item->save();
		}
	}

	/**
	 * Mark the line when its product is concerned.
	 *
	 * @param WC_Order_Item_Product $item Line.
	 * @return bool Whether the line was marked.
	 */
	public static function record( $item ) {
		if ( ! $item instanceof WC_Order_Item_Product || '' !== (string) $item->get_meta( self::ITEM_META ) ) {
			return false;
		}
		$product = $item->get_product();
		if ( ! $product || ! Existe_XEF_Product::is_recupel( $product ) ) {
			return false;
		}
		$item->add_meta_data( self::ITEM_META, 'yes', true );
		/**
		 * After a line is marked for the Recupel mention (the Pro adds its amounts here).
		 *
		 * @param WC_Order_Item_Product $item    Line.
		 * @param WC_Product            $product Product.
		 */
		do_action( 'existe_xef_recorded', $item, $product );
		return true;
	}

	/**
	 * Show the mention with the line details.
	 *
	 * @param array         $meta Formatted meta (objects with key, value, display_key, display_value).
	 * @param WC_Order_Item $item Line.
	 * @return array
	 */
	public static function show( $meta, $item ) {
		if ( ! $item instanceof WC_Order_Item_Product || 'yes' !== $item->get_meta( self::ITEM_META ) || ! Existe_XEF_Settings::on( 'existe_xef_show_orders' ) ) {
			return $meta;
		}
		$label                       = Existe_XEF_Labels::recupel_included();
		$meta['existe_xef_recupel'] = (object) array(
			'key'           => 'existe_xef_recupel',
			'value'         => $label,
			'display_key'   => 'Recupel',
			'display_value' => '<p>' . esc_html( $label ) . '</p>',
		);
		return $meta;
	}
}
