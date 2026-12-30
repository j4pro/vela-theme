<?php
/**
 * Storefront home.
 *
 * Shows the modular home when the front page is the static page set by Vela Store Setup
 * (or no static page is set); a regular page with its own content renders it below.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

if ( 'posts' === get_option( 'show_on_front' ) && ! class_exists( 'WooCommerce' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();
?>
<div class="<?php echo esc_attr( vela_container() ); ?> py-gutter-lg lg:py-gutter-xl flex flex-col gap-10 lg:gap-section">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/trust' );
	if ( class_exists( 'WooCommerce' ) ) {
		get_template_part( 'template-parts/home/categories' );
		get_template_part( 'template-parts/home/deals' );
		get_template_part( 'template-parts/home/trending' );
	}
	get_template_part( 'template-parts/home/promos' );
	if ( class_exists( 'WooCommerce' ) ) {
		get_template_part( 'template-parts/home/reviews' );
	}
	get_template_part( 'template-parts/home/faq' );

	// Any blocks/content added to the home page in the editor render after the modules.
	if ( 'page' === get_option( 'show_on_front' ) ) {
		while ( have_posts() ) {
			the_post();
			if ( '' !== trim( (string) get_the_content() ) ) {
				echo '<section class="v-panel v-prose">';
				the_content();
				echo '</section>';
			}
		}
	}
	?>
</div>
<?php
get_footer();
