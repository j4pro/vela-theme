<?php
/**
 * Vela theme bootstrap.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

define( 'VELA_VERSION', '1.0.0' );
define( 'VELA_DIR', get_template_directory() );
define( 'VELA_URI', get_template_directory_uri() );

require VELA_DIR . '/inc/defaults.php';
require VELA_DIR . '/inc/setup.php';
require VELA_DIR . '/inc/assets.php';
require VELA_DIR . '/inc/template-tags.php';
require VELA_DIR . '/inc/menus.php';
require VELA_DIR . '/inc/customizer.php';
require VELA_DIR . '/inc/seo.php';

if ( class_exists( 'WooCommerce' ) ) {
	require VELA_DIR . '/inc/woocommerce.php';
	require VELA_DIR . '/inc/woocommerce-cart.php';
	require VELA_DIR . '/inc/woocommerce-catalog.php';
	require VELA_DIR . '/inc/woocommerce-product.php';
	require VELA_DIR . '/inc/woocommerce-checkout.php';
	require VELA_DIR . '/inc/woocommerce-account.php';
}
