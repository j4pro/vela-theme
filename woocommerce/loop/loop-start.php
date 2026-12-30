<?php
/**
 * Product loop start — responsive grid.
 *
 * @package Vela
 * @version 3.3.0
 */

defined( 'ABSPATH' ) || exit;
$vela_cols = (int) wc_get_loop_prop( 'columns' );
$vela_grid = 4 === $vela_cols ? 'lg:grid-cols-4' : 'lg:grid-cols-3';
?>
<ul class="products grid grid-cols-2 sm:grid-cols-2 <?php echo esc_attr( $vela_grid ); ?> gap-3 sm:gap-gutter-lg items-stretch" role="list">
