<?php
/**
 * Комментарии. Подписи формы заданы на языке сайта, без опоры на локаль админки.
 *
 * @package gamedevua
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
			echo esc_html( sprintf( __( 'Комментарии: %d', 'gamedevua' ), (int) get_comments_number() ) );
			?>
		</h2>
		<ol class="comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
					'reply_text'  => __( 'Ответить', 'gamedevua' ),
				)
			);
			?>
		</ol>
		<?php
		the_comments_navigation(
			array(
				'prev_text' => __( '← Ранее', 'gamedevua' ),
				'next_text' => __( 'Новее →', 'gamedevua' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="comments__closed"><?php esc_html_e( 'Комментарии закрыты.', 'gamedevua' ); ?></p>
	<?php endif; ?>

	<?php
	$gamedevua_req = get_option( 'require_name_email' ) ? ' required' : '';
	comment_form(
		array(
			'title_reply'          => __( 'Оставить комментарий', 'gamedevua' ),
			/* translators: %s: имя автора комментария. */
			'title_reply_to'       => __( 'Ответ для %s', 'gamedevua' ),
			'cancel_reply_link'    => __( 'Отменить ответ', 'gamedevua' ),
			'label_submit'         => __( 'Отправить', 'gamedevua' ),
			'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'Почта не публикуется.', 'gamedevua' ) . '</p>',
			'logged_in_as'         => '',
			'comment_field'        => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Комментарий', 'gamedevua' ) . '</label><textarea id="comment" name="comment" rows="6" maxlength="65525" required></textarea></p>',
			'fields'               => array(
				'author'  => '<p class="comment-form-author"><label for="author">' . esc_html__( 'Имя', 'gamedevua' ) . '</label><input id="author" name="author" type="text" autocomplete="name" maxlength="245"' . $gamedevua_req . '></p>',
				'email'   => '<p class="comment-form-email"><label for="email">' . esc_html__( 'Почта', 'gamedevua' ) . '</label><input id="email" name="email" type="email" autocomplete="email" maxlength="100"' . $gamedevua_req . '></p>',
				'url'     => '',
				'cookies' => '',
			),
		)
	);
	?>
</section>
