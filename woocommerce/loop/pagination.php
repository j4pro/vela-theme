<?php
/**
 * Catalog pagination.
 *
 * @package Vela
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$total   = isset( $total ) ? $total : wc_get_loop_prop( 'total_pages' );
$current = isset( $current ) ? $current : wc_get_loop_prop( 'current_page' );
$base    = isset( $base ) ? $base : esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) );
$format  = isset( $format ) ? $format : '';

if ( $total <= 1 ) {
	return;
}
$links = paginate_links(
	array(
		'base'      => $base,
		'format'    => $format,
		'add_args'  => false,
		'current'   => max( 1, $current ),
		'total'     => $total,
		'prev_text' => vela_get_icon( 'chevron_left', 18 ) . '<span class="sr-only">' . esc_html__( 'Previous page', 'vela' ) . '</span>',
		'next_text' => '<span class="sr-only">' . esc_html__( 'Next page', 'vela' ) . '</span>' . vela_get_icon( 'chevron_right', 18 ),
		'type'      => 'array',
		'end_size'  => 2,
		'mid_size'  => 1,
	)
);
?>
<nav class="v-pagination woocommerce-pagination" aria-label="<?php esc_attr_e( 'Product pagination', 'vela' ); ?>">
	<ul>
		<?php foreach ( $links as $link ) : ?>
			<li><?php echo wp_kses_post( $link ); ?></li>
		<?php endforeach; ?>
	</ul>
</nav>
