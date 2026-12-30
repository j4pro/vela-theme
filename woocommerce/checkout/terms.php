<?php
/**
 * Checkout terms & privacy notice (required marker kept inline with the text).
 *
 * @package Vela
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

if ( apply_filters( 'woocommerce_checkout_show_terms', true ) && function_exists( 'wc_terms_and_conditions_checkbox_enabled' ) ) {
	do_action( 'woocommerce_checkout_before_terms_and_conditions' );
	?>
	<div class="woocommerce-terms-and-conditions-wrapper flex flex-col gap-3">
		<?php do_action( 'woocommerce_checkout_terms_and_conditions' ); ?>

		<?php if ( wc_terms_and_conditions_checkbox_enabled() ) : ?>
			<p class="form-row validate-required vela-terms m-0">
				<label for="terms" class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox flex items-start gap-3 cursor-pointer font-body text-body-md text-light-on-surface">
					<input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox v-checkbox mt-0.5 shrink-0" name="terms" <?php checked( apply_filters( 'woocommerce_terms_is_checked_default', isset( $_POST['terms'] ) ), true ); // phpcs:ignore WordPress.Security.NonceVerification.Missing ?> id="terms" required aria-required="true" />
					<span class="woocommerce-terms-and-conditions-checkbox-text min-w-0"><?php wc_terms_and_conditions_checkbox_text(); ?><abbr class="required ml-0.5 text-light-error no-underline" title="<?php esc_attr_e( 'required', 'woocommerce' ); ?>" aria-hidden="true">*</abbr></span>
				</label>
				<input type="hidden" name="terms-field" value="1" />
			</p>
		<?php endif; ?>
	</div>
	<?php
	do_action( 'woocommerce_checkout_after_terms_and_conditions' );
}
