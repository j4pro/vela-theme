<?php
/**
 * Cart: header badge, slide-over drawer, AJAX quantity updates, free-shipping progress.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

/**
 * Header cart count badge (also a fragment).
 */
function vela_cart_count_badge() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	printf(
		'<span class="vela-cart-count inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full vela-grad-cta text-light-on-primary font-label text-label-sm tabular-nums %1$s"><span aria-hidden="true">%2$s</span><span class="sr-only">%3$s</span></span>',
		$count ? '' : 'is-empty',
		esc_html( number_format_i18n( $count ) ),
		/* translators: %d item count */
		esc_html( sprintf( _n( '%d item in cart', '%d items in cart', $count, 'vela' ), $count ) )
	);
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		ob_start();
		vela_cart_count_badge();
		$fragments['span.vela-cart-count'] = ob_get_clean();

		$count = WC()->cart->get_cart_contents_count();
		$fragments['span.vela-drawer-count'] = '<span class="vela-drawer-count inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 rounded-full vela-grad-cta text-light-on-primary font-label text-label-sm tabular-nums">' . esc_html( number_format_i18n( $count ) ) . '</span>';
		return $fragments;
	}
);

/**
 * Free-shipping progress.
 *
 * @return array{threshold:float,remaining:float,percent:int,unlocked:bool}
 */
function vela_free_shipping_progress() {
	$threshold = vela_free_shipping_threshold();
	$subtotal  = WC()->cart ? (float) WC()->cart->get_displayed_subtotal() : 0.0;
	if ( $threshold <= 0 ) {
		return array( 'threshold' => 0, 'remaining' => 0, 'percent' => 100, 'unlocked' => true );
	}
	$remaining = max( 0, $threshold - $subtotal );
	return array(
		'threshold' => $threshold,
		'remaining' => $remaining,
		'percent'   => (int) min( 100, floor( ( $subtotal / $threshold ) * 100 ) ),
		'unlocked'  => $remaining <= 0,
	);
}

/**
 * Compact quantity stepper for a cart line.
 *
 * @param string $key      Cart item key.
 * @param int    $qty      Current quantity.
 * @param int    $max      Max (-1 unlimited).
 * @param string $name     Product name.
 * @param bool   $sold_ind Sold individually.
 */
function vela_cart_qty_stepper( $key, $qty, $max, $name, $sold_ind = false ) {
	if ( $sold_ind ) {
		echo '<span class="font-label text-label-md text-light-on-surface-variant">' . esc_html__( 'Qty 1', 'vela' ) . '</span>';
		return;
	}
	?>
	<div class="v-stepper v-stepper--sm" data-vela-qty="<?php echo esc_attr( $key ); ?>" data-max="<?php echo esc_attr( $max ); ?>" role="group" aria-label="<?php echo esc_attr( sprintf( /* translators: %s product name */ __( 'Quantity for %s', 'vela' ), $name ) ); ?>">
		<button type="button" data-step="-1" <?php disabled( $qty <= 1 ); ?>><?php vela_icon( 'remove', 16 ); ?><span class="sr-only"><?php esc_html_e( 'Decrease quantity', 'vela' ); ?></span></button>
		<span class="v-stepper__value" aria-live="polite"><?php echo esc_html( $qty ); ?></span>
		<button type="button" data-step="1" <?php disabled( $max > 0 && $qty >= $max ); ?>><?php vela_icon( 'add', 16 ); ?><span class="sr-only"><?php esc_html_e( 'Increase quantity', 'vela' ); ?></span></button>
	</div>
	<?php
}

/**
 * wc-ajax=vela_update_qty — set a line quantity and return refreshed fragments.
 */
function vela_ajax_update_qty() {
	check_ajax_referer( 'vela', 'security' );
	$key = isset( $_POST['key'] ) ? wc_clean( wp_unslash( $_POST['key'] ) ) : '';
	$qty = isset( $_POST['qty'] ) ? max( 0, (int) $_POST['qty'] ) : 0;
	$item = $key ? WC()->cart->get_cart_item( $key ) : null;
	if ( ! $item ) {
		wp_send_json_error( array( 'message' => __( 'That item is no longer in your cart.', 'vela' ) ), 404 );
	}
	$product = $item['data'];
	if ( $qty > 0 ) {
		$max = $product->get_max_purchase_quantity();
		if ( $max > 0 && $qty > $max ) {
			$qty = $max;
		}
		$passed = apply_filters( 'woocommerce_update_cart_validation', true, $key, $item, $qty );
		if ( ! $passed ) {
			$errors = wp_list_pluck( wc_get_notices( 'error' ), 'notice' );
			wc_clear_notices();
			wp_send_json_error( array( 'message' => wp_strip_all_tags( implode( ' ', $errors ) ) ), 400 );
		}
		WC()->cart->set_quantity( $key, $qty, true );
	} else {
		WC()->cart->remove_cart_item( $key );
	}
	wc_clear_notices();
	WC_AJAX::get_refreshed_fragments();
}
add_action( 'wc_ajax_vela_update_qty', 'vela_ajax_update_qty' );

/**
 * First cross-sell of the cart that is not already in it.
 *
 * @return WC_Product|null
 */
function vela_cart_upsell() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return null;
	}
	$in_cart = array();
	foreach ( WC()->cart->get_cart() as $item ) {
		$in_cart[] = (int) $item['product_id'];
	}
	foreach ( WC()->cart->get_cross_sells() as $id ) {
		$product = wc_get_product( $id );
		if ( $product && ! in_array( $product->get_id(), $in_cart, true ) && $product->is_purchasable() && $product->is_in_stock() && $product->is_visible() ) {
			return $product;
		}
	}
	return null;
}

/**
 * Product that recommended a cross-sell (for the "Pairs with …" hint).
 *
 * @param int $upsell_id Cross-sell product id.
 * @return string
 */
function vela_cart_upsell_reason( $upsell_id ) {
	foreach ( WC()->cart->get_cart() as $item ) {
		$parent = wc_get_product( $item['product_id'] );
		if ( $parent && in_array( $upsell_id, $parent->get_cross_sell_ids(), true ) ) {
			return $parent->get_name();
		}
	}
	return '';
}
