<?php
/**
 * Trust & guarantee strip.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$icons = array( 1 => 'local_shipping', 2 => 'verified_user', 3 => 'assignment_return', 4 => 'support_agent' );
$items = array();
foreach ( $icons as $i => $icon ) {
	$title = vela_text( "trust_{$i}_title" );
	if ( $title ) {
		$items[] = array( $icon, $title, vela_text( "trust_{$i}_text" ) );
	}
}
if ( ! $items ) {
	return;
}
?>
<section id="guarantees" aria-label="<?php esc_attr_e( 'Store guarantees', 'vela' ); ?>">
	<ul class="py-1 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 items-center" role="list">
		<?php foreach ( $items as $item ) : ?>
			<li class="flex items-center gap-3 sm:gap-3.5">
				<span class="w-10 h-10 rounded-md bg-light-surface-container-lowest vela-card-shadow text-light-primary inline-flex items-center justify-center shrink-0"><?php vela_icon( $item[0], 20 ); ?></span>
				<span class="flex flex-col min-w-0">
					<span class="font-label text-label-lg text-light-on-surface"><?php echo esc_html( $item[1] ); ?></span>
					<?php if ( $item[2] ) : ?><span class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html( $item[2] ); ?></span><?php endif; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
