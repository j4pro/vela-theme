<?php
/**
 * Dual promo banners: bundle + members offer.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$has_wc     = class_exists( 'WooCommerce' );
$bundle     = vela_text( 'bundle_title' );
$member     = vela_text( 'member_title' );
$bundle_url = vela_link( vela_mod( 'bundle_url' ), $has_wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) );
$member_url = vela_mod( 'member_url' ) ? vela_link( vela_mod( 'member_url' ) ) : ( $has_wc ? add_query_arg( 'action', 'register', wc_get_page_permalink( 'myaccount' ) ) : wp_registration_url() );
$image      = (int) vela_mod( 'bundle_image' );
if ( ! $bundle && ! $member ) {
	return;
}
?>
<section id="bundles" aria-label="<?php esc_attr_e( 'Bundles and member offers', 'vela' ); ?>" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch scroll-mt-24">
	<?php if ( $bundle ) : ?>
		<div class="<?php echo $member ? 'lg:col-span-7' : 'lg:col-span-12'; ?> rounded-lg vela-grad-surface p-5 sm:p-gutter-xl vela-card-shadow">
			<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-center h-full">
				<?php if ( $image ) : ?>
					<div class="md:col-span-6 rounded-md overflow-hidden shadow-sm bg-light-surface-container-lowest">
						<?php echo wp_get_attachment_image( $image, 'vela-tile', false, array( 'class' => 'w-full h-48 sm:h-56 object-cover', 'alt' => '', 'sizes' => '(min-width: 1024px) 360px, 100vw' ) ); ?>
					</div>
				<?php endif; ?>
				<div class="<?php echo $image ? 'md:col-span-6' : 'md:col-span-12'; ?> flex flex-col items-start gap-3">
					<?php if ( vela_text( 'bundle_badge' ) ) : ?><span class="v-badge v-badge--primary"><?php echo esc_html( vela_text( 'bundle_badge' ) ); ?></span><?php endif; ?>
					<h2 class="font-headline text-headline-md text-light-on-surface text-balance"><?php echo esc_html( $bundle ); ?></h2>
					<p class="font-body text-body-md text-light-on-surface-variant text-pretty"><?php echo esc_html( vela_text( 'bundle_text' ) ); ?></p>
					<?php if ( vela_text( 'bundle_button' ) ) : ?>
						<a href="<?php echo esc_url( $bundle_url ); ?>" class="v-btn v-btn--primary"><?php echo esc_html( vela_text( 'bundle_button' ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
	<?php if ( $member ) : ?>
		<div class="<?php echo $bundle ? 'lg:col-span-5' : 'lg:col-span-12'; ?> rounded-lg vela-grad-surface p-5 sm:p-gutter-xl flex flex-col justify-between gap-gutter-md vela-card-shadow">
			<div class="flex flex-col items-start gap-3">
				<?php if ( vela_text( 'member_badge' ) ) : ?><span class="v-badge v-badge--primary"><?php echo esc_html( vela_text( 'member_badge' ) ); ?></span><?php endif; ?>
				<h2 class="font-headline text-headline-md text-light-on-surface text-balance"><?php echo esc_html( $member ); ?></h2>
				<p class="font-body text-body-md text-light-on-surface-variant text-pretty"><?php echo esc_html( vela_text( 'member_text' ) ); ?></p>
			</div>
			<div class="flex flex-wrap items-center gap-3 pt-2">
				<?php if ( vela_text( 'member_code' ) ) : ?>
					<button type="button" class="font-mono text-mono-sm px-3.5 py-1.5 rounded-full bg-light-surface-container-lowest text-light-primary shadow-sm inline-flex items-center gap-1.5 v-focus" data-vela-copy="<?php echo esc_attr( vela_text( 'member_code' ) ); ?>" data-copied="<?php esc_attr_e( 'Copied!', 'vela' ); ?>">
						<?php echo esc_html( vela_text( 'member_code' ) ); ?><span class="sr-only"> — <?php esc_html_e( 'copy code', 'vela' ); ?></span>
					</button>
				<?php endif; ?>
				<?php if ( vela_text( 'member_button' ) ) : ?>
					<a href="<?php echo esc_url( $member_url ); ?>" class="v-btn v-btn--primary"><?php echo esc_html( vela_text( 'member_button' ) ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
