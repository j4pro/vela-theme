<?php
/**
 * Quantity stepper (keeps the native number input for WooCommerce + assistive tech).
 *
 * @package Vela
 * @version 9.4.0
 *
 * @var bool   $readonly
 * @var string $type
 */

defined( 'ABSPATH' ) || exit;

/* translators: %s: Quantity. */
$label = ! empty( $args['product_name'] ) ? sprintf( esc_html__( '%s quantity', 'woocommerce' ), wp_strip_all_tags( $args['product_name'] ) ) : esc_html__( 'Quantity', 'woocommerce' );

if ( 'hidden' === $type || $readonly ) :
	?>
	<div class="quantity hidden-qty">
		<input type="hidden" id="<?php echo esc_attr( $input_id ); ?>" class="qty" name="<?php echo esc_attr( $input_name ); ?>" value="<?php echo esc_attr( $input_value ); ?>" />
	</div>
	<?php
	return;
endif;
?>
<div class="quantity v-stepper" data-vela-stepper>
	<?php do_action( 'woocommerce_before_quantity_input_field' ); ?>
	<button type="button" class="v-stepper__btn" data-step="-1" tabindex="-1" aria-hidden="true"><?php vela_icon( 'remove', 18 ); ?></button>
	<label class="sr-only" for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_attr( $label ); ?></label>
	<input
		type="number"
		id="<?php echo esc_attr( $input_id ); ?>"
		class="<?php echo esc_attr( join( ' ', (array) $classes ) ); ?> v-stepper__input"
		name="<?php echo esc_attr( $input_name ); ?>"
		value="<?php echo esc_attr( $input_value ); ?>"
		aria-label="<?php esc_attr_e( 'Product quantity', 'woocommerce' ); ?>"
		min="<?php echo esc_attr( $min_value ); ?>"
		<?php if ( 0 < $max_value ) : ?>
			max="<?php echo esc_attr( $max_value ); ?>"
		<?php endif; ?>
		<?php if ( ! $readonly ) : ?>
			step="<?php echo esc_attr( $step ); ?>"
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
			inputmode="<?php echo esc_attr( $inputmode ); ?>"
			autocomplete="<?php echo esc_attr( isset( $autocomplete ) ? $autocomplete : 'on' ); ?>"
		<?php endif; ?>
	/>
	<button type="button" class="v-stepper__btn" data-step="1" tabindex="-1" aria-hidden="true"><?php vela_icon( 'add', 18 ); ?></button>
	<?php do_action( 'woocommerce_after_quantity_input_field' ); ?>
</div>
