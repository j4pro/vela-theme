<?php
/**
 * Shop by category tiles (top-level product categories).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$cats = array_slice( vela_departments(), 0, 8 );
if ( ! $cats ) {
	return;
}
$cols = count( $cats ) >= 4 ? 'lg:grid-cols-4' : ( 3 === count( $cats ) ? 'lg:grid-cols-3' : 'lg:grid-cols-2' );
?>
<section id="categories" aria-labelledby="categories-heading" class="flex flex-col gap-gutter-lg scroll-mt-24">
	<div class="flex flex-wrap items-end justify-between gap-4">
		<?php vela_section_heading( 'categories-heading', vela_text( 'home_categories_title' ), vela_text( 'home_categories_subtitle' ) ); ?>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="font-label text-label-lg text-light-primary hover:underline inline-flex items-center gap-1 rounded v-focus"><?php esc_html_e( 'View All Departments', 'vela' ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></a>
	</div>
	<ul class="grid grid-cols-2 <?php echo esc_attr( $cols ); ?> gap-3 sm:gap-gutter-lg" role="list">
		<?php foreach ( $cats as $cat ) : ?>
			<?php $thumb = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true ); ?>
			<li>
				<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="group relative block h-40 sm:h-48 rounded-md overflow-hidden bg-light-surface-container-low vela-card-shadow transition-transform duration-state-change ease-state-change hover:-translate-y-0.5 v-focus">
					<?php
					if ( $thumb ) {
						echo wp_get_attachment_image(
							$thumb,
							'vela-tile',
							false,
							array(
								'class' => 'w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.03]',
								'alt'   => '',
								'sizes' => '(min-width: 1024px) 300px, 50vw',
							)
						);
					}
					?>
					<span class="absolute inset-0 bg-gradient-to-t from-light-on-surface/95 via-light-on-surface/55 to-transparent" aria-hidden="true"></span>
					<span class="absolute inset-x-0 bottom-0 p-3 sm:p-4 flex items-end justify-between gap-2">
						<span class="flex flex-col gap-0.5 min-w-0">
							<h3 class="font-headline text-title-md sm:text-title-lg text-light-on-primary"><?php echo esc_html( $cat->name ); ?></h3>
							<span class="font-label text-label-md text-light-on-primary/95 tabular-nums">
								<?php
								/* translators: %s count */
								printf( esc_html( _n( '%s item', '%s items', $cat->count, 'vela' ) ), esc_html( number_format_i18n( $cat->count ) ) );
								?>
							</span>
						</span>
						<span class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-sm text-light-on-primary inline-flex items-center justify-center shrink-0 group-hover:bg-light-primary transition-colors duration-state-change ease-state-change" aria-hidden="true"><?php vela_icon( 'arrow_forward', 16 ); ?></span>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
