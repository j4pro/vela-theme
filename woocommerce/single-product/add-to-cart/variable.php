<?php
/**
 * Variable product add-to-cart with pill selectors.
 * The native <select> stays in the DOM (visually hidden) so WooCommerce's
 * variation script keeps working; pills are radio inputs synced to it.
 *
 * @package Vela
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

$attribute_keys  = array_keys( $attributes );
$variations_json = wp_json_encode( $available_variations );
$variations_attr = function_exists( 'wc_esc_json' ) ? wc_esc_json( $variations_json ) : _wp_specialchars( $variations_json, ENT_QUOTES, 'UTF-8', true );

do_action( 'woocommerce_before_add_to_cart_form' ); ?>

<form class="variations_form cart flex flex-col gap-5" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data' data-product_id="<?php echo absint( $product->get_id() ); ?>" data-product_variations="<?php echo $variations_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" data-vela-atc>
	<?php do_action( 'woocommerce_before_variations_form' ); ?>

	<?php if ( empty( $available_variations ) && false !== $available_variations ) : ?>
		<p class="stock out-of-stock"><?php echo esc_html( apply_filters( 'woocommerce_out_of_stock_message', __( 'This product is currently out of stock and unavailable.', 'woocommerce' ) ) ); ?></p>
	<?php else : ?>
		<div class="variations flex flex-col gap-4" role="presentation">
			<?php foreach ( $attributes as $attribute_name => $options ) : ?>
				<?php
				$sanitized = sanitize_title( $attribute_name );
				$label     = wc_attribute_label( $attribute_name );
				$selected  = isset( $_REQUEST[ 'attribute_' . $sanitized ] ) ? wc_clean( wp_unslash( $_REQUEST[ 'attribute_' . $sanitized ] ) ) : $product->get_variation_default_attribute( $attribute_name ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$terms     = taxonomy_exists( $attribute_name ) ? wc_get_product_terms( $product->get_id(), $attribute_name, array( 'fields' => 'all' ) ) : array();
				$choices   = array();
				if ( $terms ) {
					foreach ( $terms as $t ) {
						if ( in_array( $t->slug, $options, true ) ) {
							$choices[ $t->slug ] = $t->name;
						}
					}
				} else {
					foreach ( $options as $o ) {
						$choices[ $o ] = $o;
					}
				}
				$selected_name = $selected && isset( $choices[ $selected ] ) ? $choices[ $selected ] : '';
				?>
				<fieldset class="flex flex-col gap-2.5" data-vela-swatches="<?php echo esc_attr( 'attribute_' . $sanitized ); ?>">
					<legend class="font-label text-label-md text-light-on-surface mb-2.5"><?php echo esc_html( $label ); ?>: <strong data-vela-swatch-label><?php echo esc_html( $selected_name ); ?></strong></legend>
					<div class="flex flex-wrap items-center gap-2.5">
						<?php foreach ( $choices as $value => $name ) : ?>
							<label class="v-swatch">
								<input type="radio" class="sr-only" name="vela_<?php echo esc_attr( $sanitized ); ?>" value="<?php echo esc_attr( $value ); ?>" data-name="<?php echo esc_attr( $name ); ?>" <?php checked( $selected, $value ); ?>>
								<span><?php echo esc_html( $name ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
					<div class="sr-only">
						<label for="<?php echo esc_attr( $sanitized ); ?>"><?php echo esc_html( $label ); ?></label>
						<?php
						wc_dropdown_variation_attribute_options(
							array(
								'options'   => $options,
								'attribute' => $attribute_name,
								'product'   => $product,
								'selected'  => $selected,
								'class'     => 'vela-native-select',
							)
						);
						?>
					</div>
				</fieldset>
			<?php endforeach; ?>
			<?php echo wp_kses_post( apply_filters( 'woocommerce_reset_variations_link', '<a class="reset_variations self-start font-label text-label-md text-light-primary hover:underline" href="#" aria-label="' . esc_attr__( 'Clear options', 'woocommerce' ) . '">' . esc_html__( 'Clear', 'woocommerce' ) . '</a>' ) ); ?>
		</div>
		<div class="reset_variations_alert sr-only" role="alert" aria-live="polite"></div>

		<?php do_action( 'woocommerce_after_variations_table' ); ?>

		<div class="single_variation_wrap">
			<?php
			do_action( 'woocommerce_before_single_variation' );
			do_action( 'woocommerce_single_variation' );
			do_action( 'woocommerce_after_single_variation' );
			?>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_variations_form' ); ?>
</form>

<?php
do_action( 'woocommerce_after_add_to_cart_form' );
