<?php
/**
 * Архивы: рубрики, метки, авторы, даты.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing">
	<header class="listing__head">
		<p class="listing__kicker">
			<?php
			if ( is_category() ) {
				esc_html_e( 'Рубрика', 'gamedevua' );
			} elseif ( is_tag() ) {
				esc_html_e( 'Метка', 'gamedevua' );
			} elseif ( is_author() ) {
				esc_html_e( 'Автор', 'gamedevua' );
			} else {
				esc_html_e( 'Архив', 'gamedevua' );
			}
			?>
		</p>
		<h1 class="listing__title"><?php echo gamedevua_safe_title( gamedevua_archive_title() ); // Уже экранировано. ?></h1>
		<?php
		$gamedevua_desc = is_author()
			? wpautop( esc_html( (string) get_the_author_meta( 'description', (int) get_query_var( 'author' ) ) ) )
			: get_the_archive_description();
		if ( $gamedevua_desc ) :
			?>
			<div class="listing__desc"><?php echo wp_kses_post( $gamedevua_desc ); ?></div>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
			endwhile;
			?>
		</div>
		<?php gamedevua_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Пока нет записей.', 'gamedevua' ) ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
