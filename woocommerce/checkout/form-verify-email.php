<?php
/**
 * Email check shown instead of the order confirmation when the shopper can't
 * be identified (e.g. the link was opened in another browser).
 *
 * @package Vela
 * @version 7.9.0
 *
 * @var bool   $failed_submission Whether the last attempt failed.
 * @var string $verify_url        Form action.
 */

defined( 'ABSPATH' ) || exit;
?>
<form name="checkout" method="post" class="woocommerce-form woocommerce-verify-email max-w-[560px] mx-auto v-panel flex flex-col gap-5" action="<?php echo esc_url( $verify_url ); ?>">
	<?php
	wp_nonce_field( 'wc_verify_email', 'check_submission' );

	if ( $failed_submission ) {
		wc_print_notice( esc_html__( 'We were unable to verify the email address you provided. Please try again.', 'woocommerce' ), 'error' );
	}
	?>
	<div class="flex items-start gap-3">
		<span class="w-10 h-10 shrink-0 rounded-full bg-light-primary/10 text-light-primary inline-flex items-center justify-center"><?php vela_icon( 'lock', 20 ); ?></span>
		<p class="font-body text-body-md text-light-on-surface-variant">
			<?php
			printf(
				/* translators: 1: opening login link 2: closing login link */
				esc_html__( 'To view this page, you must either %1$slogin%2$s or verify the email address associated with the order.', 'woocommerce' ),
				'<a class="text-light-primary font-medium hover:underline rounded v-focus" href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">',
				'</a>'
			);
			?>
		</p>
	</div>

	<p class="form-row flex flex-col gap-1.5 !m-0">
		<label for="email" class="v-label"><?php esc_html_e( 'Email address', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
		<input type="email" class="input-text v-input" name="email" id="email" autocomplete="email" required aria-required="true" <?php echo $failed_submission ? 'aria-invalid="true"' : ''; ?> />
	</p>

	<button type="submit" class="woocommerce-button v-btn v-btn--primary w-full <?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ); ?>" name="verify" value="1">
		<?php vela_icon( 'mail', 18 ); ?>
		<?php esc_html_e( 'Verify', 'woocommerce' ); ?>
	</button>
</form>
