<?php
/**
 * Product search field.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$args     = wp_parse_args( $args ?? array(), array( 'id' => 'search', 'class' => 'flex w-full' ) );
$field_id = $args['id'] . '-input';
?>
<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( $args['class'] ); ?> relative items-center h-10 rounded-full bg-light-surface-container-lowest border border-light-outline-variant/60 shadow-[0_1px_2px_rgba(15,23,42,0.03)] px-3.5 gap-2.5 focus-within:border-light-primary focus-within:ring-2 focus-within:ring-light-primary/15 transition-colors duration-state-change ease-state-change">
	<?php vela_icon( 'search', 18, 'text-light-primary/80 shrink-0' ); ?>
	<label for="<?php echo esc_attr( $field_id ); ?>" class="sr-only"><?php esc_html_e( 'Search products', 'vela' ); ?></label>
	<input id="<?php echo esc_attr( $field_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products, brands…', 'vela' ); ?>" class="w-full min-w-0 bg-transparent border-0 p-0 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0 focus:outline-none" autocomplete="off" data-vela-search>
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<kbd class="hidden lg:inline-flex items-center px-1.5 py-0.5 rounded-sm bg-light-surface-container-low border border-light-outline-variant/40 font-mono text-mono-sm text-light-on-surface-variant shrink-0" aria-hidden="true">/</kbd>
</form>
