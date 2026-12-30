<?php
/**
 * Opens the split-screen auth layout (left: form column). Closed in footer.php.
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen bg-light-surface-container-lowest">
	<div class="flex flex-col min-h-screen px-5 sm:px-10 lg:px-16 py-6">
		<header class="flex items-center justify-between gap-4">
			<?php vela_logo( false ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-on-surface-variant hover:text-light-primary rounded v-focus">
				<?php vela_icon( 'arrow_back', 16 ); ?><?php esc_html_e( 'Back to Store', 'vela' ); ?>
			</a>
		</header>
		<main id="main" class="flex-1 flex items-center justify-center py-10" tabindex="-1">
			<div class="w-full max-w-[400px]">
