<?php
/**
 * Single product page.
 *
 * @package Vela
 * @version 1.6.4
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<div class="<?php echo esc_attr( vela_container() ); ?> py-gutter-lg lg:py-gutter-xl">
	<?php
	do_action( 'woocommerce_before_main_content' );
	while ( have_posts() ) {
		the_post();
		wc_get_template_part( 'content', 'single-product' );
	}
	do_action( 'woocommerce_after_main_content' );
	?>
</div>
<?php
get_footer( 'shop' );
