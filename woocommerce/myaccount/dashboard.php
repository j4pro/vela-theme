<?php
/**
 * Account dashboard → recent orders (matches the "Order History" view).
 *
 * @package Vela
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

$orders = wc_get_orders(
	apply_filters(
		'woocommerce_my_account_my_orders_query',
		array(
			'customer' => get_current_user_id(),
			'limit'    => 5,
			'paginate' => false,
		)
	)
);
?>
<h2 class="sr-only"><?php esc_html_e( 'Recent orders', 'vela' ); ?></h2>
<?php
vela_account_order_cards( $orders );

if ( count( $orders ) >= 5 ) {
	echo '<a class="self-start font-label text-label-lg text-light-primary hover:underline inline-flex items-center gap-1 rounded v-focus" href="' . esc_url( wc_get_account_endpoint_url( 'orders' ) ) . '">' . esc_html__( 'See all orders', 'vela' ) . vela_get_icon( 'arrow_forward', 18 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

do_action( 'woocommerce_account_dashboard' );
do_action( 'woocommerce_before_my_account' ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment
do_action( 'woocommerce_after_my_account' ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment
