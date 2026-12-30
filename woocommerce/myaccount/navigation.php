<?php
/**
 * Account navigation.
 *
 * @package Vela
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_navigation' );
?>
<nav class="woocommerce-MyAccount-navigation v-panel !p-3" aria-label="<?php esc_attr_e( 'Account pages', 'woocommerce' ); ?>">
	<ul class="flex lg:flex-col gap-1 overflow-x-auto v-scroll-x" role="list">
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
			<?php
			$current = vela_account_is_current( $endpoint );
			$logout  = 'customer-logout' === $endpoint;
			?>
			<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $endpoint ) ); ?> shrink-0 <?php echo $logout ? 'lg:border-t lg:border-light-outline-variant/40 lg:mt-2 lg:pt-2' : ''; ?>">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md font-label text-label-lg whitespace-nowrap v-focus <?php echo $current ? 'vela-grad-cta text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface'; ?>" <?php echo $current ? 'aria-current="page"' : ''; ?>>
					<?php vela_icon( vela_account_icon( $endpoint ), 18 ); ?>
					<?php echo esc_html( $label ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
<?php
do_action( 'woocommerce_after_account_navigation' );
