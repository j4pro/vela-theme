<?php
/**
 * Slide-over cart drawer. Content lives in cart/mini-cart.php (refreshed via fragments).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;
$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>
<div id="vela-cart-drawer" class="v-drawer v-drawer--right" role="dialog" aria-modal="true" aria-labelledby="vela-cart-title" hidden>
	<div class="v-drawer__scrim" data-vela-close></div>
	<div class="v-drawer__panel max-w-[460px]">
		<div class="flex items-center justify-between gap-3 px-5 sm:px-6 h-16 border-b border-light-outline-variant/40 shrink-0">
			<div class="flex items-center gap-2.5">
				<?php vela_icon( 'shopping_bag', 20, 'text-light-primary' ); ?>
				<h2 id="vela-cart-title" class="font-headline text-headline-md text-[20px] leading-7"><?php esc_html_e( 'Your Cart', 'vela' ); ?></h2>
				<span class="vela-drawer-count inline-flex items-center justify-center min-w-[22px] h-[22px] px-1.5 rounded-full vela-grad-cta text-light-on-primary font-label text-label-sm tabular-nums"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
			</div>
			<button type="button" class="w-10 h-10 rounded-full inline-flex items-center justify-center bg-light-surface-container-low hover:bg-light-surface-container v-focus" data-vela-close>
				<?php vela_icon( 'close', 20 ); ?><span class="sr-only"><?php esc_html_e( 'Close cart', 'vela' ); ?></span>
			</button>
		</div>
		<div class="widget_shopping_cart_content">
			<?php woocommerce_mini_cart(); ?>
		</div>
	</div>
</div>
