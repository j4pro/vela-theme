<?php
/**
 * Hero slider with stacked quick-jump cards. Manual controls only (no auto-rotation).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$slides = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$title = vela_text( "hero_{$i}_title" );
	if ( ! $title ) {
		continue;
	}
	$slides[] = array(
		'badge'  => vela_text( "hero_{$i}_badge" ),
		'title'  => $title,
		'text'   => vela_text( "hero_{$i}_text" ),
		'button' => vela_text( "hero_{$i}_button" ),
		'url'    => vela_link( vela_mod( "hero_{$i}_url" ), function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '' ),
		'image'  => (int) vela_mod( "hero_{$i}_image" ),
	);
}
if ( ! $slides ) {
	return;
}

// Quick cards: deal image = first on-sale product; bundle image from Customizer.
$deal_img = 0;
if ( function_exists( 'wc_get_product_ids_on_sale' ) ) {
	foreach ( array_slice( wc_get_product_ids_on_sale(), 0, 5 ) as $sale_id ) {
		$p = wc_get_product( $sale_id );
		if ( $p && $p->get_image_id() && $p->is_visible() ) {
			$deal_img = (int) $p->get_image_id();
			break;
		}
	}
}
$bundle_img = (int) vela_mod( 'bundle_image' );
$cards      = array(
	array( vela_text( 'promo_a_kicker' ), vela_text( 'promo_a_title' ), vela_link( vela_mod( 'promo_a_url' ) ), $deal_img, true ),
	array( vela_text( 'promo_b_kicker' ), vela_text( 'promo_b_title' ), vela_link( vela_mod( 'promo_b_url' ) ), $bundle_img, false ),
);
$total = count( $slides );
?>
<section id="hero" class="relative rounded-lg overflow-hidden vela-grad-hero vela-section-surface border border-light-outline-variant/60 px-5 sm:px-6 lg:px-10 pt-6 sm:pt-8 pb-16 lg:py-12" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured promotions', 'vela' ); ?>" data-vela-slider>
	<div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-6 lg:gap-8">
		<div class="lg:col-span-9">
			<?php foreach ( $slides as $n => $slide ) : ?>
				<div class="hero-slide" id="vela-slide-<?php echo esc_attr( $n ); ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: n 2: total */ __( '%1$d of %2$d', 'vela' ), $n + 1, $total ) ); ?>" <?php echo $n ? 'hidden' : ''; ?>>
					<div class="grid grid-cols-1 lg:grid-cols-9 items-center gap-6 lg:gap-8">
						<div class="lg:col-span-5 flex flex-col justify-center items-start gap-4 order-2 lg:order-1">
							<?php if ( $slide['badge'] ) : ?>
								<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-light-primary/10 text-light-primary font-label text-label-sm">
									<span class="w-1.5 h-1.5 rounded-full bg-light-primary" aria-hidden="true"></span><?php echo esc_html( $slide['badge'] ); ?>
								</span>
							<?php endif; ?>
							<?php if ( 0 === $n ) : ?>
								<h1 class="font-display text-display-lg-mobile sm:text-display-lg text-light-on-surface text-balance"><?php echo esc_html( $slide['title'] ); ?></h1>
							<?php else : ?>
								<h2 class="font-display text-display-lg-mobile sm:text-display-lg text-light-on-surface text-balance"><?php echo esc_html( $slide['title'] ); ?></h2>
							<?php endif; ?>
							<?php if ( $slide['text'] ) : ?>
								<p class="font-body text-body-lg text-light-on-surface-variant text-pretty"><?php echo esc_html( $slide['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( $slide['button'] ) : ?>
								<a href="<?php echo esc_url( $slide['url'] ); ?>" class="v-btn v-btn--primary v-btn--lg mt-1"><?php echo esc_html( $slide['button'] ); ?><?php vela_icon( 'arrow_forward', 18 ); ?></a>
							<?php endif; ?>
						</div>
						<div class="lg:col-span-4 h-[220px] sm:h-[280px] lg:h-[340px] rounded-md overflow-hidden bg-light-surface-container-lowest vela-card-shadow order-1 lg:order-2">
							<?php
							if ( $slide['image'] ) {
								echo wp_get_attachment_image(
									$slide['image'],
									'vela-hero',
									false,
									array(
										'class'         => 'w-full h-full object-cover',
										'sizes'         => '(min-width: 1024px) 400px, 100vw',
										'loading'       => $n ? 'lazy' : 'eager',
										'data-vela-lcp' => 0 === $n ? 1 : '',
									)
								);
							} else {
								echo '<div class="w-full h-full vela-grad-surface" aria-hidden="true"></div>';
							}
							?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="lg:col-span-3 grid grid-cols-2 lg:grid-cols-1 gap-3 lg:gap-3.5">
			<?php foreach ( $cards as $card ) : ?>
				<?php
				list( $kicker, $title, $url, $img, $primary ) = $card;
				if ( ! $title ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( $url ); ?>" class="group rounded-md <?php echo $primary ? 'vela-grad-cta' : 'bg-light-surface-container-lowest'; ?> p-3 flex items-center gap-3 sm:gap-3.5 vela-card-shadow transition-transform duration-state-change ease-state-change hover:-translate-y-0.5 v-focus">
					<?php if ( $img ) : ?>
						<span class="w-12 h-12 sm:w-16 sm:h-16 rounded overflow-hidden bg-light-surface-container-lowest shrink-0"><?php echo wp_get_attachment_image( $img, 'thumbnail', false, array( 'class' => 'w-full h-full object-cover', 'alt' => '' ) ); ?></span>
					<?php endif; ?>
					<span class="flex flex-col min-w-0">
						<span class="font-label text-label-sm <?php echo $primary ? 'text-light-on-primary/90' : 'text-light-primary'; ?>"><?php echo esc_html( $kicker ); ?></span>
						<span class="font-headline text-title-md sm:text-title-lg leading-snug <?php echo $primary ? 'text-light-on-primary' : 'text-light-on-surface'; ?>"><?php echo esc_html( $title ); ?></span>
						<span class="hidden sm:inline-flex items-center gap-1 font-label text-label-md pt-1 <?php echo $primary ? 'text-light-on-primary' : 'text-light-primary'; ?>"><?php esc_html_e( 'Explore', 'vela' ); ?><?php vela_icon( 'arrow_forward', 15 ); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ( $total > 1 ) : ?>
		<div class="absolute bottom-3.5 left-1/2 -translate-x-1/2 z-10 inline-flex items-center gap-2 px-2 py-1 rounded-full bg-light-surface-container-lowest/95 vela-card-shadow">
			<button type="button" class="v-icon-btn w-8 h-8 text-light-on-surface-variant hover:bg-light-surface-container-low" data-vela-slide-prev aria-controls="<?php echo esc_attr( implode( ' ', array_map( static fn( $i ) => 'vela-slide-' . $i, array_keys( $slides ) ) ) ); ?>">
				<?php vela_icon( 'chevron_left', 18 ); ?><span class="sr-only"><?php esc_html_e( 'Previous slide', 'vela' ); ?></span>
			</button>
			<div class="flex items-center">
				<?php foreach ( $slides as $n => $slide ) : ?>
					<button type="button" class="hero-dot box-content p-2 bg-clip-content h-2 rounded-full transition-all duration-state-change ease-state-change <?php echo $n ? 'w-2 bg-light-outline-variant hover:bg-light-primary-container' : 'w-7 vela-grad-cta'; ?>" data-vela-slide-dot="<?php echo esc_attr( $n ); ?>" aria-controls="vela-slide-<?php echo esc_attr( $n ); ?>" aria-current="<?php echo $n ? 'false' : 'true'; ?>">
						<span class="sr-only"><?php echo esc_html( sprintf( /* translators: 1: number 2: title */ __( 'Show slide %1$d: %2$s', 'vela' ), $n + 1, $slide['title'] ) ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
			<button type="button" class="v-icon-btn w-8 h-8 text-light-on-surface-variant hover:bg-light-surface-container-low" data-vela-slide-next aria-controls="<?php echo esc_attr( implode( ' ', array_map( static fn( $i ) => 'vela-slide-' . $i, array_keys( $slides ) ) ) ); ?>">
				<?php vela_icon( 'chevron_right', 18 ); ?><span class="sr-only"><?php esc_html_e( 'Next slide', 'vela' ); ?></span>
			</button>
		</div>
	<?php endif; ?>
</section>
