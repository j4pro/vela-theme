<?php
/**
 * Empty cart.
 *
 * @package Vela
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_cart_is_empty' );
?>
<div class="v-panel max-w-[640px] mx-auto flex flex-col items-center text-center gap-4 py-12">
	<span class="w-16 h-16 rounded-full bg-light-primary/10 text-light-primary inline-flex items-center justify-center"><?php vela_icon( 'shopping_bag', 28 ); ?></span>
	<h1 class="font-display text-headline-md"><?php esc_html_e( 'Your cart is empty', 'vela' ); ?></h1>
	<p class="font-body text-body-md text-light-on-surface-variant max-w-sm"><?php esc_html_e( 'Browse curated essentials, flash deals and bundles — your picks will show up here.', 'vela' ); ?></p>
	<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
		<a class="v-btn v-btn--primary wc-backward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php esc_html_e( 'Start Shopping', 'vela' ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></a>
	<?php endif; ?>
</div>
