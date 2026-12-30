<?php
/**
 * Language or currency switcher (data from the Vela Store Setup plugin).
 *
 * Plain links inside a disclosure menu: works without JavaScript (the menu is
 * a native toggle when JS runs; without it the links are always reachable in
 * the mobile menu and footer list variant).
 *
 * Args:
 *   type      'language' | 'currency'
 *   direction 'down' (header) | 'up' (footer)
 *   variant   'menu' (pill + popover) | 'list' (inline chips, e.g. mobile menu)
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$vela_type    = ( $args['type'] ?? 'language' ) === 'currency' ? 'currency' : 'language';
$vela_dir     = ( $args['direction'] ?? 'down' ) === 'up' ? 'up' : 'down';
$vela_variant = ( $args['variant'] ?? 'menu' ) === 'list' ? 'list' : 'menu';
$vela_data    = array();
if ( 'currency' === $vela_type && function_exists( 'vss_currency_switcher' ) ) {
	$vela_data = vss_currency_switcher();
} elseif ( 'language' === $vela_type && function_exists( 'vss_language_switcher' ) ) {
	$vela_data = vss_language_switcher();
}
if ( empty( $vela_data['items'] ) || empty( $vela_data['current'] ) ) {
	return;
}
$vela_is_cur = 'currency' === $vela_type;
$vela_title  = $vela_is_cur ? __( 'Currency', 'vela' ) : __( 'Language', 'vela' );
$vela_id     = wp_unique_id( 'vela-' . $vela_type . '-' );
$vela_cur    = $vela_data['current'];

$vela_link = static function ( $item, $class ) use ( $vela_is_cur ) {
	printf(
		'<a href="%1$s" class="%2$s" %3$s %4$s>%5$s</a>',
		esc_url( $item['url'] ),
		esc_attr( $class . ( $item['current'] ? ' is-current' : '' ) ),
		$item['current'] ? 'aria-current="true"' : '',
		$vela_is_cur
			? 'rel="nofollow"'
			: sprintf( 'lang="%1$s" hreflang="%1$s"', esc_attr( $item['hreflang'] ) ),
		esc_html( $item['label'] )
	);
};

if ( 'list' === $vela_variant ) :
	?>
	<div class="flex flex-col gap-2" role="group" aria-labelledby="<?php echo esc_attr( $vela_id ); ?>">
		<p id="<?php echo esc_attr( $vela_id ); ?>" class="px-3 font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant"><?php echo esc_html( $vela_title ); ?></p>
		<ul class="flex flex-wrap gap-2 px-3" role="list">
			<?php foreach ( $vela_data['items'] as $vela_item ) : ?>
				<li><?php $vela_link( $vela_item, 'vela-locale-chip ' . ( $vela_is_cur ? 'font-mono text-mono-sm' : 'font-label text-label-md' ) ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	return;
endif;
?>
<div class="relative shrink-0" data-vela-menu>
	<button type="button" class="vela-locale-btn <?php echo $vela_is_cur ? 'h-10 px-3' : 'h-9 px-3'; ?> inline-flex items-center gap-1.5 rounded-full border text-light-on-surface transition-colors duration-state-change ease-state-change v-focus" aria-expanded="false" aria-controls="<?php echo esc_attr( $vela_id ); ?>">
		<?php if ( ! $vela_is_cur ) : ?>
			<?php vela_icon( 'language', 16, 'text-light-primary' ); ?>
		<?php endif; ?>
		<span class="sr-only"><?php echo esc_html( $vela_title ); ?>: </span>
		<span class="<?php echo $vela_is_cur ? 'font-mono text-mono-sm' : 'font-label text-label-md'; ?> whitespace-nowrap">
			<?php echo esc_html( $vela_is_cur ? $vela_cur['code'] . ' ' . $vela_cur['symbol'] : $vela_cur['label'] ); ?>
		</span>
		<?php vela_icon( 'expand_more', 16, 'text-light-on-surface-variant' ); ?>
	</button>
	<div id="<?php echo esc_attr( $vela_id ); ?>" class="vela-locale-menu absolute right-0 <?php echo 'up' === $vela_dir ? 'bottom-full mb-2' : 'top-full mt-2'; ?> w-48 rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant/60 shadow-[0_12px_32px_-8px_rgba(15,23,42,0.14)] p-2 z-50" hidden>
		<p class="px-2.5 py-1 font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant" aria-hidden="true"><?php echo esc_html( $vela_title ); ?></p>
		<ul class="flex flex-col gap-1 mt-1" role="list" aria-label="<?php echo esc_attr( $vela_title ); ?>">
			<?php foreach ( $vela_data['items'] as $vela_item ) : ?>
				<li><?php $vela_link( $vela_item, 'vela-locale-opt block px-2.5 py-2 rounded-lg text-left ' . ( $vela_is_cur ? 'font-mono text-mono-sm' : 'font-label text-label-md' ) ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
