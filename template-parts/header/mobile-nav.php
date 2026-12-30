<?php
/**
 * Off-canvas mobile navigation (dialog).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="vela-mobile-nav" class="v-drawer v-drawer--left lg:hidden" role="dialog" aria-modal="true" aria-labelledby="vela-mobile-nav-title" hidden>
	<div class="v-drawer__scrim" data-vela-close></div>
	<div class="v-drawer__panel max-w-[340px]">
		<div class="flex items-center justify-between px-5 h-16 border-b border-light-outline-variant/40">
			<h2 id="vela-mobile-nav-title" class="font-headline text-title-lg"><?php esc_html_e( 'Menu', 'vela' ); ?></h2>
			<button type="button" class="w-10 h-10 rounded-full inline-flex items-center justify-center bg-light-surface-container-low hover:bg-light-surface-container v-focus" data-vela-close>
				<?php vela_icon( 'close', 20 ); ?><span class="sr-only"><?php esc_html_e( 'Close menu', 'vela' ); ?></span>
			</button>
		</div>
		<div class="p-5 flex flex-col gap-5 overflow-y-auto">
			<?php get_template_part( 'template-parts/header/search', null, array( 'id' => 'mobile-search', 'class' => 'flex w-full' ) ); ?>
			<nav aria-label="<?php esc_attr_e( 'Mobile', 'vela' ); ?>">
				<?php vela_menu( 'primary', 'mobile', 'flex flex-col gap-1' ); ?>
			</nav>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<div class="border-t border-light-outline-variant/40 pt-4 flex flex-col gap-1">
					<a class="flex items-center gap-3 px-3 py-3 rounded-md hover:bg-light-surface-container-low font-label text-label-lg v-focus" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php vela_icon( 'account_circle', 20, 'text-light-primary' ); ?><?php is_user_logged_in() ? esc_html_e( 'My account', 'vela' ) : esc_html_e( 'Sign in / Create account', 'vela' ); ?></a>
					<a class="flex items-center gap-3 px-3 py-3 rounded-md hover:bg-light-surface-container-low font-label text-label-lg v-focus" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php vela_icon( 'shopping_bag', 20, 'text-light-primary' ); ?><?php esc_html_e( 'Your cart', 'vela' ); ?></a>
				</div>
			<?php endif; ?>
			<div class="border-t border-light-outline-variant/40 pt-4 flex flex-col gap-4 empty:hidden"><?php
				get_template_part( 'template-parts/locale-switcher', null, array( 'type' => 'language', 'variant' => 'list' ) );
				get_template_part( 'template-parts/locale-switcher', null, array( 'type' => 'currency', 'variant' => 'list' ) );
			?></div>
		</div>
	</div>
</div>
