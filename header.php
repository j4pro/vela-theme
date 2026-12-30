<?php
/**
 * Site header. Three layouts: default storefront, focused (checkout) and auth (sign in).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;
$vela_layout = vela_layout();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'text-light-on-surface antialiased' ); ?>>
<?php wp_body_open(); ?>
<a class="v-skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'vela' ); ?></a>
<div class="min-h-screen flex flex-col">
<?php
if ( 'auth' === $vela_layout ) {
	get_template_part( 'template-parts/header/auth-open' );
	return;
}
if ( 'focused' === $vela_layout ) {
	get_template_part( 'template-parts/header/focused' );
} else {
	get_template_part( 'template-parts/header/announcement' );
	get_template_part( 'template-parts/header/site-header' );
}
?>
<main id="main" class="flex-1" tabindex="-1">
