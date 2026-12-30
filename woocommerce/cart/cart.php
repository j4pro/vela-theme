<?php
/**
 * Classic cart page (used when single-page checkout is disabled).
 *
 * @package Vela
 * @version 7.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );
?>
<div class="flex flex-col gap-gutter-lg lg:gap-gutter-xl">
	<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg"><?php esc_html_e( 'Your Cart', 'vela' ); ?></h1>
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
		<form class="woocommerce-cart-form lg:col-span-8 v-panel" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
			<?php do_action( 'woocommerce_before_cart_table' ); ?>
			<ul class="woocommerce-cart-form__contents flex flex-col" role="list">
				<?php do_action( 'woocommerce_before_cart_contents' ); ?>
				<?php
				foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
					$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
						continue;
					}
					$name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
					$permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					?>
					<li class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?> flex flex-wrap sm:flex-nowrap items-center gap-4 border-t first:border-t-0 border-light-outline-variant/30 py-4">
						<span class="w-20 h-20 rounded-md overflow-hidden bg-light-surface-container-low shrink-0"><?php echo $_product->get_image( 'woocommerce_gallery_thumbnail', array( 'class' => 'w-full h-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div class="flex-1 min-w-0 flex flex-col gap-1">
							<?php if ( $permalink ) : ?>
								<a class="font-headline text-title-lg hover:text-light-primary rounded v-focus" href="<?php echo esc_url( $permalink ); ?>"><?php echo wp_kses_post( $name ); ?></a>
							<?php else : ?>
								<span class="font-headline text-title-lg"><?php echo wp_kses_post( $name ); ?></span>
							<?php endif; ?>
							<div class="font-body text-body-md text-light-on-surface-variant v-item-meta"><?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<?php
							if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
								echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification font-label text-label-sm text-warning">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $_product->get_id() ) );
							}
							?>
						</div>
						<div class="flex items-center gap-4 ml-auto">
							<?php
							if ( $_product->is_sold_individually() ) {
								$min_quantity = 1;
								$max_quantity = 1;
							} else {
								$min_quantity = 0;
								$max_quantity = $_product->get_max_purchase_quantity();
							}
							$product_quantity = woocommerce_quantity_input(
								array(
									'input_name'   => "cart[{$cart_item_key}][qty]",
									'input_value'  => $cart_item['quantity'],
									'max_value'    => $max_quantity,
									'min_value'    => $min_quantity,
									'product_name' => $_product->get_name(),
								),
								$_product,
								false
							);
							echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
							<span class="font-headline text-title-lg tabular-nums min-w-[88px] text-right"><?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php
							echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								'woocommerce_cart_item_remove_link',
								sprintf(
									'<a role="button" href="%s" class="remove v-icon-btn v-icon-btn--ghost w-8 h-8" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s</a>',
									esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
									/* translators: %s is the product name */
									esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $name ) ) ),
									esc_attr( $_product->get_id() ),
									esc_attr( $_product->get_sku() ),
									vela_get_icon( 'close', 18 )
								),
								$cart_item_key
							);
							?>
						</div>
					</li>
				<?php endforeach; ?>
				<?php do_action( 'woocommerce_cart_contents' ); ?>
			</ul>
			<div class="actions flex flex-wrap items-center justify-between gap-3 border-t border-light-outline-variant/30 pt-4">
				<?php if ( wc_coupons_enabled() ) : ?>
					<div class="coupon flex items-center gap-2">
						<label for="coupon_code" class="sr-only"><?php esc_html_e( 'Coupon:', 'woocommerce' ); ?></label>
						<input type="text" name="coupon_code" class="v-input rounded-full font-mono text-mono-sm uppercase w-44" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Promo code', 'vela' ); ?>" />
						<button type="submit" class="v-btn v-btn--soft" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>"><?php esc_html_e( 'Apply', 'vela' ); ?></button>
						<?php do_action( 'woocommerce_cart_coupon' ); ?>
					</div>
				<?php endif; ?>
				<button type="submit" class="v-btn v-btn--outline" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>"><?php esc_html_e( 'Update cart', 'vela' ); ?></button>
				<?php do_action( 'woocommerce_cart_actions' ); ?>
				<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
			</div>
			<?php do_action( 'woocommerce_after_cart_contents' ); ?>
			<?php do_action( 'woocommerce_after_cart_table' ); ?>
		</form>

		<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
		<div class="cart-collaterals lg:col-span-4 lg:sticky lg:top-24">
			<?php do_action( 'woocommerce_cart_collaterals' ); ?>
		</div>
	</div>
</div>
<?php
do_action( 'woocommerce_after_cart' );
