<?php
/**
 * Blog post.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( vela_container() . ' py-gutter-lg lg:py-section' ); ?>>
		<div class="max-w-[760px] mx-auto flex flex-col gap-6">
			<header class="flex flex-col gap-3">
				<p class="font-label text-label-md text-light-primary uppercase tracking-wider"><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></p>
				<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-balance"><?php the_title(); ?></h1>
				<p class="font-label text-label-md text-light-on-surface-variant">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					· <?php the_author(); ?>
				</p>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="rounded-lg overflow-hidden vela-card-shadow"><?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto', 'data-vela-lcp' => 1 ) ); ?></figure>
			<?php endif; ?>
			<div class="v-panel v-prose"><?php the_content(); ?></div>
			<?php the_tags( '<p class="flex flex-wrap gap-2 font-label text-label-md">', ' ', '</p>' ); ?>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="font-label text-label-sm text-light-on-surface-variant">' . esc_html__( 'Previous', 'vela' ) . '</span><span class="block font-headline text-title-lg">%title</span>',
					'next_text' => '<span class="font-label text-label-sm text-light-on-surface-variant">' . esc_html__( 'Next', 'vela' ) . '</span><span class="block font-headline text-title-lg">%title</span>',
					'class'     => 'v-post-nav',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
endwhile;
get_footer();
