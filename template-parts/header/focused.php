<?php
/**
 * Focused task-flow header for checkout and order confirmation.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$is_received = is_wc_endpoint_url( 'order-received' );
$order       = null;
if ( $is_received ) {
	$order_id = absint( get_query_var( 'order-received' ) );
	$order    = $order_id ? wc_get_order( $order_id ) : null;
	$key      = isset( $_GET['key'] ) ? wc_clean( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $order && ! hash_equals( $order->get_order_key(), $key ) ) {
		$order = null;
	}
}
$back_url  = $is_received ? home_url( '/' ) : wc_get_page_permalink( 'shop' );
$back_text = $is_received ? __( 'Back to Store', 'vela' ) : __( 'Continue Shopping', 'vela' );
?>
<header class="bg-light-surface-container-lowest shadow-[0_1px_0_rgba(15,23,42,0.06)]">
	<div class="<?php echo esc_attr( vela_container() ); ?> h-16 lg:h-[72px] grid grid-cols-3 items-center gap-4">
		<a href="<?php echo esc_url( $back_url ); ?>" class="justify-self-start inline-flex items-center gap-2 font-label text-label-lg text-light-on-surface-variant hover:text-light-primary rounded v-focus">
			<?php vela_icon( 'arrow_back', 18 ); ?><span class="hidden sm:inline"><?php echo esc_html( $back_text ); ?></span><span class="sm:hidden sr-only"><?php echo esc_html( $back_text ); ?></span>
		</a>
		<div class="justify-self-center"><?php vela_logo( false ); ?></div>
		<div class="justify-self-end">
			<?php if ( $order ) : ?>
				<span class="font-mono text-mono-sm text-light-primary uppercase"><?php
					/* translators: %s order number */
					printf( esc_html__( 'Order #%s', 'vela' ), esc_html( $order->get_order_number() ) );
				?></span>
			<?php else : ?>
				<span class="inline-flex items-center gap-1.5 font-label text-label-md text-success">
					<?php vela_icon( 'lock', 18 ); ?><span class="hidden sm:inline"><?php esc_html_e( 'Encrypted Checkout', 'vela' ); ?></span><span class="sm:hidden sr-only"><?php esc_html_e( 'Encrypted Checkout', 'vela' ); ?></span>
				</span>
			<?php endif; ?>
		</div>
	</div>
</header>
