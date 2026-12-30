<?php
/**
 * Catalog ordering.
 *
 * @package Vela
 * @version 9.7.0
 */

defined( 'ABSPATH' ) || exit;
$vela_sort_id = 'vela-orderby-' . wp_unique_id();
?>
<form class="woocommerce-ordering" method="get">
	<label for="<?php echo esc_attr( $vela_sort_id ); ?>" class="sr-only"><?php esc_html_e( 'Sort products', 'vela' ); ?></label>
	<div class="relative">
		<select name="orderby" id="<?php echo esc_attr( $vela_sort_id ); ?>" class="orderby v-select pr-10 h-10 rounded-full" data-vela-autosubmit-select>
			<?php foreach ( $catalog_orderby_options as $id => $name ) : ?>
				<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $orderby, $id ); ?>><?php echo esc_html( sprintf( /* translators: %s option */ __( 'Sort: %s', 'vela' ), $name ) ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<input type="hidden" name="paged" value="1" />
	<?php wc_query_string_form_fields( null, array( 'orderby', 'submit', 'paged', 'product-page' ) ); ?>
	<noscript><button type="submit" class="v-btn v-btn--soft v-btn--sm mt-2"><?php esc_html_e( 'Sort', 'vela' ); ?></button></noscript>
</form>
