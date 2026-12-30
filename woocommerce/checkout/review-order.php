<?php
/**
 * Order totals in the summary card (shipping choice lives in the Delivery Method cards).
 *
 * @package Vela
 * @version 5.2.0
 */

defined( 'ABSPATH' ) || exit;
?>
<table class="shop_table woocommerce-checkout-review-order-table v-totals">
	<caption class="sr-only"><?php esc_html_e( 'Order totals', 'vela' ); ?></caption>
	<tbody>
		<?php do_action( 'woocommerce_review_order_before_cart_contents' ); ?>
		<?php do_action( 'woocommerce_review_order_after_cart_contents' ); ?>
	</tbody>
	<tfoot>
		<tr class="cart-subtotal">
			<th scope="row"><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></th>
			<td><?php wc_cart_totals_subtotal_html(); ?></td>
		</tr>

		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
			<tr class="cart-discount coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
				<th scope="row">
					<?php
					$amount = $coupon->get_amount();
					/* translators: 1: code 2: amount */
					printf( esc_html__( 'Promo (%1$s%2$s)', 'vela' ), '<span class="uppercase">' . esc_html( $code ) . '</span>', $coupon->is_type( 'percent' ) ? esc_html( ' · ' . wc_format_localized_decimal( $amount ) . '%' ) : '' );
					?>
				</th>
				<td class="text-success">-<?php echo wp_kses_post( wc_price( WC()->cart->get_coupon_discount_amount( $code, WC()->cart->display_cart_ex_tax ) ) ); ?></td>
			</tr>
		<?php endforeach; ?>

		<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
			<?php do_action( 'woocommerce_review_order_before_shipping' ); ?>
			<?php
			$packages = WC()->shipping()->get_packages();
			foreach ( $packages as $i => $package ) :
				$chosen = WC()->session->chosen_shipping_methods[ $i ] ?? '';
				$rate   = $package['rates'][ $chosen ] ?? null;
				?>
				<tr class="woocommerce-shipping-totals shipping">
					<th scope="row"><?php echo $rate ? esc_html( $rate->get_label() ) : esc_html__( 'Shipping', 'woocommerce' ); ?></th>
					<td>
						<?php
						if ( ! $rate ) {
							echo '<span class="text-light-on-surface-variant">' . esc_html__( 'Calculated next', 'vela' ) . '</span>';
						} elseif ( (float) $rate->get_cost() <= 0 ) {
							echo '<span class="text-success">' . esc_html__( 'Free', 'vela' ) . '</span>';
						} else {
							$cost = WC()->cart->display_prices_including_tax() ? (float) $rate->get_cost() + array_sum( $rate->get_taxes() ) : (float) $rate->get_cost();
							echo wp_kses_post( wc_price( $cost ) );
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
			<?php do_action( 'woocommerce_review_order_after_shipping' ); ?>
		<?php endif; ?>

		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
			<tr class="fee">
				<th scope="row"><?php echo esc_html( $fee->name ); ?></th>
				<td class="<?php echo $fee->amount < 0 ? 'text-success' : ''; ?>"><?php wc_cart_totals_fee_html( $fee ); ?></td>
			</tr>
		<?php endforeach; ?>

		<?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
			<?php if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) : ?>
				<?php foreach ( WC()->cart->get_tax_totals() as $code => $tax ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited ?>
					<tr class="tax-rate tax-rate-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
						<th scope="row"><?php echo esc_html( $tax->label ); ?></th>
						<td><?php echo wp_kses_post( $tax->formatted_amount ); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php else : ?>
				<tr class="tax-total">
					<th scope="row"><?php echo esc_html( WC()->countries->tax_or_vat() ); ?></th>
					<td><?php wc_cart_totals_taxes_total_html(); ?></td>
				</tr>
			<?php endif; ?>
		<?php endif; ?>

		<?php do_action( 'woocommerce_review_order_before_order_total' ); ?>

		<tr class="order-total">
			<th scope="row"><?php esc_html_e( 'Total', 'woocommerce' ); ?></th>
			<td><?php wc_cart_totals_order_total_html(); ?></td>
		</tr>

		<?php do_action( 'woocommerce_review_order_after_order_total' ); ?>
	</tfoot>
</table>
