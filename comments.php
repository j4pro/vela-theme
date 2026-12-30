<?php
/**
 * Comments (blog posts / pages).
 *
 * @package Vela
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="v-panel flex flex-col gap-5" aria-label="<?php esc_attr_e( 'Comments', 'vela' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="font-headline text-title-lg">
			<?php
			/* translators: %s count */
			printf( esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'vela' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="flex flex-col gap-4 v-comments">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'class_submit'       => 'v-btn v-btn--primary',
			'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title font-headline text-title-lg">',
			'title_reply_after'  => '</h2>',
		)
	);
	?>
</section>
