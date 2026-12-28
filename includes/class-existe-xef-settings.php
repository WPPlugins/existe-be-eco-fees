<?php
/**
 * Settings, in WooCommerce > Settings > Products > Eco fees (Belgium). Uses the WooCommerce settings API
 * (nonce, capability and saving handled by WooCommerce).
 *
 * @package Existe_BE_Eco_Fees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings section.
 */
class Existe_XEF_Settings {

	const SECTION = 'existe_xef';

	/**
	 * Default values.
	 */
	const DEFAULTS = array(
		'existe_xef_recupel_all' => 'no',
		'existe_xef_show_price'  => 'yes',
		'existe_xef_show_cart'   => 'yes',
		'existe_xef_show_orders' => 'yes',
	);

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'woocommerce_get_sections_products', array( __CLASS__, 'section' ) );
		add_filter( 'woocommerce_get_settings_products', array( __CLASS__, 'settings' ), 10, 2 );
	}

	/**
	 * Whether an option is on.
	 *
	 * @param string $key Option name (see DEFAULTS).
	 * @return bool
	 */
	public static function on( $key ) {
		return 'yes' === get_option( $key, self::DEFAULTS[ $key ] ?? 'no' );
	}

	/**
	 * Add the section.
	 *
	 * @param array $sections Sections of the Products tab.
	 * @return array
	 */
	public static function section( $sections ) {
		$sections[ self::SECTION ] = __( 'Eco fees (Belgium)', 'existe-be-eco-fees' );
		return $sections;
	}

	/**
	 * Fields of the section.
	 *
	 * @param array  $settings Settings of the current section.
	 * @param string $section  Current section.
	 * @return array
	 */
	public static function settings( $settings, $section ) {
		if ( self::SECTION !== $section ) {
			return $settings;
		}
		$lang  = Existe_XEF_Labels::lang( get_user_locale() );
		$links = array();
		foreach ( array( 'fr' => 'Français', 'nl' => 'Nederlands', 'en' => 'English' ) as $code => $name ) {
			$links[] = '<a href="' . esc_url( Existe_XEF_Labels::SOURCES[ $code ] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $name ) . '</a>';
		}
		$intro = sprintf(
			/* translators: 1: the official mention in the language of the user, 2: links to the official Recupel pages. */
			__( 'Recupel asks that the price of an electrical or electronic appliance sold in Belgium shows that the Recupel contribution is included, with the mention “%1$s” for sales to private customers. The mention is shown word for word in French, Dutch or English, depending on the language of the page or document. Official pages: %2$s.', 'existe-be-eco-fees' ),
			Existe_XEF_Labels::recupel_included( $lang ),
			implode( ' · ', $links )
		);
		$fields = array(
			array(
				'title' => __( 'Eco fees (Belgium)', 'existe-be-eco-fees' ),
				'type'  => 'title',
				'desc'  => wp_kses( $intro, array( 'a' => array( 'href' => true, 'target' => true, 'rel' => true ) ) )
					. '<br/><em>' . esc_html__( 'This plugin helps you display the mention. It is not legal advice: check with Recupel or your adviser what applies to your products.', 'existe-be-eco-fees' ) . '</em>',
				'id'    => 'existe_xef_title',
			),
			array(
				'title'   => __( 'Products concerned', 'existe-be-eco-fees' ),
				'desc'    => __( 'All my products are electrical or electronic appliances', 'existe-be-eco-fees' ),
				'desc_tip' => __( 'Otherwise, tick “Recupel contribution included” on each product (General tab) or on a product category.', 'existe-be-eco-fees' ),
				'id'      => 'existe_xef_recupel_all',
				'type'    => 'checkbox',
				'default' => self::DEFAULTS['existe_xef_recupel_all'],
			),
			array(
				'title'         => __( 'Show the mention', 'existe-be-eco-fees' ),
				'desc'          => __( 'Next to the price (product page, shop, categories, related products)', 'existe-be-eco-fees' ),
				'id'            => 'existe_xef_show_price',
				'type'          => 'checkbox',
				'default'       => self::DEFAULTS['existe_xef_show_price'],
				'checkboxgroup' => 'start',
			),
			array(
				'desc'          => __( 'In the cart and at checkout', 'existe-be-eco-fees' ),
				'id'            => 'existe_xef_show_cart',
				'type'          => 'checkbox',
				'default'       => self::DEFAULTS['existe_xef_show_cart'],
				'checkboxgroup' => '',
			),
			array(
				'desc'          => __( 'On orders: confirmation page, e-mails, customer account, order screen and PDF invoices', 'existe-be-eco-fees' ),
				'id'            => 'existe_xef_show_orders',
				'type'          => 'checkbox',
				'default'       => self::DEFAULTS['existe_xef_show_orders'],
				'checkboxgroup' => 'end',
			),
			array(
				'type' => 'sectionend',
				'id'   => 'existe_xef_title',
			),
		);
		/**
		 * Settings fields of the Eco fees (Belgium) section.
		 *
		 * @param array $fields WooCommerce settings fields.
		 */
		return (array) apply_filters( 'existe_xef_settings_fields', $fields );
	}
}
