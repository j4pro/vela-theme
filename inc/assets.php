<?php
/**
 * Styles, scripts and front-end performance tuning.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a theme asset: file mtime in development, theme version otherwise.
 *
 * @param string $rel Path relative to the theme root.
 * @return string
 */
function vela_asset_ver( $rel ) {
	$path = VELA_DIR . '/' . ltrim( $rel, '/' );
	return file_exists( $path ) ? VELA_VERSION . '.' . filemtime( $path ) : VELA_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'vela', VELA_URI . '/assets/css/app.css', array(), vela_asset_ver( 'assets/css/app.css' ) );

		$deps = array();
		if ( class_exists( 'WooCommerce' ) ) {
			$deps = array( 'jquery', 'wc-add-to-cart', 'wc-cart-fragments' );
			// Fragments keep the header badge and drawer in sync on cached pages.
			wp_enqueue_script( 'wc-cart-fragments' );
			wp_enqueue_script( 'wc-add-to-cart' );
		}

		$js = file_exists( VELA_DIR . '/assets/js/app.min.js' ) && ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? 'assets/js/app.min.js' : 'assets/src/app.js';
		wp_enqueue_script(
			'vela',
			VELA_URI . '/' . $js,
			$deps,
			vela_asset_ver( $js ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$data = array(
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'vela' ),
			'i18n'     => array(
				'added'        => __( 'Added to your cart', 'vela' ),
				'updating'     => __( 'Updating your cart…', 'vela' ),
				'error'        => __( 'Something went wrong. Please try again.', 'vela' ),
				'slide'        => __( 'Slide %1$s of %2$s', 'vela' ),
				'saved'        => __( 'Saved to your wishlist', 'vela' ),
				'removed'      => __( 'Removed from your wishlist', 'vela' ),
				'couponEmpty'  => __( 'Please enter a promo code.', 'vela' ),
				'subscribed'   => __( 'Thanks! You are subscribed.', 'vela' ),
				/* translators: %s list of missing checkout fields */
				'stillNeeded'  => __( 'Still needed: %s', 'vela' ),
				/* translators: %d number of further missing fields */
				'more'         => __( '+%d more', 'vela' ),
				'terms'        => __( 'accept the terms', 'vela' ),
				'acceptTerms'  => __( 'Accept the terms and conditions to continue.', 'vela' ),
				'choosePay'    => __( 'a payment method', 'vela' ),
			),
		);
		if ( function_exists( 'WC' ) ) {
			$data['wcAjaxUrl'] = WC_AJAX::get_endpoint( '%%endpoint%%' );
			$data['cartUrl']   = wc_get_cart_url();
			$data['checkoutUrl'] = wc_get_checkout_url();
			$data['isCheckout'] = is_checkout();
			$data['isCart']     = is_cart();
			$data['currency']   = array(
				'symbol'    => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ),
				'format'    => html_entity_decode( get_woocommerce_price_format(), ENT_QUOTES, 'UTF-8' ),
				'decimals'  => wc_get_price_decimals(),
				'decimal'   => wc_get_price_decimal_separator(),
				'thousand'  => wc_get_price_thousand_separator(),
			);
		}
		wp_localize_script( 'vela', 'velaData', apply_filters( 'vela_script_data', $data ) );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) && ! is_singular( 'product' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * Preload the two above-the-fold font files and declare @font-face inline so
 * text paints with the right face on first render (no FOIT, no layout shift).
 */
add_action(
	'wp_head',
	function () {
		$fonts = VELA_URI . '/assets/fonts/';
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $fonts . 'instrument-sans-latin.woff2' ) );
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $fonts . 'alata-latin.woff2' ) );
		?>
<style id="vela-fonts">
@font-face{font-family:"Instrument Sans";font-style:normal;font-weight:400 700;font-display:swap;src:url(<?php echo esc_url( $fonts . 'instrument-sans-latin.woff2' ); ?>) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"Alata";font-style:normal;font-weight:400;font-display:swap;src:url(<?php echo esc_url( $fonts . 'alata-latin.woff2' ); ?>) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"Red Hat Mono";font-style:normal;font-weight:500;font-display:swap;src:url(<?php echo esc_url( $fonts . 'red-hat-mono-latin.woff2' ); ?>) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
</style>
		<?php
		echo '<meta name="theme-color" content="#FAFBFE">' . "\n";
		// Without JavaScript, collapsible panels stay open and enhancement-only controls stay hidden.
		echo '<noscript><style>.v-collapsible{display:block!important}[data-vela-filter-pills]{display:none!important}</style></noscript>' . "\n";
	},
	1
);

// WooCommerce ships ~60KB of generic CSS; Vela styles every WooCommerce view itself.
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_action(
	'wp_enqueue_scripts',
	function () {
		// Block styles only where blocks are actually rendered.
		if ( ! is_singular() || ! has_blocks( get_post() ) ) {
			wp_dequeue_style( 'wc-blocks-style' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
		// We render our own gallery; these are not needed.
		wp_dequeue_script( 'zoom' );
		wp_dequeue_script( 'flexslider' );
		wp_dequeue_script( 'photoswipe-ui-default' );
		wp_dequeue_style( 'photoswipe-default-skin' );
		// Not used by this theme.
		wp_dequeue_script( 'sourcebuster-js' );
		wp_dequeue_script( 'wc-order-attribution' );
		// Native, styled selects for country/state: accessible, mobile-friendly and ~80KB lighter.
		// WooCommerce's country-select.js falls back to native selects when selectWoo is absent.
		wp_dequeue_script( 'selectWoo' );
		wp_dequeue_script( 'select2' );
		wp_dequeue_style( 'select2' );
	},
	100
);

// Strip emoji detection script + styles (≈15KB, render-blocking).
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );
	}
);
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Bump fetch priority on the first content image of the page (the LCP element)
 * and never lazy-load it.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr ) {
		if ( array_key_exists( 'data-vela-lcp', $attr ) ) {
			if ( ! empty( $attr['data-vela-lcp'] ) ) {
				unset( $attr['loading'] );
				$attr['fetchpriority'] = 'high';
			}
			unset( $attr['data-vela-lcp'] );
		}
		if ( empty( $attr['decoding'] ) ) {
			$attr['decoding'] = 'async';
		}
		return $attr;
	}
);
