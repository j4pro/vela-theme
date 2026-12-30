<?php
/**
 * Pages. WooCommerce views (cart, checkout, account) render full-bleed without a page title.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

get_header();

$vela_is_wc_view = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );

while ( have_posts() ) :
	the_post();
	if ( $vela_is_wc_view ) :
		if ( 'auth' === vela_layout() ) {
			the_content();
			continue;
		}
		?>
		<div class="<?php echo esc_attr( vela_container() ); ?> py-gutter-lg lg:py-gutter-xl">
			<?php the_content(); ?>
		</div>
		<?php
	else :
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( vela_container() . ' py-gutter-lg lg:py-section' ); ?>>
			<div class="max-w-[820px] mx-auto flex flex-col gap-6">
				<?php if ( function_exists( 'woocommerce_breadcrumb' ) && ! is_front_page() ) : ?>
					<?php woocommerce_breadcrumb(); ?>
				<?php endif; ?>
				<header class="flex flex-col gap-3">
					<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface text-balance"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="font-body text-body-lg text-light-on-surface-variant"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="rounded-lg overflow-hidden vela-card-shadow"><?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto', 'data-vela-lcp' => 1 ) ); ?></figure>
				<?php endif; ?>
				<div class="v-panel v-prose">
					<?php
					the_content();
					wp_link_pages( array( 'before' => '<nav class="v-pagination" aria-label="' . esc_attr__( 'Page sections', 'vela' ) . '"><ul><li>', 'after' => '</li></ul></nav>', 'separator' => '</li><li>' ) );
					?>
				</div>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>
		<?php
	endif;
endwhile;

get_footer();
