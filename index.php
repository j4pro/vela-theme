<?php
/**
 * Fallback: blog index, archives and search.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="<?php echo esc_attr( vela_container() ); ?> py-gutter-lg lg:py-section flex flex-col gap-gutter-xl">
	<header class="flex flex-col gap-2">
		<h1 class="font-display text-headline-lg-mobile sm:text-headline-lg">
			<?php
			if ( is_search() ) {
				/* translators: %s query */
				printf( esc_html__( 'Search results for “%s”', 'vela' ), esc_html( get_search_query() ) );
			} elseif ( is_archive() ) {
				echo wp_kses_post( get_the_archive_title() );
			} elseif ( is_home() && ! is_front_page() ) {
				single_post_title();
			} else {
				esc_html_e( 'Journal', 'vela' );
			}
			?>
		</h1>
		<?php if ( is_archive() && get_the_archive_description() ) : ?>
			<div class="font-body text-body-lg text-light-on-surface-variant max-w-2xl"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg" role="list">
			<?php
			$vela_i = 0;
			while ( have_posts() ) :
				the_post();
				?>
				<li>
					<article <?php post_class( 'relative h-full rounded-md bg-light-surface-container-lowest vela-card-shadow overflow-hidden flex flex-col group' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="aspect-[16/10] overflow-hidden bg-light-surface-container-low"><?php the_post_thumbnail( 'vela-tile', array( 'class' => 'w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]', 'alt' => '', 'data-vela-lcp' => 0 === $vela_i ? 1 : '' ) ); ?></div>
						<?php endif; ?>
						<div class="p-5 flex flex-col gap-2 flex-1">
							<p class="font-label text-label-md text-light-on-surface-variant"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
							<h2 class="font-headline text-title-lg"><a href="<?php the_permalink(); ?>" class="hover:text-light-primary after:absolute after:inset-0 rounded v-focus"><?php the_title(); ?></a></h2>
							<p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						</div>
					</article>
				</li>
				<?php
				++$vela_i;
			endwhile;
			?>
		</ul>
		<?php vela_pagination(); ?>
	<?php else : ?>
		<div class="v-panel flex flex-col items-start gap-4">
			<p class="font-body text-body-lg"><?php esc_html_e( 'Nothing found. Try another search.', 'vela' ); ?></p>
			<?php get_template_part( 'template-parts/header/search', null, array( 'id' => 'empty-search', 'class' => 'flex w-full max-w-md' ) ); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
