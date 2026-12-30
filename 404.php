<?php
/**
 * Not found.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="<?php echo esc_attr( vela_container() ); ?> py-section">
	<section class="max-w-[640px] mx-auto v-panel flex flex-col items-center text-center gap-4 py-12" aria-labelledby="vela-404-title">
		<p class="font-mono text-mono-sm text-light-primary">404</p>
		<h1 id="vela-404-title" class="font-display text-headline-lg-mobile sm:text-headline-lg"><?php esc_html_e( 'We couldn’t find that page', 'vela' ); ?></h1>
		<p class="font-body text-body-md text-light-on-surface-variant"><?php esc_html_e( 'The link may be broken or the product may have moved. Try searching the catalog instead.', 'vela' ); ?></p>
		<?php get_template_part( 'template-parts/header/search', null, array( 'id' => 'notfound-search', 'class' => 'flex w-full max-w-md' ) ); ?>
		<a class="v-btn v-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Store', 'vela' ); ?></a>
	</section>
</div>
<?php
get_footer();
