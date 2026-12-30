<?php
/**
 * Single product content: gallery + purchase panel, tabs, paired products.
 *
 * @package Vela
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$image_ids = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
$name      = $product->get_name();
list( $brand, $brand_url ) = vela_product_brand( $product );
$rating    = (float) $product->get_average_rating();
$reviews   = (int) $product->get_review_count();
$paired    = vela_paired_products( $product, 3 );
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'flex flex-col gap-gutter-lg lg:gap-gutter-xl', $product ); ?>>
	<?php woocommerce_breadcrumb(); ?>

	<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start" aria-label="<?php esc_attr_e( 'Product overview', 'vela' ); ?>">
		<div class="lg:col-span-7 flex flex-col gap-3 sm:gap-4 images woocommerce-product-gallery" data-vela-gallery>
			<div class="relative aspect-square sm:aspect-[4/3] lg:aspect-auto lg:h-[500px] rounded-lg overflow-hidden bg-light-surface-container-lowest vela-card-shadow woocommerce-product-gallery__wrapper">
				<div class="woocommerce-product-gallery__image w-full h-full" data-thumb="">
					<?php
					if ( $image_ids ) {
						echo wp_get_attachment_image(
							$image_ids[0],
							'woocommerce_single',
							false,
							array(
								'class'         => 'wp-post-image w-full h-full object-cover',
								'alt'           => get_post_meta( $image_ids[0], '_wp_attachment_image_alt', true ) ? get_post_meta( $image_ids[0], '_wp_attachment_image_alt', true ) : $name,
								'sizes'         => '(min-width: 1280px) 720px, (min-width: 1024px) 58vw, 100vw',
								'data-vela-lcp' => 1,
								'data-vela-main' => 1,
							)
						);
					} else {
						echo wc_placeholder_img( 'woocommerce_single', array( 'class' => 'wp-post-image w-full h-full object-cover' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
				<?php echo vela_product_badge( $product, 'pdp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php vela_wishlist_button( $product, 'absolute top-4 right-4' ); ?>
			</div>
			<?php if ( count( $image_ids ) > 1 ) : ?>
				<ul class="grid grid-cols-4 gap-2 sm:gap-3" role="list" aria-label="<?php esc_attr_e( 'Product images', 'vela' ); ?>">
					<?php foreach ( array_slice( $image_ids, 0, 8 ) as $i => $img_id ) : ?>
						<?php
						$full   = wp_get_attachment_image_src( $img_id, 'woocommerce_single' );
						$srcset = wp_get_attachment_image_srcset( $img_id, 'woocommerce_single' );
						$alt    = get_post_meta( $img_id, '_wp_attachment_image_alt', true );
						/* translators: 1: image number 2: product name */
						$label  = $alt ? $alt : sprintf( __( 'Image %1$d of %2$s', 'vela' ), $i + 1, $name );
						?>
						<li>
							<button type="button" class="v-thumb <?php echo 0 === $i ? 'is-active' : ''; ?>" data-vela-thumb data-src="<?php echo esc_url( $full ? $full[0] : '' ); ?>" data-srcset="<?php echo esc_attr( (string) $srcset ); ?>" data-alt="<?php echo esc_attr( $label ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>">
								<?php echo wp_get_attachment_image( $img_id, 'woocommerce_gallery_thumbnail', false, array( 'class' => 'w-full h-full object-cover', 'alt' => '' ) ); ?>
								<span class="sr-only"><?php echo esc_html( sprintf( /* translators: %s image description */ __( 'Show %s', 'vela' ), $label ) ); ?></span>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="summary entry-summary lg:col-span-5 lg:sticky lg:top-24 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 vela-section-surface p-5 sm:p-6 lg:p-8 flex flex-col gap-5">
			<div class="flex items-center justify-between gap-2">
				<?php if ( $brand ) : ?>
					<a href="<?php echo esc_url( is_wp_error( $brand_url ) ? '#' : $brand_url ); ?>" class="font-label text-label-md text-light-primary uppercase tracking-wide hover:underline rounded v-focus"><?php echo esc_html( $brand ); ?></a>
				<?php endif; ?>
				<?php if ( $reviews > 0 && wc_review_ratings_enabled() ) : ?>
					<a href="#tab-title-reviews" class="flex items-center gap-1 rounded v-focus" data-vela-tab-link="reviews">
						<?php vela_icon( 'star-fill', 16, 'text-secondary-bright' ); ?>
						<span class="font-label text-label-md text-light-on-surface tabular-nums">
							<?php
							/* translators: 1: rating 2: review count */
							printf( esc_html( _n( '%1$s (%2$s review)', '%1$s (%2$s reviews)', $reviews, 'vela' ) ), esc_html( number_format_i18n( $rating, 1 ) ), esc_html( number_format_i18n( $reviews ) ) );
							?>
						</span>
					</a>
				<?php endif; ?>
			</div>

			<div class="flex flex-col gap-2">
				<h1 class="product_title entry-title font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface text-balance"><?php echo esc_html( $name ); ?></h1>
				<?php if ( $product->get_short_description() ) : ?>
					<div class="woocommerce-product-details__short-description font-body text-body-md text-light-on-surface-variant v-prose-sm">
						<?php echo apply_filters( 'woocommerce_short_description', $product->get_short_description() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="flex flex-wrap items-center gap-x-3 gap-y-2 border-y border-light-outline-variant/30 py-4">
				<div class="price" data-vela-price><?php echo vela_price( $product, 'headline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<span class="ml-auto"><?php echo vela_stock_line( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</div>

			<?php
			// Title, price, rating, excerpt and meta are rendered above; add-to-cart,
			// structured data and any plugin output still hook in here.
			do_action( 'woocommerce_single_product_summary' );
			?>

			<?php
			$g1 = vela_text( 'pdp_guarantee_1' );
			$g2 = vela_text( 'pdp_guarantee_2' );
			if ( $g1 || $g2 ) :
				?>
				<ul class="rounded-md vela-grad-surface p-4 flex flex-col gap-2.5" role="list">
					<?php if ( $g1 ) : ?><li class="flex items-center gap-2.5"><?php vela_icon( 'local_shipping', 18, 'text-light-primary shrink-0' ); ?><span class="font-body text-body-md text-light-on-surface"><?php echo esc_html( $g1 ); ?></span></li><?php endif; ?>
					<?php if ( $g2 ) : ?><li class="flex items-center gap-2.5"><?php vela_icon( 'assignment_return', 18, 'text-light-primary shrink-0' ); ?><span class="font-body text-body-md text-light-on-surface"><?php echo esc_html( $g2 ); ?></span></li><?php endif; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $product->get_sku() ) : ?>
				<p class="font-label text-label-sm text-light-on-surface-variant"><?php esc_html_e( 'SKU:', 'vela' ); ?> <span class="font-mono sku"><?php echo esc_html( $product->get_sku() ); ?></span></p>
			<?php endif; ?>
		</div>
	</section>

	<?php
	$tabs = apply_filters( 'woocommerce_product_tabs', array() );
	if ( $tabs ) :
		?>
		<section class="woocommerce-tabs wc-tabs-wrapper rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 vela-section-surface p-5 sm:p-6 lg:p-8 flex flex-col gap-6" id="product-details" aria-label="<?php esc_attr_e( 'Product details', 'vela' ); ?>" data-vela-tabs>
			<div class="flex items-center gap-2 border-b border-light-outline-variant/40 pb-4 overflow-x-auto v-scroll-x -mx-1 px-1" role="tablist" aria-label="<?php esc_attr_e( 'Product information', 'vela' ); ?>">
				<?php $first = true; ?>
				<?php foreach ( $tabs as $key => $tab ) : ?>
					<button type="button" role="tab" class="v-pill shrink-0 <?php echo $first ? 'is-active' : ''; ?>" id="tab-title-<?php echo esc_attr( $key ); ?>" aria-controls="tab-<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>" tabindex="<?php echo $first ? '0' : '-1'; ?>" data-tab="<?php echo esc_attr( $key ); ?>">
						<?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $tab['title'], $key ) ); ?>
					</button>
					<?php $first = false; ?>
				<?php endforeach; ?>
			</div>
			<?php $first = true; ?>
			<?php foreach ( $tabs as $key => $tab ) : ?>
				<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--<?php echo esc_attr( $key ); ?>" id="tab-<?php echo esc_attr( $key ); ?>" role="tabpanel" aria-labelledby="tab-title-<?php echo esc_attr( $key ); ?>" tabindex="0" <?php echo $first ? '' : 'hidden'; ?>>
					<?php
					if ( isset( $tab['callback'] ) ) {
						call_user_func( $tab['callback'], $key, $tab );
					}
					?>
				</div>
				<?php $first = false; ?>
			<?php endforeach; ?>
			<?php do_action( 'woocommerce_product_after_tabs' ); ?>
		</section>
	<?php endif; ?>

	<?php if ( $paired ) : ?>
		<section class="flex flex-col gap-gutter-lg" aria-labelledby="vela-paired-title">
			<div class="flex items-center justify-between gap-4">
				<h2 id="vela-paired-title" class="font-headline text-headline-md text-light-on-surface"><?php esc_html_e( 'Frequently Paired With', 'vela' ); ?></h2>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="font-label text-label-lg text-light-primary hover:underline inline-flex items-center gap-1 rounded v-focus"><?php esc_html_e( 'Browse Catalog', 'vela' ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></a>
			</div>
			<ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg" role="list">
				<?php foreach ( $paired as $p ) : ?>
					<li><?php vela_product_card( $p, array( 'variant' => 'mini' ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
</div>
<?php
do_action( 'woocommerce_after_single_product' );
