<?php
/**
 * Комментарии. Подписи формы заданы на языке сайта, без опоры на локаль админки.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments wrap wrap--text">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments__title">
			<?php
			/* translators: %d: число комментариев. */
			echo esc_html( sprintf( __( 'Комментарии: %d', 'musicworldua' ), (int) get_comments_number() ) );
			?>
		</h2>
		<ol class="comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
					'reply_text'  => __( 'Ответить', 'musicworldua' ),
				)
			);
			?>
		</ol>
		<?php
		the_comments_navigation(
			array(
				'prev_text' => __( '← Ранее', 'musicworldua' ),
				'next_text' => __( 'Новее →', 'musicworldua' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="comments__closed"><?php esc_html_e( 'Комментарии закрыты.', 'musicworldua' ); ?></p>
	<?php endif; ?>

	<?php
	$musicworldua_req = get_option( 'require_name_email' ) ? ' required' : '';
	comment_form(
		array(
			'title_reply'          => __( 'Оставить комментарий', 'musicworldua' ),
			/* translators: %s: имя автора комментария. */
			'title_reply_to'       => __( 'Ответ для %s', 'musicworldua' ),
			'cancel_reply_link'    => __( 'Отменить ответ', 'musicworldua' ),
			'label_submit'         => __( 'Отправить', 'musicworldua' ),
			'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'Почта не публикуется.', 'musicworldua' ) . '</p>',
			'logged_in_as'         => '',
			'comment_field'        => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Комментарий', 'musicworldua' ) . '</label><textarea id="comment" name="comment" rows="6" maxlength="65525" required></textarea></p>',
			'fields'               => array(
				'author'  => '<p class="comment-form-author"><label for="author">' . esc_html__( 'Имя', 'musicworldua' ) . '</label><input id="author" name="author" type="text" autocomplete="name" maxlength="245"' . $musicworldua_req . '></p>',
				'email'   => '<p class="comment-form-email"><label for="email">' . esc_html__( 'Почта', 'musicworldua' ) . '</label><input id="email" name="email" type="email" autocomplete="email" maxlength="100"' . $musicworldua_req . '></p>',
				'url'     => '',
				'cookies' => '',
			),
		)
	);
	?>
</section>
