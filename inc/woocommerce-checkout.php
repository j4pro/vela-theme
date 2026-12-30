<?php
/**
 * Single-page "Cart & Checkout": editable cart, shipping details, delivery method
 * cards, payment, and a sticky order summary with promo code + Pay button.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

// Promo code lives in the summary card; WooCommerce's toggle form is removed.
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
// form-checkout.php places review + payment explicitly.
remove_action( 'woocommerce_checkout_order_review', 'woocommerce_order_review', 10 );
remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
// Cross-sells live in the cart drawer.
remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );

/**
 * Send shoppers with items straight to the combined cart & checkout page.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_cart() || WC()->cart->is_empty() || ! apply_filters( 'vela_single_page_checkout', true ) ) {
			return;
		}
		if ( isset( $_GET['vela_cart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return; // Explicit request for the classic cart page.
		}
		wp_safe_redirect( wc_get_checkout_url() );
		exit;
	}
);

/**
 * Design-system classes on every WooCommerce form field (checkout, addresses, account).
 */
add_filter(
	'woocommerce_form_field_args',
	function ( $args, $key ) {
		$args['class']       = array_merge( (array) $args['class'], array( 'v-field' ) );
		$args['label_class'] = array_merge( (array) $args['label_class'], array( 'v-label' ) );
		if ( in_array( $args['type'], array( 'select', 'country', 'state' ), true ) ) {
			$args['input_class'] = array_merge( (array) $args['input_class'], array( 'v-select' ) );
		} elseif ( 'checkbox' === $args['type'] ) {
			$args['input_class'] = array_merge( (array) $args['input_class'], array( 'v-checkbox' ) );
		} elseif ( 'radio' === $args['type'] ) {
			$args['input_class'] = array_merge( (array) $args['input_class'], array( 'v-radio' ) );
		} else {
			$args['input_class'] = array_merge( (array) $args['input_class'], array( 'v-input' ) );
		}
		return $args;
	},
	10,
	2
);

/**
 * Checkout fragments refreshed on every update_order_review.
 */
add_filter(
	'woocommerce_update_order_review_fragments',
	function ( $fragments ) {
		ob_start();
		vela_checkout_bag();
		$fragments['.vela-checkout-bag'] = ob_get_clean();

		ob_start();
		vela_checkout_shipping_methods();
		$fragments['.vela-shipping-methods'] = ob_get_clean();

		ob_start();
		vela_checkout_place_order();
		$fragments['.vela-place-order'] = ob_get_clean();

		ob_start();
		vela_checkout_steps();
		$fragments['.vela-checkout-steps'] = ob_get_clean();

		ob_start();
		vela_checkout_coupons();
		$fragments['.vela-applied-coupons'] = ob_get_clean();
		return $fragments;
	}
);

/**
 * Stepper: Cart (n) › Shipping › Payment — jump links to each section.
 */
function vela_checkout_steps() {
	$count = WC()->cart->get_cart_contents_count();
	?>
	<nav class="vela-checkout-steps" aria-label="<?php esc_attr_e( 'Checkout steps', 'vela' ); ?>">
		<ol class="flex items-center gap-2 font-label text-label-md">
			<li><a href="#vela-bag" class="px-3 py-1 rounded-full vela-grad-cta text-light-on-primary inline-block v-focus">
				<?php
				/* translators: %d item count */
				printf( esc_html__( '1. Cart (%d)', 'vela' ), (int) $count );
				?>
			</a></li>
			<?php if ( WC()->cart->needs_shipping() ) : ?>
				<li aria-hidden="true"><?php vela_icon( 'chevron_right', 16, 'text-light-on-surface-variant' ); ?></li>
				<li><a href="#customer_details" class="px-3 py-1 rounded-full bg-light-surface-container-low text-light-on-surface inline-block hover:text-light-primary v-focus"><?php esc_html_e( '2. Shipping', 'vela' ); ?></a></li>
			<?php else : ?>
				<li aria-hidden="true"><?php vela_icon( 'chevron_right', 16, 'text-light-on-surface-variant' ); ?></li>
				<li><a href="#customer_details" class="px-3 py-1 rounded-full bg-light-surface-container-low text-light-on-surface inline-block hover:text-light-primary v-focus"><?php esc_html_e( '2. Details', 'vela' ); ?></a></li>
			<?php endif; ?>
			<li aria-hidden="true"><?php vela_icon( 'chevron_right', 16, 'text-light-on-surface-variant' ); ?></li>
			<li><a href="#vela-payment" class="px-3 py-1 rounded-full bg-light-surface-container-low text-light-on-surface inline-block hover:text-light-primary v-focus"><?php esc_html_e( '3. Payment', 'vela' ); ?></a></li>
		</ol>
	</nav>
	<?php
}

/**
 * Editable cart lines inside checkout.
 */
function vela_checkout_bag() {
	$progress = vela_free_shipping_progress();
	?>
	<div class="vela-checkout-bag flex flex-col gap-4">
		<div class="flex flex-wrap items-center justify-between gap-2">
			<h2 class="font-headline text-title-lg text-light-on-surface"><?php esc_html_e( 'Shopping Cart', 'vela' ); ?></h2>
			<?php if ( WC()->cart->needs_shipping() && $progress['threshold'] > 0 ) : ?>
				<?php if ( $progress['unlocked'] ) : ?>
					<span class="inline-flex items-center gap-1.5 font-label text-label-sm text-success"><?php vela_icon( 'local_shipping', 16 ); ?><?php esc_html_e( 'Free express shipping unlocked', 'vela' ); ?></span>
				<?php else : ?>
					<span class="inline-flex items-center gap-1.5 font-label text-label-sm text-light-primary"><?php vela_icon( 'local_shipping', 16 ); ?>
						<?php
						/* translators: %s amount */
						printf( esc_html__( 'Add %s for free express shipping', 'vela' ), wp_kses_post( wc_price( $progress['remaining'] ) ) );
						?>
					</span>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<ul class="flex flex-col" role="list">
			<?php
			foreach ( WC()->cart->get_cart() as $key => $item ) :
				$_product = apply_filters( 'woocommerce_cart_item_product', $item['data'], $item, $key );
				if ( ! $_product || ! $_product->exists() || $item['quantity'] <= 0 || ! apply_filters( 'woocommerce_checkout_cart_item_visible', true, $item, $key ) ) {
					continue;
				}
				$name = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $item, $key );
				$link = $_product->is_visible() ? $_product->get_permalink( $item ) : '';
				?>
				<li class="flex flex-wrap sm:flex-nowrap items-center gap-3 sm:gap-4 border-t border-light-outline-variant/30 py-4 <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $item, $key ) ); ?>">
					<span class="w-16 h-16 sm:w-20 sm:h-20 rounded-md overflow-hidden bg-light-surface-container-low shrink-0"><?php echo $_product->get_image( 'woocommerce_gallery_thumbnail', array( 'class' => 'w-full h-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="flex-1 min-w-0 flex flex-col gap-1">
						<?php if ( $link ) : ?>
							<a href="<?php echo esc_url( $link ); ?>" class="font-headline text-title-lg text-light-on-surface hover:text-light-primary rounded v-focus"><?php echo wp_kses_post( $name ); ?></a>
						<?php else : ?>
							<span class="font-headline text-title-lg text-light-on-surface"><?php echo wp_kses_post( $name ); ?></span>
						<?php endif; ?>
						<div class="font-body text-body-md text-light-on-surface-variant v-item-meta"><?php echo wc_get_formatted_cart_item_data( $item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
					<div class="flex items-center gap-3 sm:gap-4 ml-auto">
						<?php vela_cart_qty_stepper( $key, (int) $item['quantity'], (int) $_product->get_max_purchase_quantity(), wp_strip_all_tags( $name ), $_product->is_sold_individually() ); ?>
						<span class="font-headline text-title-lg text-light-on-surface tabular-nums min-w-[88px] text-right"><?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $item['quantity'] ), $item, $key ) ); ?></span>
						<button type="button" class="v-icon-btn v-icon-btn--ghost w-8 h-8" data-vela-remove="<?php echo esc_attr( $key ); ?>">
							<?php vela_icon( 'close', 18 ); ?><span class="sr-only"><?php echo esc_html( sprintf( /* translators: %s product */ __( 'Remove %s', 'vela' ), wp_strip_all_tags( $name ) ) ); ?></span>
						</button>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

/**
 * Delivery method cards (replaces the shipping rows in the review table).
 */
function vela_checkout_shipping_methods() {
	echo '<div class="vela-shipping-methods">';
	if ( ! WC()->cart->needs_shipping() || ! WC()->cart->show_shipping() ) {
		echo '</div>';
		return;
	}
	$packages = WC()->shipping()->get_packages();
	$multiple = count( $packages ) > 1;
	echo '<fieldset class="flex flex-col gap-3 border-t border-light-outline-variant/30 pt-5 mt-1"><legend class="font-label text-label-md text-light-on-surface mb-3">' . esc_html__( 'Delivery Method', 'vela' ) . '</legend>';
	foreach ( $packages as $i => $package ) {
		$rates  = $package['rates'];
		$chosen = WC()->session->chosen_shipping_methods[ $i ] ?? '';
		if ( ! $chosen && $rates ) {
			$chosen = current( $rates )->id;
		}
		if ( $multiple ) {
			/* translators: %d package number */
			echo '<p class="font-label text-label-sm text-light-on-surface-variant">' . esc_html( sprintf( __( 'Shipment %d', 'vela' ), $i + 1 ) ) . '</p>';
		}
		if ( ! $rates ) {
			$formatted = WC()->countries->get_formatted_address( $package['destination'], ', ' );
			echo '<p class="rounded-md bg-light-surface-container-low p-4 font-body text-body-md text-light-on-surface-variant">';
			echo $formatted
				? esc_html__( 'No delivery options are available for this address yet. Please double-check it or contact us.', 'vela' )
				: esc_html__( 'Enter your address to see delivery options.', 'vela' );
			echo '</p>';
			continue;
		}
		echo '<ul id="shipping_method" class="woocommerce-shipping-methods grid grid-cols-1 sm:grid-cols-2 gap-3" role="list">';
		foreach ( $rates as $rate ) {
			$id    = sprintf( 'shipping_method_%1$d_%2$s', $i, sanitize_title( $rate->id ) );
			$cost  = (float) $rate->get_cost();
			$taxes = array_sum( $rate->get_taxes() );
			$price = $cost > 0 ? wc_price( WC()->cart->display_prices_including_tax() ? $cost + $taxes : $cost ) : '<span class="text-success">' . esc_html__( 'Free', 'vela' ) . '</span>';
			$desc  = apply_filters( 'vela_shipping_rate_description', '', $rate );
			?>
			<li>
				<label for="<?php echo esc_attr( $id ); ?>" class="v-option-card">
					<input type="radio" name="shipping_method[<?php echo esc_attr( $i ); ?>]" data-index="<?php echo esc_attr( $i ); ?>" id="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $rate->id ); ?>" class="shipping_method v-radio" <?php checked( $rate->id, $chosen ); ?>>
					<span class="flex-1 min-w-0 flex flex-col">
						<span class="font-label text-label-lg text-light-on-surface"><?php echo esc_html( $rate->get_label() ); ?></span>
						<?php if ( $desc ) : ?><span class="font-body text-label-md text-light-on-surface-variant"><?php echo esc_html( $desc ); ?></span><?php endif; ?>
					</span>
					<span class="font-label text-label-lg tabular-nums"><?php echo wp_kses_post( $price ); ?></span>
				</label>
				<?php do_action( 'woocommerce_after_shipping_rate', $rate, $i ); ?>
			</li>
			<?php
		}
		echo '</ul>';
	}
	echo '</fieldset></div>';
}

/**
 * Applied promo codes (chips with remove links).
 */
function vela_checkout_coupons() {
	echo '<div class="vela-applied-coupons flex flex-wrap gap-2">';
	foreach ( WC()->cart->get_coupons() as $code => $coupon ) {
		printf(
			'<span class="inline-flex items-center gap-1.5 rounded-full bg-light-primary/10 text-light-primary pl-3 pr-1 py-1 font-mono text-mono-sm uppercase">%1$s%2$s<a href="%3$s" class="woocommerce-remove-coupon v-icon-btn w-6 h-6 hover:bg-light-primary/10" data-coupon="%4$s"><span class="sr-only">%5$s</span>%6$s</a></span>',
			vela_get_icon( 'sell', 14 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html( $code ),
			esc_url( add_query_arg( 'remove_coupon', rawurlencode( $code ), wc_get_checkout_url() ) ),
			esc_attr( $code ),
			/* translators: %s code */
			esc_html( sprintf( __( 'Remove promo code %s', 'vela' ), strtoupper( $code ) ) ),
			vela_get_icon( 'close', 14 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
	echo '</div>';
}

/**
 * Terms + Pay button (moved from the payment box into the summary card).
 */
/**
 * Place-order button text for a gateway: "Pay $X" only when the shopper pays
 * right now (card / wallets); offline methods confirm or place the order.
 *
 * @param string $gateway_id Gateway id; defaults to the chosen / first available one.
 */
function vela_order_button_label( $gateway_id = '' ) {
	if ( ! $gateway_id ) {
		$available  = WC()->payment_gateways() ? WC()->payment_gateways()->get_available_payment_gateways() : array();
		$chosen     = WC()->session ? WC()->session->get( 'chosen_payment_method' ) : '';
		$gateway_id = ( $chosen && isset( $available[ $chosen ] ) ) ? $chosen : (string) key( $available );
	}
	switch ( $gateway_id ) {
		case 'bacs':
			$label = __( 'Confirm Order', 'vela' );
			break;
		case 'cod':
		case 'cheque':
			$label = __( 'Place Order', 'vela' );
			break;
		default:
			$total = WC()->cart ? WC()->cart->get_total( 'edit' ) : 0;
			/* translators: %s order total */
			$label = sprintf( __( 'Pay %s', 'vela' ), html_entity_decode( wp_strip_all_tags( wc_price( $total ) ), ENT_QUOTES, 'UTF-8' ) );
	}
	return apply_filters( 'vela_order_button_label', $label, $gateway_id );
}

/**
 * Terms, place-order button and nonce for the summary card.
 */
function vela_checkout_place_order() {
	$label = apply_filters( 'woocommerce_order_button_text', vela_order_button_label() );
	?>
	<div class="vela-place-order form-row place-order flex flex-col gap-3">
		<noscript>
			<?php esc_html_e( 'Since your browser does not support JavaScript, or it is disabled, please ensure you click the Update Totals button before placing your order.', 'woocommerce' ); ?>
			<button type="submit" class="v-btn v-btn--soft w-full" name="woocommerce_checkout_update_totals" value="<?php esc_attr_e( 'Update totals', 'woocommerce' ); ?>"><?php esc_html_e( 'Update totals', 'woocommerce' ); ?></button>
		</noscript>

		<?php wc_get_template( 'checkout/terms.php' ); ?>

		<?php do_action( 'woocommerce_review_order_before_submit' ); ?>

		<?php
		echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'woocommerce_order_button_html',
			'<button type="submit" class="v-btn v-btn--primary v-btn--lg w-full alt" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr( $label ) . '" data-value="' . esc_attr( $label ) . '">' . vela_get_icon( 'lock', 18 ) . '<span>' . esc_html( $label ) . '</span></button>'
		);
		?>

		<p id="vela-place-order-hint" class="font-body text-body-sm text-light-on-surface-variant text-center -mt-1" data-vela-order-hint hidden></p>

		<?php do_action( 'woocommerce_review_order_after_submit' ); ?>

		<?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?>
	</div>
	<?php
}

/**
 * Human estimate for a shipping rate, from the method title conventions used by
 * Vela Store Setup (the plugin can override via the same filter).
 */
add_filter(
	'vela_shipping_rate_description',
	function ( $desc, $rate ) {
		if ( $desc ) {
			return $desc;
		}
		switch ( $rate->get_method_id() ) {
			case 'local_pickup':
			case 'pickup_location':
				return __( 'Collect from our studio', 'vela' );
			case 'free_shipping':
				return __( '1–2 business days', 'vela' );
		}
		return '';
	},
	20,
	2
);
