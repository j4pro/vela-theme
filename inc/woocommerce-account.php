<?php
/**
 * My Account: profile header, navigation labels/icons, order cards.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

/**
 * Account menu: Order History · Saved Items · Saved Addresses · Payment methods · Downloads · Preferences · Sign Out.
 */
add_filter(
	'woocommerce_account_menu_items',
	function ( $items ) {
		$out = array();
		$out['orders'] = __( 'Order History', 'vela' );
		if ( isset( $items['saved-items'] ) ) {
			$out['saved-items'] = __( 'Saved Items', 'vela' );
		}
		if ( isset( $items['edit-address'] ) ) {
			$out['edit-address'] = __( 'Saved Addresses', 'vela' );
		}
		if ( isset( $items['payment-methods'] ) ) {
			$out['payment-methods'] = __( 'Payment Methods', 'vela' );
		}
		if ( isset( $items['downloads'] ) && wc_get_customer_available_downloads( get_current_user_id() ) ) {
			$out['downloads'] = __( 'Downloads', 'vela' );
		}
		// Keep anything other plugins added.
		foreach ( $items as $key => $label ) {
			if ( ! isset( $out[ $key ] ) && ! in_array( $key, array( 'dashboard', 'edit-account', 'customer-logout', 'downloads' ), true ) ) {
				$out[ $key ] = $label;
			}
		}
		$out['edit-account']    = __( 'Preferences', 'vela' );
		$out['customer-logout'] = __( 'Sign Out', 'vela' );
		return $out;
	},
	50
);

/**
 * Icon per account endpoint.
 *
 * @param string $endpoint Endpoint.
 * @return string
 */
function vela_account_icon( $endpoint ) {
	$map = array(
		'orders'          => 'inventory_2',
		'saved-items'     => 'favorite',
		'edit-address'    => 'location_on',
		'payment-methods' => 'credit_card',
		'downloads'       => 'receipt_long',
		'edit-account'    => 'tune',
		'customer-logout' => 'logout',
	);
	return $map[ $endpoint ] ?? 'chevron_right';
}

/**
 * Is a menu endpoint the current one? (The dashboard shows order history.)
 *
 * @param string $endpoint Endpoint.
 * @return bool
 */
function vela_account_is_current( $endpoint ) {
	global $wp;
	$current = '';
	foreach ( WC()->query->get_query_vars() as $key => $var ) {
		if ( isset( $wp->query_vars[ $key ] ) && 'pagename' !== $key && 'page' !== $key ) {
			$current = $key;
			break;
		}
	}
	if ( '' === $current ) {
		$current = isset( $wp->query_vars['saved-items'] ) ? 'saved-items' : 'orders';
	}
	if ( 'view-order' === $current ) {
		$current = 'orders';
	}
	return $current === $endpoint;
}

/**
 * Customer stats for the profile header.
 *
 * @param int $user_id User.
 * @return array{orders:int,saved:int,savings:float}
 */
function vela_account_stats( $user_id ) {
	$cache = get_transient( 'vela_stats_' . $user_id );
	if ( is_array( $cache ) ) {
		return $cache;
	}
	$orders  = wc_get_orders(
		array(
			'customer_id' => $user_id,
			'limit'       => 100,
			'status'      => wc_get_is_paid_statuses(),
			'return'      => 'objects',
		)
	);
	$savings = 0.0;
	foreach ( $orders as $o ) {
		$savings += (float) $o->get_total_discount();
		foreach ( $o->get_fees() as $fee ) {
			if ( (float) $fee->get_total() < 0 ) {
				$savings += abs( (float) $fee->get_total() );
			}
		}
	}
	$stats = array(
		'orders'  => (int) wc_get_customer_order_count( $user_id ),
		'saved'   => function_exists( 'vela_wishlist_count' ) ? (int) vela_wishlist_count( $user_id ) : 0,
		'savings' => $savings,
	);
	set_transient( 'vela_stats_' . $user_id, $stats, 10 * MINUTE_IN_SECONDS );
	return $stats;
}

// Fresh stats after orders/wishlist change.
add_action(
	'woocommerce_order_status_changed',
	function ( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( $order && $order->get_customer_id() ) {
			delete_transient( 'vela_stats_' . $order->get_customer_id() );
		}
	}
);
add_action(
	'vela_wishlist_changed',
	function ( $user_id ) {
		delete_transient( 'vela_stats_' . $user_id );
	}
);

/**
 * Status pill for an order.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function vela_order_status_pill( $order ) {
	$status = $order->get_status();
	$style  = array(
		'completed'  => 'v-badge--success',
		'processing' => 'v-badge--soft',
		'on-hold'    => 'v-badge--warning',
		'pending'    => 'v-badge--warning',
		'cancelled'  => 'v-badge--neutral',
		'refunded'   => 'v-badge--neutral',
		'failed'     => 'v-badge--error',
	)[ $status ] ?? 'v-badge--soft';
	$label = 'processing' === $status ? __( 'In Progress', 'vela' ) : ( 'completed' === $status ? __( 'Delivered', 'vela' ) : wc_get_order_status_name( $status ) );
	return '<span class="v-badge ' . esc_attr( $style ) . '">' . esc_html( $label ) . '</span>';
}

/**
 * Order cards list (dashboard + orders endpoint).
 *
 * @param WC_Order[] $orders Orders.
 */
function vela_account_order_cards( $orders ) {
	if ( ! $orders ) {
		?>
		<div class="v-panel flex flex-col items-center text-center gap-3 py-12">
			<span class="w-14 h-14 rounded-full bg-light-primary/10 text-light-primary inline-flex items-center justify-center"><?php vela_icon( 'inventory_2', 26 ); ?></span>
			<h2 class="font-headline text-title-lg"><?php esc_html_e( 'No orders yet', 'vela' ); ?></h2>
			<p class="font-body text-body-md text-light-on-surface-variant max-w-sm"><?php esc_html_e( 'When you place an order it will appear here with live status and receipts.', 'vela' ); ?></p>
			<a class="v-btn v-btn--primary" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php esc_html_e( 'Browse products', 'woocommerce' ); ?></a>
		</div>
		<?php
		return;
	}
	echo '<ul class="flex flex-col gap-gutter-md" role="list">';
	foreach ( $orders as $order ) {
		if ( ! $order instanceof WC_Order ) {
			$order = wc_get_order( $order );
		}
		if ( ! $order ) {
			continue;
		}
		$items     = $order->get_items();
		$count     = $order->get_item_count();
		$coupons   = $order->get_coupon_codes();
		$methods   = $order->get_shipping_methods();
		$ship_name = $methods ? reset( $methods )->get_name() : '';
		$date      = $order->get_date_created();
		$done      = $order->has_status( 'completed' );
		$completed = $order->get_date_completed();
		$first     = $items ? reset( $items ) : null;
		$actions   = wc_get_account_orders_actions( $order );
		?>
		<li class="v-panel !p-0 overflow-hidden">
			<div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-light-outline-variant/30">
				<div class="flex items-center gap-3">
					<span class="font-mono text-mono-sm text-light-on-surface uppercase">
						<?php
						/* translators: %s order number */
						printf( esc_html__( 'Order #%s', 'vela' ), esc_html( $order->get_order_number() ) );
						?>
					</span>
					<?php echo vela_order_status_pill( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<span class="font-body text-body-md text-light-on-surface-variant">
					<?php
					if ( $done && $completed ) {
						/* translators: %s date */
						printf( esc_html__( 'Delivered %s', 'vela' ), esc_html( wc_format_datetime( $completed ) ) );
					} elseif ( $date ) {
						/* translators: %s date */
						printf( esc_html__( 'Placed %s', 'vela' ), esc_html( wc_format_datetime( $date ) ) );
					}
					?>
				</span>
			</div>
			<div class="flex flex-wrap items-center gap-4 px-5 py-4">
				<div class="flex -space-x-2 sm:space-x-2 sm:-space-x-0 shrink-0" aria-hidden="true">
					<?php
					$shown = 0;
					foreach ( $items as $item ) {
						$p = $item->get_product();
						if ( ! $p ) {
							continue;
						}
						echo '<span class="w-14 h-14 rounded-md overflow-hidden bg-light-surface-container-low ring-2 ring-light-surface-container-lowest">' . $p->get_image( 'woocommerce_gallery_thumbnail', array( 'class' => 'w-full h-full object-cover', 'alt' => '' ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						if ( ++$shown >= 3 ) {
							break;
						}
					}
					?>
				</div>
				<div class="flex-1 min-w-[180px]">
					<p class="font-label text-label-lg text-light-on-surface">
						<?php
						if ( 1 === count( $items ) && $first ) {
							echo esc_html( $first->get_name() );
						} else {
							/* translators: %d items */
							echo esc_html( sprintf( _n( '%d Item', '%d Items', $count, 'vela' ), $count ) );
						}
						if ( $ship_name ) {
							echo ' · ' . esc_html( $ship_name );
						}
						?>
					</p>
					<p class="font-body text-body-md text-light-on-surface-variant">
						<?php
						/* translators: %s total */
						printf( esc_html__( 'Total Paid: %s', 'vela' ), wp_kses_post( $order->get_formatted_order_total() ) );
						if ( $coupons ) {
							echo ' (' . esc_html( strtoupper( implode( ', ', $coupons ) ) ) . ')';
						}
						?>
					</p>
				</div>
				<div class="flex flex-wrap items-center gap-2">
					<?php foreach ( $actions as $key => $action ) : ?>
						<?php
						$primary = 'view' === $key;
						$label   = 'view' === $key ? __( 'View Receipt', 'vela' ) : $action['name'];
						$aria    = $action['aria-label'] ?? '';
						?>
						<a href="<?php echo esc_url( $action['url'] ); ?>" class="v-btn v-btn--sm <?php echo $primary ? 'v-btn--primary' : 'v-btn--soft'; ?> <?php echo esc_attr( $key ); ?>" <?php echo $aria ? 'aria-label="' . esc_attr( $aria ) . '"' : ''; ?>><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
					<?php if ( $done && apply_filters( 'vela_show_buy_again', true, $order ) ) : ?>
						<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'order_again', $order->get_id(), wc_get_cart_url() ), 'woocommerce-order_again' ) ); ?>" class="v-btn v-btn--sm v-btn--soft">
							<?php esc_html_e( 'Buy Again', 'vela' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</li>
		<?php
	}
	echo '</ul>';
}

// Registration: ask for a first name so greetings and avatars feel personal.
add_action(
	'woocommerce_register_form_start',
	function () {
		$value = isset( $_POST['billing_first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_first_name'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		?>
		<p class="v-field">
			<label for="reg_billing_first_name" class="v-label"><?php esc_html_e( 'First name', 'vela' ); ?></label>
			<input type="text" class="v-input" name="billing_first_name" id="reg_billing_first_name" autocomplete="given-name" value="<?php echo esc_attr( $value ); ?>">
		</p>
		<?php
	}
);
add_action(
	'woocommerce_created_customer',
	function ( $customer_id ) {
		if ( ! empty( $_POST['billing_first_name'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$first = sanitize_text_field( wp_unslash( $_POST['billing_first_name'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			update_user_meta( $customer_id, 'first_name', $first );
			update_user_meta( $customer_id, 'billing_first_name', $first );
		}
	}
);
