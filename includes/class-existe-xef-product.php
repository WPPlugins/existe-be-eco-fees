<?php
/**
 * Which products carry the Recupel mention: a box on the product (General tab), a box on the product category,
 * or every product (setting).
 *
 * @package Existe_BE_Eco_Fees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product and category fields.
 */
class Existe_XEF_Product {

	const META      = '_existe_xef_recupel';
	const TERM_META = 'existe_xef_recupel';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'woocommerce_product_options_general_product_data', array( __CLASS__, 'field' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save' ) );
		add_action( 'product_cat_add_form_fields', array( __CLASS__, 'term_field_add' ) );
		add_action( 'product_cat_edit_form_fields', array( __CLASS__, 'term_field_edit' ) );
		add_action( 'created_product_cat', array( __CLASS__, 'term_save' ) );
		add_action( 'edited_product_cat', array( __CLASS__, 'term_save' ) );
	}

	/**
	 * Whether the Recupel mention applies to a product (a variation follows its parent product).
	 *
	 * @param WC_Product|int|null $product Product or ID.
	 * @return bool
	 */
	public static function is_recupel( $product ) {
		$product = $product instanceof WC_Product ? $product : wc_get_product( $product );
		if ( ! $product ) {
			return false;
		}
		$main = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
		$main = $main ? $main : $product;
		$yes  = Existe_XEF_Settings::on( 'existe_xef_recupel_all' ) || 'yes' === $main->get_meta( self::META );
		if ( ! $yes ) {
			foreach ( $main->get_category_ids() as $term_id ) {
				if ( 'yes' === get_term_meta( $term_id, self::TERM_META, true ) ) {
					$yes = true;
					break;
				}
			}
		}
		/**
		 * Whether the Recupel mention applies to a product.
		 *
		 * @param bool       $yes     Result.
		 * @param WC_Product $product Product (or variation).
		 */
		return (bool) apply_filters( 'existe_xef_is_recupel', $yes, $product );
	}

	/**
	 * Box in the General tab of the product.
	 */
	public static function field() {
		echo '<div class="options_group existe-xef">';
		woocommerce_wp_checkbox(
			array(
				'id'          => self::META,
				'label'       => __( 'Recupel', 'existe-be-eco-fees' ),
				'description' => __( 'Recupel contribution included (electrical or electronic appliance sold in Belgium)', 'existe-be-eco-fees' ),
			)
		);
		echo '</div>';
	}

	/**
	 * Save the box (WooCommerce already checked the nonce and the right to edit the product).
	 *
	 * @param WC_Product $product Product being saved.
	 */
	public static function save( $product ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce checked by WooCommerce before woocommerce_admin_process_product_object.
		$yes = isset( $_POST[ self::META ] ) && 'yes' === sanitize_text_field( wp_unslash( $_POST[ self::META ] ) );
		if ( $yes ) {
			$product->update_meta_data( self::META, 'yes' );
		} else {
			$product->delete_meta_data( self::META );
		}
	}

	/**
	 * Box on the “Add new category” form.
	 */
	public static function term_field_add() {
		wp_nonce_field( 'existe_xef_term', 'existe_xef_term_nonce' );
		echo '<div class="form-field term-existe-xef-wrap"><label><input type="checkbox" name="existe_xef_recupel" value="yes"/> '
			. esc_html__( 'Recupel contribution included for the products of this category', 'existe-be-eco-fees' ) . '</label></div>';
	}

	/**
	 * Box on the “Edit category” form.
	 *
	 * @param WP_Term $term Category.
	 */
	public static function term_field_edit( $term ) {
		$on = 'yes' === get_term_meta( $term->term_id, self::TERM_META, true );
		echo '<tr class="form-field term-existe-xef-wrap"><th scope="row">' . esc_html__( 'Recupel', 'existe-be-eco-fees' ) . '</th><td>';
		wp_nonce_field( 'existe_xef_term', 'existe_xef_term_nonce' );
		echo '<label><input type="checkbox" name="existe_xef_recupel" value="yes"' . checked( $on, true, false ) . '/> '
			. esc_html__( 'Recupel contribution included for the products of this category', 'existe-be-eco-fees' ) . '</label></td></tr>';
	}

	/**
	 * Save the category box.
	 *
	 * @param int $term_id Category ID.
	 */
	public static function term_save( $term_id ) {
		if ( ! isset( $_POST['existe_xef_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['existe_xef_term_nonce'] ) ), 'existe_xef_term' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_term', $term_id ) ) {
			return;
		}
		$yes = isset( $_POST['existe_xef_recupel'] ) && 'yes' === sanitize_text_field( wp_unslash( $_POST['existe_xef_recupel'] ) );
		if ( $yes ) {
			update_term_meta( $term_id, self::TERM_META, 'yes' );
		} else {
			delete_term_meta( $term_id, self::TERM_META );
		}
	}
}
