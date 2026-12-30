<?php
/**
 * Order history.
 *
 * @package Vela
 * @version 9.5.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders );
?>
<h2 class="sr-only"><?php esc_html_e( 'Order History', 'vela' ); ?></h2>
<?php vela_account_order_cards( $has_orders ? $customer_orders->orders : array() ); ?>

<?php if ( $has_orders && 1 < $customer_orders->max_num_pages ) : ?>
	<nav class="v-pagination" aria-label="<?php esc_attr_e( 'Order pages', 'vela' ); ?>">
		<ul>
			<?php if ( 1 !== $current_page ) : ?>
				<li><a class="prev" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>"><?php vela_icon( 'chevron_left', 18 ); ?><span class="sr-only"><?php esc_html_e( 'Previous', 'woocommerce' ); ?></span></a></li>
			<?php endif; ?>
			<li><span class="current"><?php echo esc_html( $current_page ); ?></span></li>
			<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?>
				<li><a class="next" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>"><span class="sr-only"><?php esc_html_e( 'Next', 'woocommerce' ); ?></span><?php vela_icon( 'chevron_right', 18 ); ?></a></li>
			<?php endif; ?>
		</ul>
	</nav>
<?php endif; ?>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
