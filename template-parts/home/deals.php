<?php
/**
 * Weekly flash deals: products on sale. The countdown only appears when a real
 * scheduled sale end date exists (no fake urgency).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$ids = wc_get_product_ids_on_sale();
if ( ! $ids ) {
	return;
}
$products = wc_get_products(
	array(
		'include'    => array_slice( array_map( 'absint', $ids ), 0, 40 ),
		'status'     => 'publish',
		'visibility' => 'catalog',
		'limit'      => 4,
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
		'type'       => array( 'simple', 'variable', 'external' ),
	)
);
if ( ! $products ) {
	return;
}
$ends = 0;
foreach ( $products as $p ) {
	$to = $p->get_date_on_sale_to();
	if ( $to && $to->getTimestamp() > time() ) {
		$ends = $ends ? min( $ends, $to->getTimestamp() ) : $to->getTimestamp();
	}
}
$shop_url = add_query_arg( 'on_sale', 1, wc_get_page_permalink( 'shop' ) );
?>
<section id="deals" aria-labelledby="deals-heading" class="rounded-lg vela-grad-surface p-4 sm:p-gutter-xl flex flex-col gap-gutter-lg vela-section-surface scroll-mt-24">
	<div class="flex flex-wrap items-center justify-between gap-4">
		<div class="flex flex-col gap-1.5">
			<div class="flex flex-wrap items-center gap-2">
				<span class="v-badge v-badge--secondary"><?php esc_html_e( 'Limited Time', 'vela' ); ?></span>
				<?php if ( $ends ) : ?>
					<span class="font-mono text-mono-sm px-3 py-0.5 rounded-full bg-light-surface-container-lowest text-light-primary tabular-nums" data-vela-countdown="<?php echo esc_attr( $ends ); ?>">
						<?php
						/* translators: %s date */
						printf( esc_html__( 'Ends %s', 'vela' ), esc_html( wp_date( get_option( 'date_format' ), $ends ) ) );
						?>
					</span>
				<?php endif; ?>
			</div>
			<h2 id="deals-heading" class="font-headline text-headline-md text-light-on-surface"><?php echo esc_html( vela_text( 'home_deals_title' ) ); ?></h2>
		</div>
		<a href="<?php echo esc_url( $shop_url ); ?>" class="v-btn v-btn--white v-btn--sm"><?php esc_html_e( 'See All Offers', 'vela' ); ?><?php vela_icon( 'arrow_forward', 16 ); ?></a>
	</div>
	<ul class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-gutter-md" role="list">
		<?php foreach ( $products as $p ) : ?>
			<li><?php vela_product_card( $p, array( 'variant' => 'deal' ) ); ?></li>
		<?php endforeach; ?>
	</ul>
</section>
