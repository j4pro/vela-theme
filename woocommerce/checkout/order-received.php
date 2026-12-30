<?php
/**
 * "Order received" message. Without an order (the shopper must sign in or
 * verify their email first) it becomes the heading of that screen.
 *
 * @package Vela
 * @version 8.8.0
 *
 * @var WC_Order|false $order
 */

defined( 'ABSPATH' ) || exit;

/** This filter is documented in woocommerce/templates/checkout/order-received.php */
$vela_message = apply_filters( 'woocommerce_thankyou_order_received_text', esc_html( __( 'Thank you. Your order has been received.', 'woocommerce' ) ), $order );

if ( $order ) : ?>
	<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received font-body text-body-lg text-light-on-surface"><?php echo $vela_message; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered HTML. ?></p>
	<?php
	return;
endif;
?>
<div class="woocommerce-thankyou-order-received max-w-[560px] mx-auto mb-6 flex flex-col items-center text-center gap-3">
	<span class="w-12 h-12 rounded-full bg-success/10 text-success inline-flex items-center justify-center"><?php vela_icon( 'check_circle', 26 ); ?></span>
	<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface text-balance"><?php echo $vela_message; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered HTML. ?></h1>
</div>
