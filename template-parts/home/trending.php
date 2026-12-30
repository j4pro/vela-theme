<?php
/**
 * Trending products with client-side department filter (progressive enhancement).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$products = wc_get_products(
	array(
		'status'     => 'publish',
		'visibility' => 'catalog',
		'limit'      => 8,
		'orderby'    => array(
			'meta_value_num' => 'DESC',
			'date'           => 'DESC',
		),
		'meta_key'   => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	)
);
if ( ! $products ) {
	return;
}
$used = array();
foreach ( $products as $p ) {
	foreach ( vela_product_cat_slugs( $p ) as $slug ) {
		$used[ $slug ] = true;
	}
}
$pills = array_filter(
	vela_departments(),
	static function ( $t ) use ( $used ) {
		return isset( $used[ $t->slug ] );
	}
);
?>
<section id="featured" aria-labelledby="featured-heading" class="flex flex-col gap-gutter-lg scroll-mt-24" data-vela-filter-grid>
	<div class="flex flex-wrap items-end justify-between gap-4">
		<?php vela_section_heading( 'featured-heading', vela_text( 'home_trending_title' ), vela_text( 'home_trending_subtitle' ) ); ?>
		<?php if ( count( $pills ) > 1 ) : ?>
			<div class="flex items-center gap-2 overflow-x-auto v-scroll-x -mx-1 px-1 pb-1 max-w-full" role="group" aria-label="<?php esc_attr_e( 'Filter trending products', 'vela' ); ?>" data-vela-filter-pills hidden>
				<button type="button" class="v-pill is-active shrink-0" aria-pressed="true" data-filter="all"><?php esc_html_e( 'All Picks', 'vela' ); ?></button>
				<?php foreach ( $pills as $t ) : ?>
					<button type="button" class="v-pill shrink-0" aria-pressed="false" data-filter="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<ul class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-gutter-lg" role="list" data-vela-filter-items>
		<?php foreach ( $products as $p ) : ?>
			<li data-categories="<?php echo esc_attr( implode( ' ', vela_product_cat_slugs( $p ) ) ); ?>"><?php vela_product_card( $p ); ?></li>
		<?php endforeach; ?>
	</ul>
	<p class="sr-only" role="status" aria-live="polite" data-vela-filter-status></p>
	<div class="flex justify-center">
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="v-btn v-btn--outline"><?php esc_html_e( 'Browse All', 'vela' ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></a>
	</div>
</section>
