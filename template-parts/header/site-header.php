<?php
/**
 * Sticky storefront header: brand, primary nav, search, account and cart.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$has_wc      = class_exists( 'WooCommerce' );
$account_url = $has_wc ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$btn         = 'inline-flex items-center justify-center rounded-full bg-light-surface-container-lowest border border-light-outline-variant/60 shadow-[0_1px_2px_rgba(15,23,42,0.03)] text-light-on-surface hover:border-light-primary/40 hover:bg-light-primary/5 hover:text-light-primary transition-colors duration-state-change ease-state-change v-focus';
?>
<header class="sticky top-0 z-30 bg-light-surface-container-lowest/95 backdrop-blur supports-[backdrop-filter]:bg-light-surface-container-lowest/85 shadow-[0_1px_0_rgba(15,23,42,0.06)]">
	<div class="<?php echo esc_attr( vela_container() ); ?> h-16 lg:h-[72px] flex items-center justify-between gap-3 lg:gap-6">
		<div class="flex items-center gap-2 lg:gap-8 min-w-0">
			<button type="button" class="<?php echo esc_attr( $btn ); ?> w-10 h-10 lg:hidden shrink-0" data-vela-open="vela-mobile-nav" aria-controls="vela-mobile-nav" aria-expanded="false">
				<?php vela_icon( 'menu', 20 ); ?><span class="sr-only"><?php esc_html_e( 'Open menu', 'vela' ); ?></span>
			</button>
			<?php vela_logo(); ?>
			<nav aria-label="<?php esc_attr_e( 'Main', 'vela' ); ?>" class="hidden lg:block">
				<?php vela_menu( 'primary', 'primary', 'flex items-center gap-6' ); ?>
			</nav>
		</div>

		<div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
			<?php get_template_part( 'template-parts/header/search', null, array( 'id' => 'header-search', 'class' => 'hidden md:flex w-56 lg:w-64' ) ); ?>

			<div class="hidden sm:block"><?php get_template_part( 'template-parts/locale-switcher', null, array( 'type' => 'currency' ) ); ?></div>
			<a href="<?php echo esc_url( $account_url ); ?>" class="<?php echo esc_attr( $btn ); ?> w-10 h-10">
				<span class="w-7 h-7 rounded-full bg-light-primary/10 text-light-primary inline-flex items-center justify-center"><?php vela_icon( 'person-fill', 18 ); ?></span>
				<span class="sr-only"><?php is_user_logged_in() ? esc_html_e( 'My account', 'vela' ) : esc_html_e( 'Sign in', 'vela' ); ?></span>
			</a>

			<?php if ( $has_wc ) : ?>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="<?php echo esc_attr( $btn ); ?> relative gap-2 h-10 px-3 sm:px-3.5" data-vela-open="vela-cart-drawer" aria-controls="vela-cart-drawer" aria-expanded="false">
					<?php vela_icon( 'shopping_bag', 18 ); ?>
					<span class="font-label text-label-md sr-only sm:not-sr-only"><?php esc_html_e( 'Cart', 'vela' ); ?></span>
					<?php vela_cart_count_badge(); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>

