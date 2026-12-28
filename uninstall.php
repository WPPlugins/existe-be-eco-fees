<?php
/**
 * Uninstall: remove the settings and the boxes ticked on products and categories.
 * Order lines keep their mention: they are a record of past sales.
 *
 * @package Existe_BE_Eco_Fees
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

foreach ( array( 'existe_xef_recupel_all', 'existe_xef_show_price', 'existe_xef_show_cart', 'existe_xef_show_orders' ) as $existe_xef_option ) {
	delete_option( $existe_xef_option );
}
delete_post_meta_by_key( '_existe_xef_recupel' );
delete_metadata( 'term', 0, 'existe_xef_recupel', '', true );
