<?php
/**
 * Product catalog (shop, categories, tags, product search).
 *
 * @package Vela
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$shop_id    = wc_get_page_id( 'shop' );
$is_tax     = is_product_taxonomy();
$term       = $is_tax ? get_queried_object() : null;
$title      = woocommerce_page_title( false );
$desc       = '';
if ( $is_tax && $term ) {
	$desc = term_description( $term );
} elseif ( is_search() ) {
	/* translators: %s search query */
	$title = sprintf( __( 'Results for “%s”', 'vela' ), get_search_query() );
} elseif ( $shop_id > 0 ) {
	$shop = get_post( $shop_id );
	$desc = $shop ? ( $shop->post_excerpt ? wpautop( $shop->post_excerpt ) : '' ) : '';
}
$departments = vela_departments();
$active_dept = 0;
if ( $term && 'product_cat' === $term->taxonomy ) {
	$ancestors   = get_ancestors( $term->term_id, 'product_cat' );
	$active_dept = $ancestors ? (int) end( $ancestors ) : (int) $term->term_id;
}
$all_count   = (int) wp_count_posts( 'product' )->publish;
$band        = vela_active_price_band();
$on_sale     = ! empty( $_GET['on_sale'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$rating      = ! empty( $_GET['rating_filter'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$filters_n   = vela_active_filter_count();
?>
<div class="<?php echo esc_attr( vela_container() ); ?> py-gutter-lg lg:py-gutter-xl flex flex-col gap-gutter-lg lg:gap-gutter-xl">

	<?php do_action( 'woocommerce_before_main_content' ); ?>

	<header class="rounded-lg vela-grad-hero vela-section-surface border border-light-outline-variant/60 p-5 sm:p-6 lg:p-8 flex flex-col gap-5">
		<?php woocommerce_breadcrumb(); ?>
		<div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
			<div class="flex flex-col gap-1.5">
				<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface"><?php echo esc_html( $title ); ?></h1>
				<?php if ( $desc ) : ?>
					<div class="font-body text-body-md text-light-on-surface-variant max-w-2xl v-prose-sm"><?php echo wp_kses_post( $desc ); ?></div>
				<?php endif; ?>
			</div>
			<?php if ( woocommerce_product_loop() ) : ?>
				<div class="flex flex-wrap items-center gap-3 shrink-0">
					<?php woocommerce_result_count(); ?>
					<?php woocommerce_catalog_ordering(); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $departments && ! is_search() ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Departments', 'vela' ); ?>" class="flex items-center gap-2 overflow-x-auto -mx-1 px-1 pb-1 v-scroll-x">
				<span class="font-label text-label-md text-light-on-surface-variant shrink-0 mr-1"><?php esc_html_e( 'Department:', 'vela' ); ?></span>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="v-pill <?php echo $active_dept ? '' : 'is-active'; ?>" <?php echo $active_dept ? '' : 'aria-current="page"'; ?>>
					<?php
					/* translators: %s count */
					printf( esc_html__( 'All (%s)', 'vela' ), esc_html( number_format_i18n( $all_count ) ) );
					?>
				</a>
				<?php foreach ( $departments as $dept ) : ?>
					<a href="<?php echo esc_url( get_term_link( $dept ) ); ?>" class="v-pill <?php echo $active_dept === $dept->term_id ? 'is-active' : ''; ?>" <?php echo $active_dept === $dept->term_id ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $dept->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</header>

	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
		<aside class="lg:col-span-3 lg:sticky lg:top-24 rounded-lg bg-light-surface-container-lowest vela-section-surface" aria-labelledby="vela-filters-title">
			<div class="flex items-center justify-between gap-3 p-5">
				<button type="button" class="lg:hidden flex items-center gap-2 rounded v-focus" aria-expanded="false" aria-controls="vela-filters-body" data-vela-toggle="vela-filters-body">
					<?php vela_icon( 'tune', 20, 'text-light-primary' ); ?>
					<span class="font-headline text-title-lg"><?php esc_html_e( 'Filters', 'vela' ); ?></span>
					<?php if ( $filters_n ) : ?><span class="v-badge v-badge--primary tabular-nums"><?php echo esc_html( $filters_n ); ?><span class="sr-only"> <?php esc_html_e( 'active', 'vela' ); ?></span></span><?php endif; ?>
					<?php vela_icon( 'expand_more', 20, 'v-toggle-chevron' ); ?>
				</button>
				<h2 id="vela-filters-title" class="hidden lg:block font-headline text-title-lg"><?php esc_html_e( 'Filters', 'vela' ); ?></h2>
				<?php if ( $filters_n ) : ?>
					<a href="<?php echo esc_url( vela_filter_url( array( 'min_price' => null, 'max_price' => null, 'on_sale' => null, 'rating_filter' => null ) ) ); ?>" class="font-label text-label-md text-light-primary hover:underline rounded v-focus"><?php esc_html_e( 'Reset all', 'vela' ); ?></a>
				<?php endif; ?>
			</div>
			<div id="vela-filters-body" class="v-collapsible hidden lg:block">
				<form method="get" action="<?php echo esc_url( vela_filter_base() ); ?>" class="px-5 pb-5 flex flex-col gap-5" data-vela-autosubmit>
					<?php
					// GET forms drop the action's query string, so carry non-filter params explicitly.
					foreach ( array( 'orderby', 's', 'post_type' ) as $keep ) {
						if ( ! empty( $_GET[ $keep ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $keep ), esc_attr( wc_clean( wp_unslash( $_GET[ $keep ] ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						}
					}
					?>
					<fieldset class="flex flex-col gap-2.5 border-t border-light-outline-variant/40 pt-5">
						<legend class="font-label text-label-lg text-light-on-surface mb-2.5"><?php esc_html_e( 'Price Range', 'vela' ); ?></legend>
						<?php foreach ( vela_price_bands() as $key => $b ) : ?>
							<label class="flex items-center gap-2.5 font-body text-body-md text-light-on-surface cursor-pointer">
								<input type="radio" name="vela_band" value="<?php echo esc_attr( $key ); ?>" class="v-radio" <?php checked( $band, $key ); ?>>
								<?php echo esc_html( $b['label'] ); ?>
							</label>
						<?php endforeach; ?>
					</fieldset>
					<fieldset class="flex flex-col gap-2.5 border-t border-light-outline-variant/40 pt-5">
						<legend class="font-label text-label-lg text-light-on-surface mb-2.5"><?php esc_html_e( 'Offers', 'vela' ); ?></legend>
						<label class="flex items-center gap-2.5 font-body text-body-md text-light-on-surface cursor-pointer">
							<input type="checkbox" name="on_sale" value="1" class="v-checkbox" <?php checked( $on_sale ); ?>>
							<?php esc_html_e( 'On Sale Only', 'vela' ); ?>
						</label>
						<?php if ( wc_review_ratings_enabled() ) : ?>
							<label class="flex items-center gap-2.5 font-body text-body-md text-light-on-surface cursor-pointer">
								<input type="checkbox" name="rating_filter" value="4,5" class="v-checkbox" <?php checked( $rating ); ?>>
								<span><?php esc_html_e( 'Rated 4 stars & above', 'vela' ); ?></span>
							</label>
						<?php endif; ?>
					</fieldset>
					<button type="submit" class="v-btn v-btn--primary w-full" data-vela-noscript><?php esc_html_e( 'Apply filters', 'vela' ); ?></button>
				</form>
				<?php if ( vela_mod( 'bundle_title' ) ) : ?>
					<div class="mx-5 mb-5 rounded-md vela-grad-surface p-4 flex flex-col gap-2 items-start">
						<span class="v-badge v-badge--primary"><?php echo esc_html( vela_text( 'bundle_badge' ) ); ?></span>
						<p class="font-body text-body-md text-light-on-surface"><?php echo esc_html( vela_text( 'bundle_text' ) ); ?></p>
						<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="inline-flex items-center gap-1 font-label text-label-md text-light-primary hover:underline rounded v-focus"><?php esc_html_e( 'View Cart', 'vela' ); ?><?php vela_icon( 'arrow_forward', 16 ); ?></a>
					</div>
				<?php endif; ?>
			</div>
		</aside>

		<section class="lg:col-span-9 flex flex-col gap-gutter-lg" aria-label="<?php esc_attr_e( 'Products', 'vela' ); ?>">
			<?php
			if ( woocommerce_product_loop() ) {
				do_action( 'woocommerce_before_shop_loop' );
				woocommerce_product_loop_start();
				if ( wc_get_loop_prop( 'total' ) ) {
					while ( have_posts() ) {
						the_post();
						do_action( 'woocommerce_shop_loop' );
						wc_get_template_part( 'content', 'product' );
					}
				}
				woocommerce_product_loop_end();
				do_action( 'woocommerce_after_shop_loop' );
			} else {
				do_action( 'woocommerce_no_products_found' );
			}
			?>
		</section>
	</div>

	<?php do_action( 'woocommerce_after_main_content' ); ?>
</div>
<?php
get_footer( 'shop' );
