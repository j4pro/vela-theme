<?php
/**
 * Vela product card. Variants: card (catalog / trending), deal (flash deals), mini (paired-with).
 *
 * @package Vela
 * @var WC_Product $product
 * @var array      $args
 */

defined( 'ABSPATH' ) || exit;

if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}

$variant   = $args['variant'];
$heading   = in_array( $args['heading'], array( 'h2', 'h3', 'h4' ), true ) ? $args['heading'] : 'h3';
$link      = $product->get_permalink();
$name      = $product->get_name();
$img_attrs = array(
	'class' => 'w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.03]',
	'alt'   => $name,
	'sizes' => '(min-width: 1280px) 300px, (min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw',
);
if ( ! empty( $args['lcp'] ) ) {
	$img_attrs['data-vela-lcp'] = 1;
}
$image     = $product->get_image( 'woocommerce_thumbnail', $img_attrs );
$cat       = vela_product_primary_cat( $product );
$rating    = (float) $product->get_average_rating();
$title_id  = 'vela-p-' . $product->get_id() . '-' . wp_unique_id();

if ( 'deal' === $variant ) :
	?>
	<article class="group h-full rounded-md bg-light-surface-container-lowest p-4 flex flex-col gap-3 vela-card-shadow" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
		<a href="<?php echo esc_url( $link ); ?>" class="relative block aspect-[4/3] sm:aspect-auto sm:h-44 rounded overflow-hidden bg-light-surface-container-low" tabindex="-1" aria-hidden="true">
			<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo vela_product_badge( $product, 'deal' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
		<<?php echo esc_html( $heading ); ?> id="<?php echo esc_attr( $title_id ); ?>" class="font-headline text-title-lg text-light-on-surface">
			<a href="<?php echo esc_url( $link ); ?>" class="hover:text-light-primary rounded v-focus"><?php echo esc_html( $name ); ?></a>
		</<?php echo esc_html( $heading ); ?>>
		<?php echo vela_price( $product, 'title', 'primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php vela_card_add_to_cart( $product, 'deal' ); ?>
	</article>
	<?php
	return;
endif;

if ( 'mini' === $variant ) :
	?>
	<article class="relative group h-full rounded-md bg-light-surface-container-lowest p-4 flex flex-col gap-3 vela-card-shadow transition-transform duration-state-change ease-state-change hover:-translate-y-0.5" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
		<a href="<?php echo esc_url( $link ); ?>" class="block aspect-[2/1] rounded overflow-hidden bg-light-surface-container-low" tabindex="-1" aria-hidden="true">
			<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
		<<?php echo esc_html( $heading ); ?> id="<?php echo esc_attr( $title_id ); ?>" class="font-headline text-title-lg text-light-on-surface">
			<a href="<?php echo esc_url( $link ); ?>" class="hover:text-light-primary rounded v-focus after:absolute after:inset-0 after:rounded-md"><?php echo esc_html( $name ); ?></a>
		</<?php echo esc_html( $heading ); ?>>
		<?php echo vela_price( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</article>
	<?php
	return;
endif;
?>
<article class="product-card group h-full rounded-md bg-light-surface-container-lowest p-4 flex flex-col gap-3 vela-card-shadow transition-transform duration-state-change ease-state-change hover:-translate-y-0.5" data-categories="<?php echo esc_attr( implode( ' ', vela_product_cat_slugs( $product ) ) ); ?>" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
	<div class="relative aspect-square sm:aspect-auto sm:h-52 rounded overflow-hidden bg-light-surface-container-low">
		<a href="<?php echo esc_url( $link ); ?>" class="block w-full h-full" tabindex="-1" aria-hidden="true"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php echo vela_product_badge( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php vela_wishlist_button( $product, 'absolute top-3 right-3' ); ?>
		<?php if ( ! $product->is_in_stock() ) : ?>
			<span class="v-badge v-badge--neutral absolute bottom-3 left-3"><?php esc_html_e( 'Sold out', 'vela' ); ?></span>
		<?php endif; ?>
	</div>
	<div class="flex flex-col gap-1">
		<div class="flex items-center justify-between gap-2 min-h-[16px]">
			<?php if ( $cat ) : ?>
				<span class="font-label text-label-md text-light-on-surface-variant truncate"><?php echo esc_html( $cat->name ); ?></span>
			<?php endif; ?>
			<?php if ( $rating > 0 ) : ?>
				<span class="flex items-center gap-1 shrink-0">
					<?php vela_icon( 'star-fill', 15, 'text-secondary-bright' ); ?>
					<span class="font-label text-label-md text-light-on-surface tabular-nums"><span class="sr-only"><?php esc_html_e( 'Rated', 'vela' ); ?> </span><?php echo esc_html( number_format_i18n( $rating, 1 ) ); ?><span class="sr-only"> <?php esc_html_e( 'out of 5', 'vela' ); ?></span></span>
				</span>
			<?php endif; ?>
		</div>
		<<?php echo esc_html( $heading ); ?> id="<?php echo esc_attr( $title_id ); ?>" class="font-headline text-title-lg text-light-on-surface">
			<a href="<?php echo esc_url( $link ); ?>" class="hover:text-light-primary rounded v-focus"><?php echo esc_html( $name ); ?></a>
		</<?php echo esc_html( $heading ); ?>>
	</div>
	<div class="mt-auto pt-1 flex items-center justify-between gap-3">
		<?php echo vela_price( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php vela_card_add_to_cart( $product ); ?>
	</div>
</article>
