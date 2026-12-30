<?php
/**
 * My Account shell: profile header + navigation + content.
 *
 * @package Vela
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

$user    = wp_get_current_user();
$name    = trim( $user->first_name . ' ' . $user->last_name );
$name    = $name ? $name : $user->display_name;
$stats   = vela_account_stats( $user->ID );
$since   = $user->user_registered ? wp_date( 'Y', strtotime( $user->user_registered ) ) : '';
?>
<div class="flex flex-col gap-gutter-lg lg:gap-gutter-xl">
	<section class="rounded-lg vela-grad-surface vela-section-surface border border-light-primary/15 p-5 sm:p-6 lg:px-8 flex flex-col md:flex-row md:items-center md:justify-between gap-5" aria-label="<?php esc_attr_e( 'Your profile', 'vela' ); ?>">
		<div class="flex items-center gap-4 min-w-0">
			<span class="w-14 h-14 sm:w-16 sm:h-16 rounded-full vela-grad-cta text-light-on-primary inline-flex items-center justify-center font-display text-headline-md shrink-0" aria-hidden="true"><?php echo esc_html( vela_initials( $name ) ); ?></span>
			<div class="min-w-0">
				<div class="flex flex-wrap items-center gap-2">
					<h1 class="font-display text-headline-md sm:text-[26px] text-light-on-surface truncate"><?php echo esc_html( $name ); ?></h1>
					<span class="v-badge v-badge--outline">
						<?php
						/* translators: %s site name */
						printf( esc_html__( '%s Member', 'vela' ), esc_html( get_bloginfo( 'name' ) ) );
						?>
					</span>
				</div>
				<p class="font-body text-body-md text-light-on-surface-variant truncate">
					<?php echo esc_html( $user->user_email ); ?>
					<?php if ( $since ) : ?>
						<span aria-hidden="true">·</span>
						<?php
						/* translators: %s year */
						printf( esc_html__( 'Member since %s', 'vela' ), esc_html( $since ) );
						?>
					<?php endif; ?>
				</p>
			</div>
		</div>
		<dl class="grid grid-cols-3 gap-4 md:gap-0 md:divide-x md:divide-light-outline-variant/50">
			<div class="flex flex-col-reverse md:px-6">
				<dt class="font-label text-label-md text-light-on-surface-variant"><?php esc_html_e( 'Orders', 'vela' ); ?></dt>
				<dd class="font-display text-title-lg tabular-nums"><?php echo esc_html( number_format_i18n( $stats['orders'] ) ); ?></dd>
			</div>
			<?php if ( vela_has_feature( 'wishlist' ) ) : ?>
				<div class="flex flex-col-reverse md:px-6">
					<dt class="font-label text-label-md text-light-on-surface-variant"><?php esc_html_e( 'Saved Items', 'vela' ); ?></dt>
					<dd class="font-display text-title-lg tabular-nums"><?php echo esc_html( number_format_i18n( $stats['saved'] ) ); ?></dd>
				</div>
			<?php endif; ?>
			<div class="flex flex-col-reverse md:pl-6">
				<dt class="font-label text-label-md text-light-on-surface-variant"><?php esc_html_e( 'Promo Saved', 'vela' ); ?></dt>
				<dd class="font-display text-title-lg text-light-primary tabular-nums"><?php echo wp_kses_post( wc_price( $stats['savings'] ) ); ?></dd>
			</div>
		</dl>
	</section>

	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
		<div class="lg:col-span-3 lg:sticky lg:top-24">
			<?php do_action( 'woocommerce_account_navigation' ); ?>
		</div>
		<div class="woocommerce-MyAccount-content lg:col-span-9 min-w-0 flex flex-col gap-gutter-md">
			<?php do_action( 'woocommerce_account_content' ); ?>
		</div>
	</div>
</div>
