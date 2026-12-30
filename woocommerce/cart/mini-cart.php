<?php
/**
 * Drawer cart contents (replaces WooCommerce mini-cart).
 *
 * @package Vela
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' );

if ( WC()->cart->is_empty() ) :
	?>
	<div class="flex-1 flex flex-col items-center justify-center text-center gap-4 px-6 py-16">
		<span class="w-16 h-16 rounded-full bg-light-primary/10 text-light-primary inline-flex items-center justify-center"><?php vela_icon( 'shopping_bag', 28 ); ?></span>
		<p class="font-headline text-title-lg"><?php esc_html_e( 'Your cart is empty', 'vela' ); ?></p>
		<p class="font-body text-body-md text-light-on-surface-variant max-w-xs"><?php esc_html_e( 'Browse curated essentials and add your favorites here.', 'vela' ); ?></p>
		<a class="v-btn v-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Start Shopping', 'vela' ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></a>
	</div>
	<?php
	do_action( 'woocommerce_after_mini_cart' );
	return;
endif;

$progress = vela_free_shipping_progress();
$upsell   = vela_cart_upsell();
?>
<?php if ( $progress['threshold'] > 0 ) : ?>
	<div class="px-5 sm:px-6 py-3 vela-grad-bar border-b border-light-outline-variant/30 shrink-0">
		<div class="flex items-center justify-between gap-3 mb-2">
			<p class="inline-flex items-center gap-1.5 font-label text-label-md text-light-primary">
				<?php vela_icon( 'local_shipping', 16 ); ?>
				<?php
				if ( $progress['unlocked'] ) {
					esc_html_e( 'Free Express Shipping Unlocked!', 'vela' );
				} else {
					/* translators: %s amount remaining */
					printf( esc_html__( 'You’re %s away from free express shipping', 'vela' ), wp_kses_post( wc_price( $progress['remaining'] ) ) );
				}
				?>
			</p>
			<span class="font-mono text-mono-sm text-light-primary tabular-nums"><?php echo esc_html( $progress['percent'] ); ?>%</span>
		</div>
		<div class="h-1.5 rounded-full bg-light-primary/10 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( $progress['percent'] ); ?>" aria-label="<?php esc_attr_e( 'Progress towards free shipping', 'vela' ); ?>">
			<div class="h-full rounded-full vela-grad-cta" style="width:<?php echo esc_attr( $progress['percent'] ); ?>%"></div>
		</div>
	</div>
<?php endif; ?>

<div class="flex-1 min-h-0 overflow-y-auto px-5 sm:px-6 py-2">
	<ul class="woocommerce-mini-cart cart_list product_list_widget divide-y divide-light-outline-variant/30">
		<?php
		do_action( 'woocommerce_before_mini_cart_contents' );

		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

			if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				continue;
			}
			$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
			$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_gallery_thumbnail', array( 'class' => 'w-full h-full object-cover', 'alt' => '' ) ), $cart_item, $cart_item_key );
			$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
			$line_total        = apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key );
			$max               = $_product->get_max_purchase_quantity();
			?>
			<li class="woocommerce-mini-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ); ?> flex gap-4 py-4">
				<span class="w-16 h-16 rounded-md overflow-hidden bg-light-surface-container-low shrink-0 vela-card-shadow"><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div class="flex-1 min-w-0 flex flex-col gap-1.5">
					<div class="flex items-start justify-between gap-2">
						<p class="font-headline text-[15px] leading-5 font-semibold text-light-on-surface">
							<?php if ( $product_permalink ) : ?>
								<a href="<?php echo esc_url( $product_permalink ); ?>" class="hover:text-light-primary rounded v-focus"><?php echo wp_kses_post( $product_name ); ?></a>
							<?php else : ?>
								<?php echo wp_kses_post( $product_name ); ?>
							<?php endif; ?>
						</p>
						<?php
						echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							'woocommerce_cart_item_remove_link',
							sprintf(
								'<a role="button" href="%s" class="remove remove_from_cart_button v-icon-btn v-icon-btn--ghost w-8 h-8 -mt-1 -mr-1 shrink-0" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s" data-success_message="%s">%s</a>',
								esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
								/* translators: %s product name */
								esc_attr( sprintf( __( 'Remove %s from cart', 'vela' ), wp_strip_all_tags( $product_name ) ) ),
								esc_attr( $product_id ),
								esc_attr( $cart_item_key ),
								esc_attr( $_product->get_sku() ),
								/* translators: %s product name */
								esc_attr( sprintf( __( '“%s” has been removed from your cart', 'vela' ), wp_strip_all_tags( $product_name ) ) ),
								vela_get_icon( 'close', 16 )
							),
							$cart_item_key
						);
						?>
					</div>
					<div class="font-label text-label-md text-light-on-surface-variant v-item-meta"><?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="flex items-center justify-between gap-3 mt-0.5">
						<?php vela_cart_qty_stepper( $cart_item_key, (int) $cart_item['quantity'], (int) $max, wp_strip_all_tags( $product_name ), $_product->is_sold_individually() ); ?>
						<span class="font-headline text-title-lg tabular-nums"><?php echo wp_kses_post( $line_total ); ?></span>
					</div>
				</div>
			</li>
			<?php
		}

		do_action( 'woocommerce_mini_cart_contents' );
		?>
	</ul>

	<?php if ( $upsell ) : ?>
		<?php $reason = vela_cart_upsell_reason( $upsell->get_id() ); ?>
		<div class="my-3 rounded-md bg-light-surface-container-low border border-light-outline-variant/40 p-3 flex items-center gap-3">
			<span class="w-12 h-12 rounded overflow-hidden bg-light-surface-container-lowest shrink-0"><?php echo $upsell->get_image( 'woocommerce_gallery_thumbnail', array( 'class' => 'w-full h-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div class="flex-1 min-w-0">
				<p class="font-label text-label-lg text-light-on-surface truncate"><a class="hover:text-light-primary rounded v-focus" href="<?php echo esc_url( $upsell->get_permalink() ); ?>"><?php echo esc_html( $upsell->get_name() ); ?></a></p>
				<p class="font-body text-label-md text-light-on-surface-variant truncate">
					<?php echo wp_kses_post( wc_price( wc_get_price_to_display( $upsell ) ) ); ?>
					<?php if ( $reason ) : ?>
						· <?php
						/* translators: %s product name */
						printf( esc_html__( 'Pairs with %s', 'vela' ), esc_html( $reason ) );
						?>
					<?php endif; ?>
				</p>
			</div>
			<?php if ( $upsell->supports( 'ajax_add_to_cart' ) ) : ?>
				<a href="<?php echo esc_url( $upsell->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $upsell->get_id() ); ?>" class="add_to_cart_button ajax_add_to_cart v-btn v-btn--outline v-btn--sm shrink-0" rel="nofollow" role="button"><?php vela_icon( 'add', 16 ); ?><?php esc_html_e( 'Add', 'vela' ); ?><span class="sr-only"> <?php echo esc_html( $upsell->get_name() ); ?></span></a>
			<?php else : ?>
				<a href="<?php echo esc_url( $upsell->get_permalink() ); ?>" class="v-btn v-btn--outline v-btn--sm shrink-0"><?php esc_html_e( 'View', 'vela' ); ?><span class="sr-only"> <?php echo esc_html( $upsell->get_name() ); ?></span></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>

<div class="shrink-0 border-t border-light-outline-variant/40 px-5 sm:px-6 py-4 flex flex-col gap-3 bg-light-surface-container-lowest">
	<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
		<div class="flex items-center justify-between gap-3 rounded-md vela-grad-bar border border-light-primary/15 px-3 py-2 font-label text-label-md text-light-primary">
			<span class="inline-flex items-center gap-1.5"><?php vela_icon( 'sell', 16 ); ?>
				<?php
				/* translators: %s coupon code */
				printf( esc_html__( 'Promo %s applied', 'vela' ), '<span class="font-mono text-mono-sm uppercase">' . esc_html( $code ) . '</span>' );
				?>
			</span>
			<span class="tabular-nums">-<?php echo wp_kses_post( wc_price( WC()->cart->get_coupon_discount_amount( $code, WC()->cart->display_cart_ex_tax ) ) ); ?></span>
		</div>
	<?php endforeach; ?>

	<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>

	<div class="flex items-baseline justify-between gap-3">
		<span class="font-body text-body-md text-light-on-surface-variant"><?php esc_html_e( 'Estimated Total', 'vela' ); ?></span>
		<span class="flex items-baseline gap-2">
			<?php if ( WC()->cart->get_discount_total() > 0 ) : ?>
				<del class="font-body text-body-md text-light-on-surface-variant tabular-nums"><?php echo wp_kses_post( wc_price( WC()->cart->get_displayed_subtotal() ) ); ?></del>
			<?php endif; ?>
			<span class="font-display text-headline-md tabular-nums"><?php echo wp_kses_post( wc_price( (float) WC()->cart->get_displayed_subtotal() - (float) WC()->cart->get_discount_total() - ( WC()->cart->display_prices_including_tax() ? (float) WC()->cart->get_discount_tax() : 0 ) ) ); ?></span>
		</span>
	</div>
	<p class="font-label text-label-sm text-light-on-surface-variant -mt-2"><?php esc_html_e( 'Shipping and taxes calculated at checkout.', 'vela' ); ?></p>

	<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="v-btn v-btn--primary v-btn--lg w-full checkout wc-forward"><?php esc_html_e( 'Proceed to Checkout', 'vela' ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></a>
	<div class="flex items-center justify-between gap-3">
		<button type="button" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary rounded v-focus" data-vela-close><?php esc_html_e( 'Continue Shopping', 'vela' ); ?></button>
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="font-label text-label-md text-light-primary hover:underline rounded v-focus"><?php esc_html_e( 'View full cart', 'vela' ); ?></a>
	</div>
	<?php do_action( 'woocommerce_widget_shopping_cart_after_buttons' ); ?>
</div>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
