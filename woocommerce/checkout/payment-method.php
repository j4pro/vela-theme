<?php
/**
 * A single payment method card.
 *
 * @package Vela
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?> v-pay-method">
	<?php // Radio sits beside (not inside) the label: gateways such as Stripe rewrite the label text with JS. ?>
	<div class="v-option-card relative">
		<input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio v-radio" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>" data-vela-button="<?php echo esc_attr( vela_order_button_label( $gateway->id ) ); ?>" />
		<label for="payment_method_<?php echo esc_attr( $gateway->id ); ?>" class="flex-1 min-w-0 cursor-pointer font-label text-label-lg text-light-on-surface after:absolute after:inset-0 after:content-['']"><?php echo wp_kses_post( apply_filters( 'woocommerce_gateway_title', $gateway->get_title(), $gateway->id ) ); // Re-filtered: some gateways (Stripe optimized checkout) return a hard-coded title. ?></label>
		<span class="v-pay-method__icon"><?php echo $gateway->get_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	</div>
	<?php if ( $gateway->has_fields() || $gateway->get_description() ) : ?>
		<div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?>" <?php if ( ! $gateway->chosen ) : /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>style="display:none;"<?php endif; /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>>
			<?php $gateway->payment_fields(); ?>
			<?php do_action( 'vela_after_payment_fields', $gateway ); ?>
		</div>
	<?php endif; ?>
</li>
