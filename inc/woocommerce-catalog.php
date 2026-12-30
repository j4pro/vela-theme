<?php
/**
 * Catalog: filters (price band, on-sale, rating), department pills, sorting.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

// The archive template renders header, count and ordering itself.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Price bands offered in the sidebar.
 *
 * @return array<string,array{label:string,min:?float,max:?float}>
 */
function vela_price_bands() {
	$fmt = static function ( $n ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ), ENT_QUOTES, 'UTF-8' );
	};
	// Band step in the display currency (a currency plugin can round it, e.g. ¥15,000).
	$u = (float) apply_filters( 'vela_price_band_unit', 100 );
	return apply_filters(
		'vela_price_bands',
		array(
			'all'  => array( 'label' => __( 'All Prices', 'vela' ), 'min' => null, 'max' => null ),
			/* translators: %s price */
			'u100' => array( 'label' => sprintf( __( 'Under %s', 'vela' ), $fmt( $u ) ), 'min' => null, 'max' => $u - 0.01 ),
			'100'  => array( 'label' => $fmt( $u ) . ' – ' . $fmt( 2 * $u ), 'min' => $u, 'max' => 2 * $u ),
			/* translators: %s price */
			'200'  => array( 'label' => sprintf( __( '%s & Above', 'vela' ), $fmt( 2 * $u ) ), 'min' => 2 * $u + 0.01, 'max' => null ),
		)
	);
}

/**
 * Active price band key from the request.
 *
 * @return string
 */
function vela_active_price_band() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$min = isset( $_GET['min_price'] ) ? (float) $_GET['min_price'] : null;
	$max = isset( $_GET['max_price'] ) ? (float) $_GET['max_price'] : null;
	// phpcs:enable
	foreach ( vela_price_bands() as $key => $band ) {
		if ( $band['min'] == $min && $band['max'] == $max ) { // phpcs:ignore Universal.Operators.StrictComparisons
			return $key;
		}
	}
	return 'all';
}

/**
 * "On sale only" filter via ?on_sale=1.
 */
add_action(
	'woocommerce_product_query',
	function ( WP_Query $q ) {
		if ( empty( $_GET['on_sale'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$ids = wc_get_product_ids_on_sale();
		$existing = (array) $q->get( 'post__in' );
		$ids = $existing ? array_intersect( $existing, $ids ) : $ids;
		$q->set( 'post__in', $ids ? array_values( $ids ) : array( 0 ) );
	}
);

/**
 * Top-level product categories (with products) for department pills.
 *
 * @return WP_Term[]
 */
function vela_departments() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			'orderby'    => 'meta_value_num',
			'meta_key'   => 'order', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * URL for the current archive with filters kept/changed.
 *
 * @param array $changes Query args to set (null removes).
 * @return string
 */
function vela_filter_url( $changes ) {
	$keep = array( 'min_price', 'max_price', 'on_sale', 'rating_filter', 'orderby', 's', 'post_type' );
	$args = array();
	foreach ( $keep as $k ) {
		if ( isset( $_GET[ $k ] ) && '' !== $_GET[ $k ] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$args[ $k ] = wc_clean( wp_unslash( $_GET[ $k ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}
	}
	foreach ( $changes as $k => $v ) {
		if ( null === $v ) {
			unset( $args[ $k ] );
		} else {
			$args[ $k ] = $v;
		}
	}
	return add_query_arg( $args, vela_filter_base() );
}

/**
 * Archive URL without any filter params (form action).
 *
 * @return string
 */
function vela_filter_base() {
	if ( is_search() ) {
		return home_url( '/' );
	}
	if ( is_product_taxonomy() ) {
		$link = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return wc_get_page_permalink( 'shop' );
}

/**
 * Translate the sidebar's ?vela_band=… into WooCommerce's min_price/max_price
 * and redirect to a clean, shareable URL.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! isset( $_GET['vela_band'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$bands = vela_price_bands();
		$key   = sanitize_key( wp_unslash( $_GET['vela_band'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$band  = $bands[ $key ] ?? $bands['all'];
		$url   = vela_filter_url(
			array(
				'min_price' => null === $band['min'] ? null : $band['min'],
				'max_price' => null === $band['max'] ? null : $band['max'],
				'on_sale'   => empty( $_GET['on_sale'] ) ? null : 1, // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'rating_filter' => empty( $_GET['rating_filter'] ) ? null : '4,5', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				'paged'     => null,
			)
		);
		wp_safe_redirect( remove_query_arg( 'vela_band', $url ) );
		exit;
	}
);

/**
 * Number of active sidebar filters.
 *
 * @return int
 */
function vela_active_filter_count() {
	$n = 'all' !== vela_active_price_band() ? 1 : 0;
	$n += empty( $_GET['on_sale'] ) ? 0 : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$n += empty( $_GET['rating_filter'] ) ? 0 : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return $n;
}

// Ordering dropdown labels in sentence case.
add_filter(
	'woocommerce_catalog_orderby',
	function ( $options ) {
		$labels = array(
			'menu_order' => __( 'Featured', 'vela' ),
			'popularity' => __( 'Best selling', 'vela' ),
			'rating'     => __( 'Top rated', 'vela' ),
			'date'       => __( 'Newest', 'vela' ),
			'price'      => __( 'Price: low to high', 'vela' ),
			'price-desc' => __( 'Price: high to low', 'vela' ),
		);
		foreach ( $options as $key => $label ) {
			if ( isset( $labels[ $key ] ) ) {
				$options[ $key ] = $labels[ $key ];
			}
		}
		return $options;
	}
);
