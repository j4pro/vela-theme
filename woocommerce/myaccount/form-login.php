<?php
/**
 * Sign in / Create account (split-screen auth layout, tabbed).
 *
 * @package Vela
 * @version 9.9.0
 */

defined( 'ABSPATH' ) || exit;

$can_register = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
// phpcs:ignore WordPress.Security.NonceVerification
$start_register = $can_register && ( isset( $_GET['action'] ) && 'register' === $_GET['action'] || isset( $_POST['register'] ) );

do_action( 'woocommerce_before_customer_login_form' );
?>
<div class="flex flex-col gap-6" data-vela-auth>
	<div class="flex flex-col gap-2">
		<p class="font-label text-label-md text-light-primary uppercase tracking-wider"><?php esc_html_e( 'Secure Access', 'vela' ); ?></p>
		<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface" data-vela-auth-title data-login="<?php esc_attr_e( 'Welcome back', 'vela' ); ?>" data-register="<?php esc_attr_e( 'Create your account', 'vela' ); ?>"><?php $start_register ? esc_html_e( 'Create your account', 'vela' ) : esc_html_e( 'Welcome back', 'vela' ); ?></h1>
		<p class="font-body text-body-md text-light-on-surface-variant">
			<?php
			/* translators: %s site name */
			printf( esc_html__( 'Sign in to your %s account to manage orders and saved essentials.', 'vela' ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>

	<?php if ( $can_register ) : ?>
		<div class="grid grid-cols-2 gap-1 p-1 rounded-full bg-light-surface-container-low border border-light-outline-variant/40" role="tablist" aria-label="<?php esc_attr_e( 'Account access', 'vela' ); ?>">
			<button type="button" role="tab" id="vela-tab-login" aria-controls="vela-panel-login" aria-selected="<?php echo $start_register ? 'false' : 'true'; ?>" tabindex="<?php echo $start_register ? '-1' : '0'; ?>" class="v-seg" data-vela-auth-tab="login"><?php esc_html_e( 'Sign In', 'vela' ); ?></button>
			<button type="button" role="tab" id="vela-tab-register" aria-controls="vela-panel-register" aria-selected="<?php echo $start_register ? 'true' : 'false'; ?>" tabindex="<?php echo $start_register ? '0' : '-1'; ?>" class="v-seg" data-vela-auth-tab="register"><?php esc_html_e( 'Create Account', 'vela' ); ?></button>
		</div>
	<?php endif; ?>

	<div id="vela-panel-login" <?php echo $can_register ? 'role="tabpanel" aria-labelledby="vela-tab-login"' : ''; ?> <?php echo $start_register ? 'hidden' : ''; ?>>
		<form class="woocommerce-form woocommerce-form-login login flex flex-col gap-4" method="post" novalidate>
			<?php do_action( 'woocommerce_login_form_start' ); ?>
			<p class="v-field">
				<label for="username" class="v-label"><?php esc_html_e( 'Email or username', 'vela' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="sr-only"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text v-input" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification ?>" required aria-required="true" />
			</p>
			<p class="v-field">
				<span class="flex items-center justify-between gap-2">
					<label for="password" class="v-label"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="sr-only"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
					<a class="font-label text-label-md text-light-primary hover:underline rounded v-focus" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot password?', 'vela' ); ?></a>
				</span>
				<span class="relative block">
					<input class="woocommerce-Input woocommerce-Input--text input-text v-input pr-28" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
					<button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 px-2 py-1 rounded font-label text-label-md text-light-on-surface-variant hover:text-light-primary v-focus" data-vela-reveal="password" aria-pressed="false"><?php esc_html_e( 'Show password', 'vela' ); ?></button>
				</span>
			</p>
			<?php do_action( 'woocommerce_login_form' ); ?>
			<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme inline-flex items-center gap-2.5 font-body text-body-md cursor-pointer">
				<input class="woocommerce-form__input woocommerce-form__input-checkbox v-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'Keep me signed in', 'vela' ); ?></span>
			</label>
			<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
			<button type="submit" class="woocommerce-button woocommerce-form-login__submit v-btn v-btn--primary v-btn--lg w-full" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>"><?php esc_html_e( 'Sign In', 'vela' ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></button>
			<?php do_action( 'woocommerce_login_form_end' ); ?>
		</form>
	</div>

	<?php if ( $can_register ) : ?>
		<div id="vela-panel-register" role="tabpanel" aria-labelledby="vela-tab-register" <?php echo $start_register ? '' : 'hidden'; ?>>
			<form method="post" class="woocommerce-form woocommerce-form-register register flex flex-col gap-4" <?php do_action( 'woocommerce_register_form_tag' ); ?> novalidate>
				<?php do_action( 'woocommerce_register_form_start' ); ?>
				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
					<p class="v-field">
						<label for="reg_username" class="v-label"><?php esc_html_e( 'Username', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="sr-only"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
						<input type="text" class="woocommerce-Input woocommerce-Input--text input-text v-input" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification ?>" required aria-required="true" />
					</p>
				<?php endif; ?>
				<p class="v-field">
					<label for="reg_email" class="v-label"><?php esc_html_e( 'Email address', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="sr-only"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
					<input type="email" class="woocommerce-Input woocommerce-Input--text input-text v-input" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification ?>" required aria-required="true" />
				</p>
				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
					<p class="v-field">
						<label for="reg_password" class="v-label"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="sr-only"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
						<span class="relative block">
							<input type="password" class="woocommerce-Input woocommerce-Input--text input-text v-input pr-28" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
							<button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 px-2 py-1 rounded font-label text-label-md text-light-on-surface-variant hover:text-light-primary v-focus" data-vela-reveal="reg_password" aria-pressed="false"><?php esc_html_e( 'Show password', 'vela' ); ?></button>
						</span>
					</p>
				<?php else : ?>
					<p class="font-body text-body-md text-light-on-surface-variant"><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'woocommerce' ); ?></p>
				<?php endif; ?>
				<?php do_action( 'woocommerce_register_form' ); ?>
				<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
				<button type="submit" class="woocommerce-Button woocommerce-button woocommerce-form-register__submit v-btn v-btn--primary v-btn--lg w-full" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>"><?php esc_html_e( 'Create Account', 'vela' ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></button>
				<?php do_action( 'woocommerce_register_form_end' ); ?>
			</form>
		</div>
	<?php endif; ?>
</div>
<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
