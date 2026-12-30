<?php
/**
 * Right-hand brand panel of the split-screen sign-in layout (decorative).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;
?>
<aside class="hidden lg:flex relative overflow-hidden vela-auth-panel text-white items-center" aria-label="<?php esc_attr_e( 'About membership', 'vela' ); ?>">
	<svg class="absolute -top-40 -right-40 w-[520px] h-[520px] text-white/10" viewBox="0 0 520 520" fill="none" aria-hidden="true"><circle cx="260" cy="260" r="259" stroke="currentColor"/></svg>
	<svg class="absolute -bottom-56 -left-24 w-[440px] h-[440px] text-white/10" viewBox="0 0 440 440" fill="none" aria-hidden="true"><circle cx="220" cy="220" r="219" stroke="currentColor"/></svg>
	<div class="relative px-16 xl:px-24 max-w-[640px]">
		<p class="font-mono text-mono-sm tracking-[0.35em] text-white/70 mb-6"><?php echo esc_html( vela_text( 'auth_kicker' ) ); ?></p>
		<p class="font-display text-[44px] leading-[50px] font-bold tracking-tight text-balance">
			<?php echo esc_html( vela_text( 'auth_title' ) ); ?>
			<span class="text-light-inverse-primary"><?php echo esc_html( vela_text( 'auth_accent' ) ); ?></span>
			<?php
			/* translators: %s site name */
			printf( esc_html__( '— with %s.', 'vela' ), esc_html( get_bloginfo( 'name' ) ) );
			?>
		</p>
		<p class="mt-8 font-body text-body-lg text-white/80 max-w-md"><?php echo esc_html( vela_text( 'auth_text' ) ); ?></p>
		<ol class="mt-10 flex items-center gap-4 font-mono text-mono-sm tracking-widest text-white/90" aria-label="<?php esc_attr_e( 'Membership steps', 'vela' ); ?>">
			<li><?php esc_html_e( 'DISCOVER', 'vela' ); ?></li>
			<li class="flex-1 h-px bg-white/25" aria-hidden="true"></li>
			<li><?php esc_html_e( 'COLLECT', 'vela' ); ?></li>
			<li class="flex-1 h-px bg-white/25" aria-hidden="true"></li>
			<li><?php esc_html_e( 'ENJOY', 'vela' ); ?></li>
		</ol>
	</div>
</aside>
