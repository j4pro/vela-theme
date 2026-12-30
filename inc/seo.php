<?php
/**
 * Lightweight SEO layer: meta description, canonical, Open Graph / Twitter cards,
 * Organization + WebSite JSON-LD, FAQPage JSON-LD and robots rules for private
 * store views. Steps aside automatically when a dedicated SEO plugin is active.
 *
 * WooCommerce itself already emits Product and BreadcrumbList JSON-LD
 * (the theme renders breadcrumbs through woocommerce_breadcrumb()).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a full SEO plugin handling meta tags?
 *
 * @return bool
 */
function vela_seo_plugin_active() {
	return (bool) apply_filters(
		'vela_seo_plugin_active',
		defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' )
	);
}

/**
 * Best description for the current view.
 *
 * @return string
 */
function vela_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = get_bloginfo( 'description' );
		if ( ! $desc ) {
			$desc = vela_text( 'hero_1_text' );
		}
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$desc = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$shop = get_post( wc_get_page_id( 'shop' ) );
		$desc = $shop && $shop->post_excerpt ? $shop->post_excerpt : sprintf( /* translators: %s site name */ __( 'Shop the full %s catalog.', 'vela' ), get_bloginfo( 'name' ) );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( function_exists( 'mb_strlen' ) && mb_strlen( $desc ) > 160 ) {
		$desc = rtrim( mb_substr( $desc, 0, 157 ), " ,.;:-" ) . '…';
	}
	return $desc;
}

/**
 * Representative image for social cards.
 *
 * @return string
 */
function vela_meta_image() {
	$id = 0;
	if ( is_singular() && has_post_thumbnail() ) {
		$id = get_post_thumbnail_id();
	} elseif ( is_tax( 'product_cat' ) ) {
		$id = (int) get_term_meta( get_queried_object_id(), 'thumbnail_id', true );
	} elseif ( is_front_page() ) {
		$id = (int) vela_mod( 'hero_1_image' );
	}
	if ( ! $id && has_custom_logo() ) {
		$id = (int) get_theme_mod( 'custom_logo' );
	}
	$src = $id ? wp_get_attachment_image_url( $id, 'large' ) : '';
	return $src ? $src : '';
}

add_action(
	'wp_head',
	function () {
		if ( vela_seo_plugin_active() ) {
			return;
		}
		$desc  = vela_meta_description();
		$title = wp_get_document_title();
		$url   = '';
		if ( is_singular() ) {
			$url = get_permalink();
		} elseif ( is_front_page() ) {
			$url = home_url( '/' );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$url = get_term_link( get_queried_object() );
		} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
			$url = get_permalink( wc_get_page_id( 'shop' ) );
		}
		if ( is_wp_error( $url ) ) {
			$url = '';
		}
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		if ( $url && $paged > 1 && ! is_singular() ) {
			$url = trailingslashit( $url ) . user_trailingslashit( 'page/' . $paged, 'paged' );
		}
		$image = vela_meta_image();
		$type  = ( function_exists( 'is_product' ) && is_product() ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );

		echo "\n<!-- Vela SEO -->\n";
		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		// WordPress core prints rel=canonical on singular views; add it for archives.
		if ( $url && ! is_singular() ) {
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
		}
		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
		printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
		if ( $desc ) {
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		if ( $url ) {
			printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		}
		if ( $image ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		}
		if ( 'product' === $type ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product && '' !== $product->get_price() ) {
				printf( '<meta property="product:price:amount" content="%s">' . "\n", esc_attr( wc_format_decimal( $product->get_price(), wc_get_price_decimals() ) ) );
				printf( '<meta property="product:price:currency" content="%s">' . "\n", esc_attr( get_woocommerce_currency() ) );
				printf( '<meta property="product:availability" content="%s">' . "\n", esc_attr( $product->is_in_stock() ? 'in stock' : 'out of stock' ) );
			}
		}
		printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
		printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
		if ( $desc ) {
			printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		echo "<!-- /Vela SEO -->\n";
	},
	5
);

/**
 * Organization + WebSite (with sitelinks SearchAction) on the home page.
 */
add_action(
	'wp_footer',
	function () {
		if ( vela_seo_plugin_active() || ! is_front_page() ) {
			return;
		}
		$logo  = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : '';
		$graph = array(
			array(
				'@type' => 'Organization',
				'@id'   => home_url( '/#organization' ),
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
			array(
				'@type'           => 'WebSite',
				'@id'             => home_url( '/#website' ),
				'url'             => home_url( '/' ),
				'name'            => get_bloginfo( 'name' ),
				'publisher'       => array( '@id' => home_url( '/#organization' ) ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => array(
						'@type'       => 'EntryPoint',
						'urlTemplate' => add_query_arg( array( 's' => '{search_term_string}', 'post_type' => 'product' ), home_url( '/' ) ),
					),
					'query-input' => 'required name=search_term_string',
				),
			),
		);
		if ( $logo ) {
			$graph[0]['logo'] = $logo;
		}
		$faq = vela_faq_items();
		if ( $faq ) {
			$entities = array();
			foreach ( $faq as $item ) {
				$entities[] = array(
					'@type'          => 'Question',
					'name'           => $item['q'],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $item['a'],
					),
				);
			}
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $entities,
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
);

/**
 * FAQ entries from the Customizer.
 *
 * @return array<int,array{q:string,a:string}>
 */
function vela_faq_items() {
	$items = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$q = vela_text( "faq_{$i}_q" );
		$a = vela_text( "faq_{$i}_a" );
		if ( $q && $a ) {
			$items[] = array(
				'q' => $q,
				'a' => $a,
			);
		}
	}
	return $items;
}

/**
 * Keep private, per-customer store views out of search indexes.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( vela_seo_plugin_active() ) {
			return $robots;
		}
		$private = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
		$filtered = isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) || isset( $_GET['on_sale'] ) || isset( $_GET['rating_filter'] ) || isset( $_GET['orderby'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( $private || is_search() || $filtered ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

// Better document titles for the shop + paged archives.
add_filter(
	'document_title_separator',
	function () {
		return '·';
	}
);
