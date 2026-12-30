<?php
/**
 * Top announcement bar.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

if ( ! vela_mod( 'announce_enabled' ) ) {
	return;
}
$label     = vela_text( 'announce_label' );
$highlight = vela_text( 'announce_highlight' );
$extra     = vela_text( 'announce_extra' );
$code      = vela_text( 'announce_code' );
$link_text = vela_text( 'announce_link_text' );
$link_url  = vela_link( vela_mod( 'announce_link_url' ) );
if ( ! $label && ! $highlight && ! $extra && ! $code ) {
	return;
}
?>
<div class="vela-grad-bar py-2 px-4 border-b border-light-primary/10" role="region" aria-label="<?php esc_attr_e( 'Store announcement', 'vela' ); ?>">
	<div class="max-w-[1280px] mx-auto flex flex-wrap items-center justify-center gap-x-2.5 gap-y-1 text-center">
		<p class="font-body text-label-md text-light-on-surface-variant">
			<?php if ( $label ) : ?><span><?php echo esc_html( $label ); ?></span><?php endif; ?>
			<?php if ( $highlight ) : ?><span class="text-light-on-surface font-medium"><?php echo esc_html( $highlight ); ?></span><?php endif; ?>
			<?php if ( $extra ) : ?><span class="hidden sm:inline" aria-hidden="true">·</span> <span class="hidden sm:inline"><?php echo esc_html( $extra ); ?></span><?php endif; ?>
			<?php if ( $code ) : ?>
				<span class="hidden md:inline" aria-hidden="true">·</span>
				<span class="hidden md:inline"><?php esc_html_e( 'Use code', 'vela' ); ?> <span class="font-mono text-mono-sm text-light-primary"><?php echo esc_html( $code ); ?></span></span>
			<?php endif; ?>
		</p>
		<?php if ( $link_text ) : ?>
			<a href="<?php echo esc_url( $link_url ); ?>" class="inline-flex items-center gap-0.5 font-label text-label-md text-light-primary hover:underline rounded v-focus">
				<span><?php echo esc_html( $link_text ); ?></span><?php vela_icon( 'arrow_forward', 15 ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
