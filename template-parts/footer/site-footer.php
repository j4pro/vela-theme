<?php
/**
 * Storefront footer.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$menu_title = static function ( $location, $fallback ) {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations[ $location ] ) ) {
		$menu = wp_get_nav_menu_object( $locations[ $location ] );
		if ( $menu ) {
			return $menu->name;
		}
	}
	return $fallback;
};
?>
<footer class="bg-light-surface-container-lowest shadow-[0_-1px_0_rgba(15,23,42,0.06)] mt-section" aria-labelledby="vela-footer-title">
	<h2 id="vela-footer-title" class="sr-only"><?php esc_html_e( 'Site footer', 'vela' ); ?></h2>
	<div class="<?php echo esc_attr( vela_container() ); ?> py-section flex flex-col gap-gutter-xl">
		<div class="grid grid-cols-2 md:grid-cols-12 gap-gutter-xl">
			<div class="col-span-2 md:col-span-4 flex flex-col gap-3">
				<div class="flex items-center gap-3">
					<?php if ( has_custom_logo() ) : ?>
						<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'h-9 w-auto', 'alt' => '' ) ); ?>
					<?php else : ?>
						<?php vela_brand_mark( 36 ); ?>
					<?php endif; ?>
					<span class="font-display text-title-lg text-light-on-surface uppercase"><?php bloginfo( 'name' ); ?></span>
				</div>
				<p class="font-body text-body-md text-light-on-surface-variant max-w-prose"><?php echo esc_html( vela_text( 'footer_about' ) ); ?></p>
			</div>

			<nav class="md:col-span-2 flex flex-col gap-2.5" aria-labelledby="vela-footer-shop">
				<h3 id="vela-footer-shop" class="font-label text-label-lg text-light-on-surface"><?php echo esc_html( $menu_title( 'footer_shop', __( 'Shop', 'vela' ) ) ); ?></h3>
				<?php vela_menu( 'footer_shop', 'footer', 'flex flex-col gap-2' ); ?>
			</nav>

			<nav class="md:col-span-2 flex flex-col gap-2.5" aria-labelledby="vela-footer-support">
				<h3 id="vela-footer-support" class="font-label text-label-lg text-light-on-surface"><?php echo esc_html( $menu_title( 'footer_support', __( 'Support', 'vela' ) ) ); ?></h3>
				<?php vela_menu( 'footer_support', 'footer', 'flex flex-col gap-2' ); ?>
			</nav>

			<div class="col-span-2 md:col-span-4 flex flex-col gap-3">
				<?php if ( vela_has_feature( 'newsletter' ) ) : ?>
					<h3 class="font-label text-label-lg text-light-on-surface" id="vela-newsletter-title"><?php esc_html_e( 'Stay Updated', 'vela' ); ?></h3>
					<p class="font-body text-body-md text-light-on-surface-variant" id="vela-newsletter-desc"><?php esc_html_e( 'Get early access to new drops and seasonal releases.', 'vela' ); ?></p>
					<?php vela_newsletter_form(); ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="pt-6 border-t border-light-outline-variant/40 flex flex-wrap items-center justify-between gap-4">
			<p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html( vela_text( 'footer_copyright' ) ); ?></p>
			<div class="flex flex-wrap items-center gap-6">
				<nav aria-label="<?php esc_attr_e( 'Legal', 'vela' ); ?>">
					<?php vela_menu( 'footer_legal', 'footer', 'flex flex-wrap items-center gap-6' ); ?>
				</nav>
				<?php get_template_part( 'template-parts/locale-switcher', null, array( 'type' => 'language', 'direction' => 'up' ) ); ?>
			</div>
		</div>
	</div>
</footer>
