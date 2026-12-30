<?php
/**
 * Real, approved 4–5★ product reviews (hidden when there are none).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

$reviews = get_comments(
	array(
		'post_type'  => 'product',
		'status'     => 'approve',
		'type'       => 'review',
		'number'     => 3,
		'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'     => 'rating',
				'value'   => 4,
				'compare' => '>=',
				'type'    => 'NUMERIC',
			),
		),
	)
);
if ( ! $reviews ) {
	return;
}
global $wpdb;
$summary = get_transient( 'vela_review_summary' );
if ( false === $summary ) {
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$row     = $wpdb->get_row( "SELECT AVG(m.meta_value) avg_rating, COUNT(*) total FROM {$wpdb->comments} c INNER JOIN {$wpdb->commentmeta} m ON m.comment_id = c.comment_ID AND m.meta_key = 'rating' WHERE c.comment_approved = '1' AND c.comment_type = 'review'" );
	$summary = array(
		'avg'   => $row ? (float) $row->avg_rating : 0,
		'total' => $row ? (int) $row->total : 0,
	);
	set_transient( 'vela_review_summary', $summary, HOUR_IN_SECONDS );
}
?>
<section aria-labelledby="reviews-heading" class="flex flex-col gap-gutter-lg">
	<div class="flex flex-wrap items-end justify-between gap-2">
		<h2 id="reviews-heading" class="font-headline text-headline-md text-light-on-surface"><?php echo esc_html( vela_text( 'home_reviews_title' ) ); ?></h2>
		<?php if ( $summary['total'] ) : ?>
			<p class="font-label text-label-md text-light-on-surface-variant tabular-nums">
				<?php
				/* translators: 1: average 2: count */
				printf( esc_html( _n( '%1$s / 5 average across %2$s review', '%1$s / 5 average across %2$s reviews', $summary['total'], 'vela' ) ), esc_html( number_format_i18n( $summary['avg'], 1 ) ), esc_html( number_format_i18n( $summary['total'] ) ) );
				?>
			</p>
		<?php endif; ?>
	</div>
	<ul class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg" role="list">
		<?php foreach ( $reviews as $review ) : ?>
			<?php
			$rating   = (int) get_comment_meta( $review->comment_ID, 'rating', true );
			$verified = (bool) get_comment_meta( $review->comment_ID, 'verified', true );
			$product  = wc_get_product( $review->comment_post_ID );
			?>
			<li>
				<figure class="h-full rounded-md bg-light-surface-container-lowest p-5 flex flex-col gap-3 vela-card-shadow">
					<?php echo vela_get_stars( $rating, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<blockquote class="font-body text-body-md text-light-on-surface text-pretty">“<?php echo esc_html( wp_trim_words( wp_strip_all_tags( $review->comment_content ), 32 ) ); ?>”</blockquote>
					<figcaption class="mt-auto font-label text-label-md text-light-on-surface-variant">
						<?php echo esc_html( $review->comment_author ); ?>
						<?php if ( $verified ) : ?> · <?php esc_html_e( 'Verified Buyer', 'vela' ); ?><?php endif; ?>
						<?php if ( $product ) : ?>
							· <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="text-light-primary hover:underline rounded v-focus"><?php echo esc_html( $product->get_name() ); ?></a>
						<?php endif; ?>
					</figcaption>
				</figure>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
