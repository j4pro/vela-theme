<?php
/**
 * WooCommerce: global wiring (wrappers, breadcrumbs, notices, product card helpers).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

// Our templates render their own wrappers and sidebars.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

// Breadcrumb markup matching the design (WooCommerce adds BreadcrumbList JSON-LD for us).
add_filter(
	'woocommerce_breadcrumb_defaults',
	function () {
		return array(
			'delimiter'   => vela_get_icon( 'chevron_right', 16, 'shrink-0' ),
			'wrap_before' => '<nav class="v-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'vela' ) . '"><ol>',
			'wrap_after'  => '</ol></nav>',
			'before'      => '<li>',
			'after'       => '</li>',
			'home'        => _x( 'Home', 'breadcrumb', 'vela' ),
		);
	}
);

/**
 * Store notices in an accessible live region styled like the design system.
 */
add_filter(
	'woocommerce_demo_store',
	function ( $notice ) {
		return str_replace( 'woocommerce-store-notice', 'woocommerce-store-notice v-store-notice', $notice );
	}
);

/**
 * Primary category of a product (Yoast primary term aware).
 *
 * @param WC_Product $product Product.
 * @return WP_Term|null
 */
function vela_product_primary_cat( $product ) {
	$id   = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$prim = (int) get_post_meta( $id, '_yoast_wpseo_primary_product_cat', true );
	if ( $prim ) {
		$term = get_term( $prim, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return $term;
		}
	}
	$terms = get_the_terms( $id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	$default = (int) get_option( 'default_product_cat' );
	foreach ( $terms as $term ) {
		if ( $term->term_id !== $default ) {
			return $term;
		}
	}
	return $terms[0];
}

/**
 * Category slugs (including ancestors) for client-side filtering.
 *
 * @param WC_Product $product Product.
 * @return string[]
 */
function vela_product_cat_slugs( $product ) {
	$slugs = array();
	foreach ( (array) get_the_terms( $product->get_id(), 'product_cat' ) as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}
		$slugs[] = $term->slug;
		foreach ( get_ancestors( $term->term_id, 'product_cat' ) as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, 'product_cat' );
			if ( $ancestor && ! is_wp_error( $ancestor ) ) {
				$slugs[] = $ancestor->slug;
			}
		}
	}
	return array_values( array_unique( $slugs ) );
}

/**
 * Highest percentage saved across a product (or its variations).
 *
 * @param WC_Product $product Product.
 * @return int
 */
function vela_sale_percent( $product ) {
	if ( ! $product->is_on_sale() ) {
		return 0;
	}
	$max = 0;
	if ( $product->is_type( 'variable' ) ) {
		$prices = $product->get_variation_prices();
		foreach ( $prices['regular_price'] as $vid => $regular ) {
			$sale = $prices['sale_price'][ $vid ] ?? $regular;
			if ( $regular > 0 && $sale < $regular ) {
				$max = max( $max, (int) round( ( ( $regular - $sale ) / $regular ) * 100 ) );
			}
		}
	} else {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		if ( $regular > 0 && $sale < $regular ) {
			$max = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
		}
	}
	return $max;
}

/**
 * Badge for a product card: explicit merchandising badge, else "Save X%".
 *
 * @param WC_Product $product Product.
 * @param string     $context card|deal|pdp.
 * @return string HTML.
 */
function vela_product_badge( $product, $context = 'card' ) {
	$pct = vela_sale_percent( $product );
	if ( 'deal' === $context ) {
		return $pct ? sprintf( '<span class="v-badge v-badge--secondary absolute top-2.5 left-2.5 tabular-nums">-%d%%</span>', $pct ) : '';
	}
	$label = (string) $product->get_meta( '_vela_badge' );
	$style = (string) $product->get_meta( '_vela_badge_style' );
	if ( ! $label && $pct ) {
		/* translators: %d percent */
		$label = sprintf( __( 'Save %d%%', 'vela' ), $pct );
		$style = $style ? $style : 'success';
	}
	if ( ! $label ) {
		return '';
	}
	$style = in_array( $style, array( 'primary', 'secondary', 'success' ), true ) ? $style : 'primary';
	$pos   = 'pdp' === $context ? 'absolute top-4 left-4' : 'absolute top-3 left-3';
	return sprintf( '<span class="v-badge v-badge--%s %s tabular-nums">%s</span>', esc_attr( $style ), esc_attr( $pos ), esc_html( $label ) );
}

/**
 * Price markup in design-system styles (sale price + struck regular price).
 *
 * @param WC_Product $product Product.
 * @param string     $size    title|headline.
 * @param string     $tone    default|primary.
 * @return string
 */
function vela_price( $product, $size = 'title', $tone = 'default' ) {
	$main  = 'headline' === $size ? 'font-display text-headline-md' : 'font-headline text-title-lg';
	$main .= 'primary' === $tone ? ' text-light-primary' : ' text-light-on-surface';
	$old   = 'headline' === $size ? 'font-body text-body-lg' : 'font-body text-body-md';

	if ( $product->is_type( 'variable' ) || $product->is_type( 'grouped' ) ) {
		$html = $product->get_price_html();
		return '<span class="v-price ' . esc_attr( $main ) . ' tabular-nums">' . wp_kses_post( $html ) . '</span>';
	}
	if ( '' === $product->get_price() ) {
		return '';
	}
	$price = wc_get_price_to_display( $product );
	$out   = '<span class="v-price flex items-baseline gap-2 flex-wrap">';
	if ( $product->is_on_sale() ) {
		$regular = wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) );
		$out    .= '<span class="sr-only">' . esc_html__( 'Sale price:', 'vela' ) . '</span>';
		$out    .= '<span class="' . esc_attr( $main ) . ' tabular-nums">' . wc_price( $price ) . '</span>';
		$out    .= '<span class="sr-only">' . esc_html__( 'Original price:', 'vela' ) . '</span>';
		$out    .= '<del class="' . esc_attr( $old ) . ' text-light-on-surface-variant tabular-nums">' . wc_price( $regular ) . '</del>';
	} else {
		$out .= '<span class="' . esc_attr( $main ) . ' tabular-nums">' . wc_price( $price ) . '</span>';
	}
	$out .= $product->get_price_suffix() ? '<span class="font-label text-label-sm text-light-on-surface-variant">' . wp_kses_post( $product->get_price_suffix() ) . '</span>' : '';
	return $out . '</span>';
}

/**
 * Wishlist toggle button (renders only when the Vela Store Setup wishlist is on).
 *
 * @param WC_Product $product Product.
 * @param string     $class   Extra classes.
 */
function vela_wishlist_button( $product, $class = '' ) {
	if ( ! vela_has_feature( 'wishlist' ) ) {
		return;
	}
	$saved = vela_wishlist_has( $product->get_id() );
	$name  = $product->get_name();
	printf(
		'<button type="button" class="v-wishlist %1$s" data-vela-wishlist="%2$d" aria-pressed="%3$s" data-label-add="%4$s" data-label-remove="%5$s"><span class="sr-only">%6$s</span>%7$s%8$s</button>',
		esc_attr( $class ),
		(int) $product->get_id(),
		$saved ? 'true' : 'false',
		/* translators: %s product name */
		esc_attr( sprintf( __( 'Save %s to wishlist', 'vela' ), $name ) ),
		/* translators: %s product name */
		esc_attr( sprintf( __( 'Remove %s from wishlist', 'vela' ), $name ) ),
		/* translators: %s product name */
		esc_html( $saved ? sprintf( __( 'Remove %s from wishlist', 'vela' ), $name ) : sprintf( __( 'Save %s to wishlist', 'vela' ), $name ) ),
		vela_get_icon( 'favorite', 18, 'v-wishlist__off' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		vela_get_icon( 'favorite-fill', 18, 'v-wishlist__on' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * Quick add-to-cart control for cards.
 *
 * @param WC_Product $product Product.
 * @param string     $variant icon|deal.
 */
function vela_card_add_to_cart( $product, $variant = 'icon' ) {
	$ajax    = $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock();
	$name    = $product->get_name();
	$classes = array( 'add_to_cart_button', 'product_type_' . $product->get_type() );
	if ( $ajax ) {
		$classes[] = 'ajax_add_to_cart';
	}
	$label = $ajax
		/* translators: %s product name */
		? sprintf( __( 'Add %s to cart', 'vela' ), $name )
		/* translators: %s product name */
		: ( $product->is_in_stock() ? sprintf( __( 'Choose options for %s', 'vela' ), $name ) : sprintf( __( 'View %s (out of stock)', 'vela' ), $name ) );

	if ( 'deal' === $variant ) {
		$classes[] = 'v-btn v-btn--primary w-full mt-auto';
		$inner     = vela_get_icon( $ajax ? 'bolt' : 'arrow_forward', 18 ) . '<span>' . esc_html( $ajax ? __( 'Claim Deal', 'vela' ) : __( 'View Deal', 'vela' ) ) . '</span><span class="sr-only">: ' . esc_html( $name ) . '</span>';
	} else {
		$classes[] = 'v-icon-btn v-icon-btn--soft shrink-0';
		$inner     = vela_get_icon( $ajax ? 'add_shopping_cart' : 'arrow_forward', 18 ) . '<span class="sr-only">' . esc_html( $label ) . '</span>';
	}

	printf(
		'<a href="%1$s" data-quantity="1" data-product_id="%2$d" data-product_sku="%3$s" class="%4$s" rel="nofollow" %5$s>%6$s</a>',
		esc_url( $ajax ? $product->add_to_cart_url() : $product->get_permalink() ),
		(int) $product->get_id(),
		esc_attr( $product->get_sku() ),
		esc_attr( implode( ' ', $classes ) ),
		$ajax ? 'role="button"' : '',
		$inner // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * Render a product card (used by loops, home sections and related products).
 *
 * @param WC_Product $product Product.
 * @param array      $args    Options.
 */
function vela_product_card( $product, $args = array() ) {
	wc_get_template(
		'content-product-card.php',
		array(
			'product' => $product,
			'args'    => wp_parse_args(
				$args,
				array(
					'variant'  => 'card',
					'heading'  => 'h3',
					'lcp'      => false,
				)
			),
		)
	);
}

// Products per page in the catalog.
add_filter(
	'loop_shop_per_page',
	function () {
		return 12;
	}
);
add_filter(
	'loop_shop_columns',
	function () {
		return 3;
	}
);
