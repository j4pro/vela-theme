<?php
/**
 * Product within loops — delegates to the Vela product card.
 *
 * @package Vela
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'list-none', $product ); ?>>
	<?php
	vela_product_card(
		$product,
		array(
			'heading' => 'h2',
			'lcp'     => 1 === max( 1, (int) wc_get_loop_prop( 'current_page' ) ) && 1 === (int) wc_get_loop_prop( 'loop' ),
		)
	);
	?>
</li>
