<?php
/**
 * Site footer + global overlays (cart drawer, live region).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;
$vela_layout = vela_layout();

if ( 'auth' === $vela_layout ) :
	?>
			</div>
		</main>
		<footer class="flex flex-wrap items-center justify-between gap-3 font-label text-label-md text-light-on-surface-variant">
			<p class="inline-flex items-center gap-1.5"><?php vela_icon( 'lock', 15, 'text-light-primary' ); ?><?php esc_html_e( 'Protected by 256-bit SSL encryption.', 'vela' ); ?></p>
			<div class="flex items-center gap-2">
				<?php get_template_part( 'template-parts/locale-switcher', null, array( 'type' => 'language', 'direction' => 'up' ) ); ?>
				<?php get_template_part( 'template-parts/locale-switcher', null, array( 'type' => 'currency', 'direction' => 'up' ) ); ?>
			</div>
			<p><?php echo esc_html( vela_text( 'footer_copyright' ) ); ?></p>
		</footer>
	</div>
	<?php get_template_part( 'template-parts/auth-showcase' ); ?>
</div>
	<?php
else :
	?>
</main>
	<?php
	if ( 'focused' === $vela_layout ) :
		?>
		<footer class="py-8">
			<div class="<?php echo esc_attr( vela_container() ); ?> flex flex-wrap items-center justify-between gap-4 font-label text-label-md text-light-on-surface-variant">
				<p><?php echo esc_html( vela_text( 'footer_copyright' ) ); ?></p>
				<div class="flex flex-wrap items-center gap-4">
					<nav aria-label="<?php esc_attr_e( 'Legal', 'vela' ); ?>"><?php vela_menu( 'footer_legal', 'footer', 'flex flex-wrap items-center gap-6' ); ?></nav>
					<?php get_template_part( 'template-parts/locale-switcher', null, array( 'type' => 'language', 'direction' => 'up' ) ); ?>
					<?php get_template_part( 'template-parts/locale-switcher', null, array( 'type' => 'currency', 'direction' => 'up' ) ); ?>
				</div>
			</div>
		</footer>
		<?php
	else :
		get_template_part( 'template-parts/footer/site-footer' );
	endif;
endif;
?>
</div><!-- .min-h-screen -->

<?php
if ( 'default' === $vela_layout ) {
	get_template_part( 'template-parts/header/mobile-nav' );
}
if ( class_exists( 'WooCommerce' ) && 'default' === $vela_layout ) {
	get_template_part( 'template-parts/cart-drawer' );
}
?>
<div id="vela-live" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>
<?php wp_footer(); ?>
</body>
</html>
