<?php
/**
 * Simple product add-to-cart.
 *
 * @package Vela
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product->is_purchasable() ) {
	return;
}

if ( $product->is_in_stock() ) : ?>

	<?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>

	<form class="cart flex flex-col gap-4" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data' data-vela-atc>
		<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>
		<div class="flex items-center gap-3">
			<?php
			do_action( 'woocommerce_before_add_to_cart_quantity' );

			woocommerce_quantity_input(
				array(
					'min_value'   => $product->get_min_purchase_quantity(),
					'max_value'   => $product->get_max_purchase_quantity(),
					'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(), // phpcs:ignore WordPress.Security.NonceVerification.Missing
				)
			);

			do_action( 'woocommerce_after_add_to_cart_quantity' );
			?>
			<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="single_add_to_cart_button v-btn v-btn--primary v-btn--lg flex-1" data-unit-price="<?php echo esc_attr( wc_get_price_to_display( $product ) ); ?>">
				<?php vela_icon( 'shopping_bag', 20 ); ?>
				<span><?php echo esc_html( $product->single_add_to_cart_text() ); ?></span>
				<span class="tabular-nums" data-vela-atc-total aria-hidden="true">— <?php echo wp_kses_post( wc_price( wc_get_price_to_display( $product ) ) ); ?></span>
			</button>
		</div>
		<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
	</form>

	<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>

<?php endif; ?>
