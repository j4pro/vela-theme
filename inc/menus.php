<?php
/**
 * Navigation menus with design-system styling and sensible fallbacks.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

/**
 * Link classes per menu style.
 *
 * @return array<string,array{active:string,link:string}>
 */
function vela_menu_styles() {
	return array(
		'primary' => array(
			'link'   => 'font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change py-1 rounded v-focus',
			'active' => 'font-label text-label-lg text-light-primary py-1 rounded v-focus',
		),
		'mobile'  => array(
			'link'   => 'flex items-center justify-between font-label text-title-md text-light-on-surface px-3 py-3 rounded-md hover:bg-light-surface-container-low v-focus',
			'active' => 'flex items-center justify-between font-label text-title-md text-light-primary bg-light-primary/5 px-3 py-3 rounded-md v-focus',
		),
		'footer'  => array(
			'link'   => 'font-body text-body-md text-light-on-surface-variant hover:text-light-primary rounded v-focus',
			'active' => 'font-body text-body-md text-light-primary rounded v-focus',
		),
	);
}

add_filter(
	'nav_menu_link_attributes',
	function ( $atts, $item, $args ) {
		if ( empty( $args->vela_style ) ) {
			return $atts;
		}
		$styles = vela_menu_styles();
		$style  = $styles[ $args->vela_style ] ?? $styles['footer'];
		// Anchor links (e.g. /#deals) point at sections, never at the current page.
		$active = false === strpos( (string) $item->url, '#' ) && ( in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current_page_item', (array) $item->classes, true ) );
		$atts['class'] = $active ? $style['active'] : $style['link'];
		if ( $active ) {
			$atts['aria-current'] = 'page';
		}
		return $atts;
	},
	10,
	3
);

// Keep <li> markup lean.
add_filter(
	'nav_menu_css_class',
	function ( $classes, $item, $args ) {
		if ( ! empty( $args->vela_style ) ) {
			return array( 'menu-item' );
		}
		return $classes;
	},
	10,
	3
);
add_filter(
	'nav_menu_item_id',
	function ( $id, $item, $args ) {
		return empty( $args->vela_style ) ? $id : '';
	},
	10,
	3
);

/**
 * Fallback links when a location has no menu assigned yet.
 *
 * @param string $location Menu location.
 * @return array<int,array{0:string,1:string}>
 */
function vela_menu_fallback_links( $location ) {
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	switch ( $location ) {
		case 'primary':
			return array(
				array( __( 'Home', 'vela' ), home_url( '/' ) ),
				array( __( 'Deals', 'vela' ), home_url( '/#deals' ) ),
				array( __( 'Shop', 'vela' ), $shop ),
				array( __( 'Trending', 'vela' ), home_url( '/#featured' ) ),
			);
		case 'footer_shop':
			return array(
				array( __( 'Trending', 'vela' ), home_url( '/#featured' ) ),
				array( __( 'Flash Deals', 'vela' ), home_url( '/#deals' ) ),
				array( __( 'All Products', 'vela' ), $shop ),
				array( __( 'Bundle Offers', 'vela' ), home_url( '/#bundles' ) ),
			);
		case 'footer_support':
			return array(
				array( __( 'FAQ', 'vela' ), home_url( '/#faq' ) ),
				array( __( 'My Account', 'vela' ), function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ),
			);
		case 'footer_legal':
			$links   = array();
			$privacy = get_privacy_policy_url();
			if ( $privacy ) {
				$links[] = array( __( 'Privacy', 'vela' ), $privacy );
			}
			$terms = function_exists( 'wc_terms_and_conditions_page_id' ) ? wc_terms_and_conditions_page_id() : 0;
			if ( $terms ) {
				$links[] = array( __( 'Terms', 'vela' ), get_permalink( $terms ) );
			}
			return $links;
	}
	return array();
}

/**
 * Render a menu location (or its fallback) as a <ul>.
 *
 * @param string $location   Location.
 * @param string $style      primary|mobile|footer.
 * @param string $list_class UL classes.
 */
function vela_menu( $location, $style, $list_class ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => $list_class,
				'depth'          => 1,
				'vela_style'     => $style,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	$styles = vela_menu_styles();
	echo '<ul class="' . esc_attr( $list_class ) . '">';
	foreach ( vela_menu_fallback_links( $location ) as $link ) {
		printf( '<li class="menu-item"><a class="%s" href="%s">%s</a></li>', esc_attr( $styles[ $style ]['link'] ), esc_url( $link[1] ), esc_html( $link[0] ) );
	}
	echo '</ul>';
}
