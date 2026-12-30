<?php
/**
 * Proceed to checkout button.
 *
 * @package Vela
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;
?>
<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-button v-btn v-btn--primary v-btn--lg w-full wc-forward">
	<?php vela_icon( 'lock', 18 ); ?><?php esc_html_e( 'Proceed to Checkout', 'vela' ); ?>
</a>
