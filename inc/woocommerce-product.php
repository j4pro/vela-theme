<?php
/**
 * Single product: tabs, add-to-cart, AJAX add, paired products.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

// content-single-product.php lays out the page itself.
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

add_filter(
	'woocommerce_product_single_add_to_cart_text',
	function () {
		return __( 'Add to Cart', 'vela' );
	}
);

/**
 * Tabs: Description · Specifications · Shipping & Warranty · Customer Reviews (n).
 */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		global $product;
		if ( isset( $tabs['description'] ) || $product->get_meta( '_vela_features' ) || $product->get_meta( '_vela_box' ) ) {
			$tabs['description'] = array(
				'title'    => __( 'Description', 'vela' ),
				'priority' => 10,
				'callback' => 'vela_tab_description',
			);
		}
		if ( isset( $tabs['additional_information'] ) ) {
			$tabs['additional_information']['title']    = __( 'Specifications', 'vela' );
			$tabs['additional_information']['callback'] = 'vela_tab_specs';
		}
		if ( vela_text( 'pdp_shipping_text' ) ) {
			$tabs['vela_shipping'] = array(
				'title'    => __( 'Shipping & Warranty', 'vela' ),
				'priority' => 25,
				'callback' => 'vela_tab_shipping',
			);
		}
		if ( isset( $tabs['reviews'] ) ) {
			/* translators: %d review count */
			$tabs['reviews']['title'] = sprintf( __( 'Customer Reviews (%d)', 'vela' ), $product->get_review_count() );
		}
		return $tabs;
	},
	20
);

/**
 * Description tab: overview copy + feature cards, box contents and key metrics.
 */
function vela_tab_description() {
	global $product;
	$features = array_filter( (array) $product->get_meta( '_vela_features' ) );
	$box      = array_filter( (array) $product->get_meta( '_vela_box' ) );
	$metrics  = array_filter( (array) $product->get_meta( '_vela_metrics' ) );
	$headline = (string) $product->get_meta( '_vela_overview_title' );
	$has_side = $box || $metrics;
	?>
	<div class="grid grid-cols-1 <?php echo $has_side ? 'lg:grid-cols-12' : ''; ?> gap-8 items-start">
		<div class="<?php echo $has_side ? 'lg:col-span-7' : ''; ?> flex flex-col gap-6">
			<div class="flex flex-col gap-3">
				<span class="font-label text-label-sm text-light-primary uppercase tracking-wider"><?php esc_html_e( 'Product Overview', 'vela' ); ?></span>
				<?php if ( $headline ) : ?>
					<h2 class="font-headline text-headline-md text-light-on-surface"><?php echo esc_html( $headline ); ?></h2>
				<?php endif; ?>
				<div class="v-prose max-w-prose"><?php the_content(); ?></div>
			</div>
			<?php if ( $features ) : ?>
				<ul class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1" role="list">
					<?php foreach ( $features as $feature ) : ?>
						<?php
						if ( empty( $feature['title'] ) ) {
							continue;
						}
						?>
						<li class="rounded-md bg-light-surface-container-low/70 border border-light-outline-variant/40 p-4 flex items-start gap-3">
							<span class="w-9 h-9 rounded-md bg-light-surface-container-lowest border border-light-outline-variant/50 inline-flex items-center justify-center text-light-primary shrink-0"><?php vela_icon( ! empty( $feature['icon'] ) ? sanitize_key( $feature['icon'] ) : 'check_circle', 18 ); ?></span>
							<div class="flex flex-col gap-1">
								<h3 class="font-label text-label-lg text-light-on-surface"><?php echo esc_html( $feature['title'] ); ?></h3>
								<?php if ( ! empty( $feature['text'] ) ) : ?>
									<p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html( $feature['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php if ( $has_side ) : ?>
			<div class="lg:col-span-5 flex flex-col gap-4">
				<?php if ( $box ) : ?>
					<div class="rounded-md vela-grad-surface border border-light-primary/15 p-5 flex flex-col gap-4">
						<div class="flex items-center justify-between">
							<h3 class="font-headline text-title-lg text-light-on-surface"><?php esc_html_e( 'What’s in the Box', 'vela' ); ?></h3>
							<span class="font-mono text-mono-sm text-light-primary uppercase">
								<?php
								/* translators: %d item count */
								printf( esc_html( _n( '%d item', '%d items', count( $box ), 'vela' ) ), count( $box ) );
								?>
							</span>
						</div>
						<ul class="flex flex-col gap-2.5" role="list">
							<?php foreach ( $box as $line ) : ?>
								<li class="flex items-start gap-2.5"><?php vela_icon( 'check_circle', 18, 'text-light-primary shrink-0 mt-0.5' ); ?><span class="font-body text-body-md text-light-on-surface"><?php echo esc_html( $line ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
				<?php if ( $metrics ) : ?>
					<dl class="rounded-md bg-light-surface-container-low/70 border border-light-outline-variant/40 p-4 grid <?php echo esc_attr( array( 1 => 'grid-cols-1', 2 => 'grid-cols-2', 3 => 'grid-cols-3' )[ min( 3, count( $metrics ) ) ] ); ?> gap-3 text-center divide-x divide-light-outline-variant/40">
						<?php foreach ( array_slice( $metrics, 0, 3 ) as $metric ) : ?>
							<div class="flex flex-col-reverse gap-0.5">
								<dt class="font-label text-label-sm text-light-on-surface-variant"><?php echo esc_html( $metric['label'] ?? '' ); ?></dt>
								<dd class="font-display text-title-lg text-light-on-surface tabular-nums"><?php echo esc_html( $metric['value'] ?? '' ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Specifications tab: attributes + weight/dimensions as a two-column grid.
 */
function vela_tab_specs() {
	global $product;
	$rows = array();
	if ( $product->has_weight() ) {
		$rows[] = array( __( 'Weight', 'vela' ), wc_format_weight( $product->get_weight() ) );
	}
	if ( $product->has_dimensions() ) {
		$rows[] = array( __( 'Dimensions', 'vela' ), wc_format_dimensions( $product->get_dimensions( false ) ) );
	}
	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute->get_visible() ) {
			continue;
		}
		$values = array();
		if ( $attribute->is_taxonomy() ) {
			foreach ( $attribute->get_terms() as $t ) {
				$values[] = $t->name;
			}
		} else {
			$values = $attribute->get_options();
		}
		$rows[] = array( wc_attribute_label( $attribute->get_name(), $product ), implode( ', ', $values ) );
	}
	if ( ! $rows ) {
		echo '<p class="font-body text-body-md text-light-on-surface-variant">' . esc_html__( 'No specifications listed yet.', 'vela' ) . '</p>';
		return;
	}
	echo '<dl class="grid grid-cols-1 md:grid-cols-2 gap-4">';
	foreach ( $rows as $row ) {
		printf(
			'<div class="rounded-md bg-light-surface-container-low p-4 flex justify-between gap-4"><dt class="font-label text-label-md text-light-on-surface-variant">%s</dt><dd class="font-label text-label-md text-light-on-surface text-right">%s</dd></div>',
			esc_html( $row[0] ),
			esc_html( $row[1] )
		);
	}
	echo '</dl>';
}

/**
 * Shipping & warranty tab.
 */
function vela_tab_shipping() {
	echo '<div class="font-body text-body-md text-light-on-surface-variant max-w-prose v-prose">' . wp_kses_post( wpautop( vela_text( 'pdp_shipping_text' ) ) ) . '</div>';
}

/**
 * Products shown under "Frequently Paired With": upsells, else related.
 *
 * @param WC_Product $product Product.
 * @param int        $limit   Count.
 * @return WC_Product[]
 */
function vela_paired_products( $product, $limit = 3 ) {
	$ids = $product->get_upsell_ids();
	if ( count( $ids ) < $limit ) {
		$ids = array_unique( array_merge( $ids, wc_get_related_products( $product->get_id(), $limit * 2 ) ) );
	}
	$out = array();
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( $p && $p->is_visible() ) {
			$out[] = $p;
		}
		if ( count( $out ) >= $limit ) {
			break;
		}
	}
	return $out;
}

/**
 * Stock line under the price.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function vela_stock_line( $product ) {
	if ( ! $product->is_in_stock() ) {
		return '<span class="inline-flex items-center gap-1 font-label text-label-sm text-light-error">' . vela_get_icon( 'error', 16 ) . esc_html__( 'Out of stock', 'vela' ) . '</span>';
	}
	if ( $product->is_on_backorder() ) {
		return '<span class="inline-flex items-center gap-1 font-label text-label-sm text-warning">' . vela_get_icon( 'info', 16 ) . esc_html__( 'Available on backorder', 'vela' ) . '</span>';
	}
	$qty  = $product->managing_stock() ? $product->get_stock_quantity() : null;
	$low  = (int) get_option( 'woocommerce_notify_low_stock_amount', 2 );
	$text = ( null !== $qty && $qty <= max( $low, 5 ) )
		/* translators: %d stock quantity */
		? sprintf( __( 'Only %d left · Ships today', 'vela' ), $qty )
		: __( 'In stock · Ships today', 'vela' );
	return '<span class="inline-flex items-center gap-1 font-label text-label-sm text-success">' . vela_get_icon( 'check_circle', 16 ) . esc_html( $text ) . '</span>';
}

/**
 * wc-ajax=vela_add_to_cart — add from the single-product form (simple + variable)
 * without a full page reload, then return fragments for the drawer.
 */
function vela_ajax_add_to_cart() {
	check_ajax_referer( 'vela', 'security' );
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$product_id   = absint( $_POST['add-to-cart'] ?? ( $_POST['product_id'] ?? 0 ) );
	$quantity     = isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : 1;
	$variation_id = absint( $_POST['variation_id'] ?? 0 );
	$variation    = array();
	foreach ( $_POST as $key => $value ) {
		if ( str_starts_with( (string) $key, 'attribute_' ) ) {
			$variation[ sanitize_title( wp_unslash( $key ) ) ] = wc_clean( wp_unslash( $value ) );
		}
	}
	// phpcs:enable
	$product = wc_get_product( $variation_id ? $variation_id : $product_id );
	if ( ! $product || ! $product->is_purchasable() ) {
		wp_send_json_error( array( 'message' => __( 'This product cannot be purchased.', 'vela' ) ), 400 );
	}

	$passed = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation );
	$key    = $passed ? WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation ) : false;

	if ( ! $key ) {
		$errors = wc_get_notices( 'error' );
		wc_clear_notices();
		$msg = $errors ? wp_strip_all_tags( implode( ' ', wp_list_pluck( $errors, 'notice' ) ) ) : __( 'Could not add this item to your cart.', 'vela' );
		wp_send_json_error( array( 'message' => $msg ), 400 );
	}
	do_action( 'woocommerce_ajax_added_to_cart', $product_id );
	wc_clear_notices();
	WC_AJAX::get_refreshed_fragments();
}
add_action( 'wc_ajax_vela_add_to_cart', 'vela_ajax_add_to_cart' );

/**
 * Product brand label above the title: WooCommerce Brands → primary category.
 *
 * @param WC_Product $product Product.
 * @return array{0:string,1:string} Label + URL.
 */
function vela_product_brand( $product ) {
	if ( taxonomy_exists( 'product_brand' ) ) {
		$brands = get_the_terms( $product->get_id(), 'product_brand' );
		if ( $brands && ! is_wp_error( $brands ) ) {
			return array( $brands[0]->name, get_term_link( $brands[0] ) );
		}
	}
	$cat = vela_product_primary_cat( $product );
	if ( $cat ) {
		return array( $cat->name, get_term_link( $cat ) );
	}
	return array( '', '' );
}

/**
 * Review card callback for wp_list_comments().
 *
 * @param WP_Comment $comment Comment.
 * @param array      $args    Args.
 * @param int        $depth   Depth.
 */
function vela_review( $comment, $args, $depth ) {
	$GLOBALS['comment'] = $comment; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	$rating   = (int) get_comment_meta( $comment->comment_ID, 'rating', true );
	$verified = wc_review_is_from_verified_owner( $comment->comment_ID );
	?>
	<li <?php comment_class( 'list-none' ); ?> id="li-comment-<?php comment_ID(); ?>">
		<article id="comment-<?php comment_ID(); ?>" class="h-full rounded-md bg-light-surface-container-low p-4 flex flex-col gap-2">
			<?php if ( $rating && wc_review_ratings_enabled() ) : ?>
				<?php echo vela_get_stars( $rating, 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="font-label text-label-md text-warning"><?php esc_html_e( 'Your review is awaiting approval.', 'vela' ); ?></p>
			<?php endif; ?>
			<div class="font-body text-body-md text-light-on-surface v-prose-sm"><?php comment_text(); ?></div>
			<p class="mt-auto font-label text-label-md text-light-on-surface-variant">
				<?php comment_author(); ?>
				<?php if ( $verified && 'yes' === get_option( 'woocommerce_review_rating_verification_label' ) ) : ?>
					· <?php esc_html_e( 'Verified Buyer', 'vela' ); ?>
				<?php endif; ?>
				· <time datetime="<?php echo esc_attr( get_comment_date( 'c' ) ); ?>"><?php echo esc_html( get_comment_date( wc_date_format() ) ); ?></time>
			</p>
		</article>
	<?php
	// </li> is closed by wp_list_comments().
}
