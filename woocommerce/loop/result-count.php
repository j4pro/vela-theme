<?php
/**
 * Result count.
 *
 * @package Vela
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;
?>
<p class="woocommerce-result-count font-label text-label-md text-light-on-surface-variant" role="status" aria-live="polite">
	<?php
	if ( 1 === (int) $total ) {
		esc_html_e( 'Showing 1 product', 'vela' );
	} elseif ( $total <= $per_page || -1 === $per_page ) {
		/* translators: %d total products */
		printf( esc_html( _n( 'Showing %d product', 'Showing all %d products', $total, 'vela' ) ), (int) $total );
	} else {
		$first = ( $per_page * $current ) - $per_page + 1;
		$last  = min( $total, $per_page * $current );
		/* translators: 1: first 2: last 3: total */
		printf( esc_html__( 'Showing %1$d–%2$d of %3$d products', 'vela' ), (int) $first, (int) $last, (int) $total );
	}
	?>
</p>
