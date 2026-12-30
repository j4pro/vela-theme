<?php
/**
 * Theme supports, menus, image sizes.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'vela', VELA_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 80,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/editor.css' );

		// Design-system palette for the block editor.
		add_theme_support(
			'editor-color-palette',
			array(
				array( 'name' => __( 'Primary', 'vela' ), 'slug' => 'primary', 'color' => '#0037B0' ),
				array( 'name' => __( 'Primary container', 'vela' ), 'slug' => 'primary-container', 'color' => '#1D4ED8' ),
				array( 'name' => __( 'Secondary', 'vela' ), 'slug' => 'secondary', 'color' => '#A73A00' ),
				array( 'name' => __( 'On surface', 'vela' ), 'slug' => 'on-surface', 'color' => '#1A1B23' ),
				array( 'name' => __( 'On surface variant', 'vela' ), 'slug' => 'on-surface-variant', 'color' => '#434655' ),
				array( 'name' => __( 'Surface low', 'vela' ), 'slug' => 'surface-low', 'color' => '#F3F2FE' ),
				array( 'name' => __( 'White', 'vela' ), 'slug' => 'white', 'color' => '#FFFFFF' ),
			)
		);

		// WooCommerce: we ship our own lightweight gallery, so zoom/lightbox/slider stay off.
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 1000,
				'gallery_thumbnail_image_width' => 200,
				'product_grid'          => array(
					'default_rows'    => 4,
					'min_rows'        => 1,
					'default_columns' => 3,
					'min_columns'     => 2,
					'max_columns'     => 4,
				),
			)
		);

		register_nav_menus(
			array(
				'primary'        => __( 'Primary navigation', 'vela' ),
				'footer_shop'    => __( 'Footer: Shop', 'vela' ),
				'footer_support' => __( 'Footer: Support', 'vela' ),
				'footer_legal'   => __( 'Footer: Legal', 'vela' ),
			)
		);

		add_image_size( 'vela-hero', 900, 900, true );
		add_image_size( 'vela-tile', 640, 400, true );
	}
);

// Content width for embeds.
add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 1280;
	},
	0
);

// Widget area for blog sidebar / footer extensions.
add_action(
	'widgets_init',
	function () {
		register_sidebar(
			array(
				'name'          => __( 'Blog sidebar', 'vela' ),
				'id'            => 'sidebar-blog',
				'before_widget' => '<section id="%1$s" class="widget v-card p-5 %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title font-headline text-title-lg text-light-on-surface mb-3">',
				'after_title'   => '</h2>',
			)
		);
	}
);

/**
 * Body classes for layout modes.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'vela-page-bg';
		if ( vela_layout() !== 'default' ) {
			$classes[] = 'vela-layout-' . vela_layout();
		}
		return $classes;
	}
);

/**
 * Which page chrome to render: default (full storefront), focused (checkout / thank-you)
 * or auth (split-screen sign in / sign up / password reset).
 *
 * @return string
 */
function vela_layout() {
	static $layout = null;
	if ( null !== $layout ) {
		return $layout;
	}
	$layout = 'default';
	if ( function_exists( 'is_checkout' ) ) {
		if ( is_checkout() && ! is_wc_endpoint_url( 'order-pay' ) ) {
			$layout = 'focused';
		} elseif ( is_account_page() && ! is_user_logged_in() ) {
			$layout = 'auth';
		}
	}
	$layout = apply_filters( 'vela_layout', $layout );
	return $layout;
}
