<?php
/**
 * Order confirmation.
 *
 * @package Vela
 * @version 8.1.0
 *
 * @var WC_Order|false $order
 */

defined( 'ABSPATH' ) || exit;

// The default order details table is replaced by the receipt below.
remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 10 );

if ( ! $order ) :
	?>
	<div class="max-w-[800px] mx-auto v-panel text-center flex flex-col items-center gap-3">
		<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg"><?php esc_html_e( 'Thank you. Your order has been received.', 'woocommerce' ); ?></h1>
		<a class="v-btn v-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Continue Shopping', 'vela' ); ?></a>
	</div>
	<?php
	return;
endif;

do_action( 'woocommerce_before_thankyou', $order->get_id() );

if ( $order->has_status( 'failed' ) ) :
	?>
	<div class="max-w-[800px] mx-auto v-panel flex flex-col items-center text-center gap-4">
		<span class="w-14 h-14 rounded-full bg-light-error-container text-light-error inline-flex items-center justify-center"><?php vela_icon( 'error', 28 ); ?></span>
		<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg"><?php esc_html_e( 'Payment didn’t go through', 'vela' ); ?></h1>
		<p class="font-body text-body-md text-light-on-surface-variant"><?php esc_html_e( 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce' ); ?></p>
		<div class="flex flex-wrap justify-center gap-3">
			<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="v-btn v-btn--primary"><?php esc_html_e( 'Pay', 'woocommerce' ); ?></a>
			<?php if ( is_user_logged_in() ) : ?>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="v-btn v-btn--soft"><?php esc_html_e( 'My account', 'woocommerce' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return;
endif;

$first     = $order->get_billing_first_name();
$email     = $order->get_billing_email();
$created   = $order->get_date_created();
$items     = $order->get_items();
$count     = $order->get_item_count();
$methods   = $order->get_shipping_methods();
$ship_name = $methods ? reset( $methods )->get_name() : '';
$needs_pay = $order->needs_payment();
$on_hold   = $order->has_status( 'on-hold' );
$eta_from  = $created ? ( clone $created )->modify( '+2 weekdays' ) : null;
$eta_to    = $created ? ( clone $created )->modify( '+4 weekdays' ) : null;
$view_url  = is_user_logged_in() && $order->get_customer_id() === get_current_user_id() ? $order->get_view_order_url() : wc_get_page_permalink( 'myaccount' );
$is_local  = false;
foreach ( $methods as $m ) {
	if ( in_array( $m->get_method_id(), array( 'local_pickup', 'pickup_location' ), true ) ) {
		$is_local = true;
	}
}
?>
<div class="max-w-[1040px] mx-auto flex flex-col gap-gutter-lg lg:gap-gutter-xl woocommerce-order">
	<section class="v-panel text-center flex flex-col items-center gap-3 sm:p-8" aria-labelledby="vela-thanks-title">
		<span class="w-12 h-12 rounded-full bg-success/10 text-success inline-flex items-center justify-center"><?php vela_icon( 'check_circle', 26 ); ?></span>
		<h1 id="vela-thanks-title" class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface text-balance woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received">
			<?php
			if ( $first ) {
				/* translators: %s first name */
				printf( esc_html__( 'Thank you, %s — your order is confirmed!', 'vela' ), esc_html( $first ) );
			} else {
				esc_html_e( 'Thank you — your order is confirmed!', 'vela' );
			}
			?>
		</h1>
		<?php if ( $email ) : ?>
			<p class="font-body text-body-md text-light-on-surface-variant">
				<?php
				/* translators: %s email */
				printf( esc_html__( 'We’ve sent your receipt and tracking link to %s.', 'vela' ), '<strong class="text-light-on-surface font-normal">' . esc_html( $email ) . '</strong>' );
				?>
			</p>
		<?php endif; ?>

		<ol class="w-full max-w-[680px] grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-light-outline-variant/40 mt-4 pt-5" aria-label="<?php esc_attr_e( 'Order progress', 'vela' ); ?>">
			<li class="flex flex-col items-center gap-1.5">
				<span class="px-3 py-0.5 rounded-full vela-grad-cta text-light-on-primary font-label text-label-md"><?php esc_html_e( 'Order Confirmed', 'vela' ); ?></span>
				<span class="font-label text-label-md text-light-on-surface-variant"><?php echo $created ? esc_html( wc_format_datetime( $created ) ) : ''; ?></span>
			</li>
			<li class="flex flex-col items-center gap-1.5">
				<span class="px-3 py-0.5 rounded-full bg-light-surface-container-low text-light-on-surface font-label text-label-md"><?php echo ( $needs_pay || $on_hold ) ? esc_html__( 'Awaiting Payment', 'vela' ) : esc_html__( 'Preparing Shipment', 'vela' ); ?></span>
				<span class="font-label text-label-md text-light-on-surface-variant"><?php echo ( $needs_pay || $on_hold ) ? esc_html__( 'Ships once paid', 'vela' ) : esc_html__( 'Ships today', 'vela' ); ?></span>
			</li>
			<li class="flex flex-col items-center gap-1.5">
				<span class="px-3 py-0.5 rounded-full bg-light-surface-container-low text-light-on-surface font-label text-label-md"><?php echo $is_local ? esc_html__( 'Ready for Pickup', 'vela' ) : esc_html( $ship_name ? $ship_name : __( 'Delivery', 'vela' ) ); ?></span>
				<span class="font-label text-label-md text-light-on-surface-variant">
					<?php
					if ( $eta_from && $eta_to && $order->needs_shipping_address() ) {
						/* translators: 1: from date 2: to date */
						printf( esc_html__( 'Est. %1$s – %2$s', 'vela' ), esc_html( wc_format_datetime( $eta_from, 'M j' ) ), esc_html( wc_format_datetime( $eta_to, 'M j' ) ) );
					} else {
						esc_html_e( 'We’ll email you when it’s ready', 'vela' );
					}
					?>
				</span>
			</li>
		</ol>
	</section>

	<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>

	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
		<div class="lg:col-span-7 flex flex-col gap-gutter-md">
			<section class="v-panel" aria-labelledby="vela-items-title">
				<h2 id="vela-items-title" class="font-headline text-title-lg mb-2">
					<?php
					/* translators: %d item count */
					printf( esc_html__( 'Items in Your Order (%d)', 'vela' ), (int) $count );
					?>
				</h2>
				<ul class="flex flex-col" role="list">
					<?php
					foreach ( $items as $item_id => $item ) :
						$p = $item->get_product();
						if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
							continue;
						}
						$meta = wc_display_item_meta(
							$item,
							array(
								'echo'      => false,
								'before'    => '',
								'after'     => '',
								'separator' => ' · ',
								'label_before' => '<span class="sr-only">',
								'label_after'  => ': </span>',
							)
						);
						?>
						<li class="flex items-center gap-4 border-t border-light-outline-variant/30 py-4">
							<span class="w-14 h-14 rounded-md overflow-hidden bg-light-surface-container-low shrink-0"><?php echo $p ? $p->get_image( 'woocommerce_gallery_thumbnail', array( 'class' => 'w-full h-full object-cover', 'alt' => '' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<div class="flex-1 min-w-0">
								<p class="font-label text-label-lg text-light-on-surface"><?php echo esc_html( $item->get_name() ); ?></p>
								<p class="font-body text-body-md text-light-on-surface-variant"><?php echo wp_kses_post( wp_strip_all_tags( $meta ) ? $meta . ' · ' : '' ); ?><?php
									/* translators: %d quantity */
									printf( esc_html__( 'Qty %d', 'vela' ), (int) $item->get_quantity() );
								?></p>
							</div>
							<span class="font-headline text-title-lg tabular-nums"><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>

			<section class="v-panel grid grid-cols-1 sm:grid-cols-2 gap-5" aria-label="<?php esc_attr_e( 'Delivery and payment', 'vela' ); ?>">
				<div class="flex flex-col gap-1.5">
					<h2 class="font-label text-label-md text-light-on-surface-variant"><?php echo $order->needs_shipping_address() ? esc_html__( 'Shipping Address', 'vela' ) : esc_html__( 'Billing Address', 'vela' ); ?></h2>
					<address class="not-italic font-body text-body-md text-light-on-surface"><?php echo wp_kses_post( $order->needs_shipping_address() ? $order->get_formatted_shipping_address() : $order->get_formatted_billing_address() ); ?></address>
				</div>
				<div class="flex flex-col gap-1.5">
					<h2 class="font-label text-label-md text-light-on-surface-variant"><?php esc_html_e( 'Payment Method', 'vela' ); ?></h2>
					<p class="font-body text-body-md text-light-on-surface"><?php echo esc_html( $order->get_payment_method_title() ); ?></p>
					<?php if ( $ship_name ) : ?>
						<p class="font-body text-body-md text-light-on-surface"><?php echo esc_html( $ship_name ); ?> (<?php echo (float) $order->get_shipping_total() > 0 ? wp_kses_post( wc_price( $order->get_shipping_total(), array( 'currency' => $order->get_currency() ) ) ) : esc_html__( 'Free', 'vela' ); ?>)</p>
					<?php endif; ?>
				</div>
			</section>
		</div>

		<aside class="lg:col-span-5 v-panel flex flex-col gap-5" aria-labelledby="vela-pay-title">
			<h2 id="vela-pay-title" class="font-headline text-title-lg"><?php esc_html_e( 'Payment Summary', 'vela' ); ?></h2>
			<table class="v-totals">
				<caption class="sr-only"><?php esc_html_e( 'Order totals', 'vela' ); ?></caption>
				<tfoot>
					<?php foreach ( $order->get_order_item_totals() as $key => $total ) : ?>
						<?php
						if ( 'payment_method' === $key ) {
							continue;
						}
						$row_class = 'order_total' === $key ? 'order-total' : '';
						$is_disc   = 'discount' === $key || str_starts_with( (string) $key, 'fee' ) && str_contains( (string) $total['value'], '-' );
						if ( 'discount' === $key && $order->get_coupon_codes() ) {
							/* translators: %s: coupon codes */
							$total['label'] = sprintf( __( 'Promo (%s)', 'vela' ), strtoupper( implode( ', ', $order->get_coupon_codes() ) ) );
						}
						if ( 'shipping' === $key ) {
							$total['label'] = $order->get_shipping_method() ? $order->get_shipping_method() : $total['label'];
							$total['value'] = (float) $order->get_shipping_total() > 0 ? wc_price( (float) $order->get_shipping_total() + (float) $order->get_shipping_tax(), array( 'currency' => $order->get_currency() ) ) : '<span class="text-success">' . esc_html__( 'Free', 'vela' ) . '</span>';
						}
						?>
						<tr class="<?php echo esc_attr( $row_class ); ?>">
							<th scope="row"><?php echo 'order_total' === $key ? esc_html__( 'Total Paid', 'vela' ) : esc_html( rtrim( $total['label'], ':' ) ); ?></th>
							<td class="<?php echo $is_disc ? 'text-success' : ''; ?>"><?php echo wp_kses_post( $total['value'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tfoot>
			</table>
			<div class="flex flex-col gap-2.5">
				<a href="<?php echo esc_url( $view_url ); ?>" class="v-btn v-btn--primary v-btn--lg w-full"><?php vela_icon( 'local_shipping', 18 ); ?><?php esc_html_e( 'Track Order in Account', 'vela' ); ?></a>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="v-btn v-btn--soft w-full"><?php esc_html_e( 'Continue Shopping', 'vela' ); ?></a>
			</div>
		</aside>
	</div>

	<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
</div>
