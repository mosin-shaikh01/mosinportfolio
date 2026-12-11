<?php
/**
 * Comments: threaded list (mosinportfolio_comment()), pagination and the form.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$mosinportfolio_count = (int) get_comments_number();
?>
<section id="comments" class="comments" aria-labelledby="comments-title">
	<h2 class="comments__title" id="comments-title">
		<?php
		if ( $mosinportfolio_count ) {
			/* translators: %s: number of comments. */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', $mosinportfolio_count, 'mosinportfolio' ), number_format_i18n( $mosinportfolio_count ) ) );
		} else {
			esc_html_e( 'Join the conversation', 'mosinportfolio' );
		}
		?>
	</h2>

	<?php if ( have_comments() ) : ?>
		<ol class="comment-list list-reset">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'callback'    => 'mosinportfolio_comment',
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => __( 'Older comments', 'mosinportfolio' ),
				'next_text' => __( 'Newer comments', 'mosinportfolio' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && $mosinportfolio_count ) : ?>
		<p class="comments__closed text-muted"><?php esc_html_e( 'Comments are closed.', 'mosinportfolio' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_container'    => 'comment-respond',
			'title_reply'        => $mosinportfolio_count ? __( 'Leave a reply', 'mosinportfolio' ) : __( 'Be the first to comment', 'mosinportfolio' ),
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after'  => '</h3>',
			'label_submit'       => __( 'Post comment', 'mosinportfolio' ),
			'class_submit'       => 'btn btn--primary',
		)
	);
	?>
</section>
