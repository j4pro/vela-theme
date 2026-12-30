<?php
/**
 * FAQ accordion (native <details>; FAQPage JSON-LD is emitted in inc/seo.php).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$items = vela_faq_items();
if ( ! $items ) {
	return;
}
?>
<section id="faq" aria-labelledby="faq-heading" class="rounded-lg bg-light-surface-container-lowest p-5 sm:p-gutter-xl flex flex-col gap-gutter-lg vela-section-surface scroll-mt-24">
	<?php vela_section_heading( 'faq-heading', vela_text( 'home_faq_title' ), vela_text( 'home_faq_subtitle' ) ); ?>
	<div class="flex flex-col gap-3">
		<?php foreach ( $items as $n => $item ) : ?>
			<details class="group rounded-md bg-light-surface-container-low p-4" <?php echo 0 === $n ? 'open' : ''; ?>>
				<summary class="font-label text-label-lg text-light-on-surface cursor-pointer flex items-center justify-between gap-4 list-none rounded v-focus">
					<span><?php echo esc_html( $item['q'] ); ?></span>
					<?php vela_icon( 'expand_more', 20, 'text-light-primary shrink-0 transition-transform duration-state-change group-open:rotate-180' ); ?>
				</summary>
				<p class="mt-2 font-body text-body-md text-light-on-surface-variant"><?php echo esc_html( $item['a'] ); ?></p>
			</details>
		<?php endforeach; ?>
	</div>
</section>
