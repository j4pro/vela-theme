<?php
/**
 * Empty catalog state.
 *
 * @package Vela
 * @version 7.8.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="woocommerce-no-products-found rounded-lg bg-light-surface-container-lowest vela-section-surface p-10 flex flex-col items-center text-center gap-3">
	<span class="w-14 h-14 rounded-full bg-light-primary/10 text-light-primary inline-flex items-center justify-center"><?php vela_icon( 'search', 26 ); ?></span>
	<h2 class="font-headline text-title-lg"><?php esc_html_e( 'No products match these filters', 'vela' ); ?></h2>
	<p class="font-body text-body-md text-light-on-surface-variant max-w-sm"><?php esc_html_e( 'Try a different price range, remove a filter, or browse all departments.', 'vela' ); ?></p>
	<a class="v-btn v-btn--primary mt-2" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse All', 'vela' ); ?></a>
</div>
