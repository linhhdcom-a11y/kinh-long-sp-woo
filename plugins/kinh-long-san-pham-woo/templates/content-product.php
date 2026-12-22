<?php
/**
 * Shared product card template for WooCommerce loops.
 *
 * @package KLSW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$klsw_instance = isset( $GLOBALS['klsw_product_cards_instance'] ) ? $GLOBALS['klsw_product_cards_instance'] : null;

if ( $klsw_instance instanceof KLSW_Product_Cards ) {
	$klsw_instance->render_loop_item();
}
