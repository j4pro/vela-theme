<?php
/**
 * Single-page Cart & Checkout.
 *
 * @package Vela
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

$checkout = WC()->checkout();
?>
<div class="flex flex-col gap-gutter-lg lg:gap-gutter-xl">
	<div class="flex flex-wrap items-center justify-between gap-4">
		<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface"><?php esc_html_e( 'Your Cart & Checkout', 'vela' ); ?></h1>
		<?php vela_checkout_steps(); ?>
	</div>

	<?php
	do_action( 'woocommerce_before_checkout_form', $checkout );

	// If checkout registration is disabled and not logged in, the user cannot checkout.
	if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
		echo '<div class="v-card p-6">' . esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) ) . '</div>';
		return;
	}
	?>

	<form name="checkout" method="post" class="checkout woocommerce-checkout grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php esc_attr_e( 'Checkout', 'woocommerce' ); ?>" novalidate>

		<div class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
			<section id="vela-bag" class="v-panel scroll-mt-24" aria-label="<?php esc_attr_e( 'Shopping Cart', 'vela' ); ?>">
				<?php vela_checkout_bag(); ?>
			</section>

			<?php if ( $checkout->get_checkout_fields() ) : ?>
				<?php
				// Express wallets (Stripe Link / Apple Pay / Google Pay, PayPal…) hook in here; capture them and
				// render inside the Payment Method step instead of above the address form.
				ob_start();
				do_action( 'woocommerce_checkout_before_customer_details' );
				$vela_express = trim( (string) ob_get_clean() );
				?>
				<section class="v-panel scroll-mt-24" id="customer_details" aria-labelledby="vela-details-title">
					<div class="flex items-center justify-between gap-3 mb-4">
						<h2 id="vela-details-title" class="font-headline text-title-lg text-light-on-surface"><?php WC()->cart->needs_shipping() ? esc_html_e( 'Shipping Details', 'vela' ) : esc_html_e( 'Your Details', 'vela' ); ?></h2>
						<span class="font-label text-label-sm text-light-on-surface-variant"><?php esc_html_e( 'Step 2 of 3', 'vela' ); ?></span>
					</div>
					<div class="flex flex-col gap-5">
						<?php do_action( 'woocommerce_checkout_billing' ); ?>
						<?php do_action( 'woocommerce_checkout_shipping' ); ?>
					</div>
					<?php vela_checkout_shipping_methods(); ?>
				</section>
				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
			<?php endif; ?>

			<section id="vela-payment" class="v-panel scroll-mt-24" aria-labelledby="vela-payment-title">
				<div class="flex items-center justify-between gap-3 mb-4">
					<h2 id="vela-payment-title" class="font-headline text-title-lg text-light-on-surface"><?php esc_html_e( 'Payment Method', 'vela' ); ?></h2>
					<span class="font-label text-label-sm text-light-on-surface-variant"><?php esc_html_e( 'Step 3 of 3', 'vela' ); ?></span>
				</div>
				<?php if ( ! empty( $vela_express ) ) : ?>
					<div class="vela-express" role="group" aria-label="<?php esc_attr_e( 'Express checkout', 'vela' ); ?>">
						<?php echo $vela_express; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- third-party gateway markup. ?>
						<p class="vela-express__or" aria-hidden="true"><span><?php esc_html_e( 'or choose a payment method', 'vela' ); ?></span></p>
					</div>
				<?php endif; ?>
				<?php woocommerce_checkout_payment(); ?>
			</section>
		</div>

		<aside class="lg:col-span-4 lg:sticky lg:top-6 v-panel flex flex-col gap-5" aria-labelledby="order_review_heading">
			<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
			<h2 id="order_review_heading" class="font-headline text-title-lg text-light-on-surface"><?php esc_html_e( 'Order Summary', 'vela' ); ?></h2>

			<?php if ( wc_coupons_enabled() ) : ?>
				<div class="flex flex-col gap-2" data-vela-coupon>
					<label for="vela-coupon-code" class="sr-only"><?php esc_html_e( 'Promo code', 'vela' ); ?></label>
					<div class="flex items-center gap-2">
						<input id="vela-coupon-code" type="text" class="v-input rounded-full font-mono text-mono-sm uppercase flex-1 min-w-0" placeholder="<?php esc_attr_e( 'Promo code', 'vela' ); ?>" autocomplete="off" data-vela-coupon-input>
						<button type="button" class="v-btn v-btn--soft shrink-0" data-vela-coupon-apply><?php esc_html_e( 'Apply', 'vela' ); ?></button>
					</div>
					<?php vela_checkout_coupons(); ?>
				</div>
			<?php endif; ?>

			<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php woocommerce_order_review(); ?>
				<?php do_action( 'woocommerce_checkout_order_review' ); ?>
			</div>
			<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

			<?php vela_checkout_place_order(); ?>

			<ul class="flex items-center justify-center gap-4 text-light-on-surface-variant" role="list">
				<li class="inline-flex items-center gap-1 font-label text-label-sm"><?php vela_icon( 'verified_user', 15, 'text-light-primary' ); ?><?php esc_html_e( '256-bit SSL', 'vela' ); ?></li>
				<li class="inline-flex items-center gap-1 font-label text-label-sm"><?php vela_icon( 'assignment_return', 15, 'text-light-primary' ); ?><?php esc_html_e( '30-day returns', 'vela' ); ?></li>
			</ul>
		</aside>
	</form>

	<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
</div>
