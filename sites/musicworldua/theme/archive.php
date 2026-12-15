<?php
/**
 * Архивы: рубрики, метки, авторы, даты.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing">
	<header class="listing__head">
		<?php if ( is_author() ) : ?>
			<span class="avatar avatar--big" aria-hidden="true"><?php echo esc_html( musicworldua_initial( musicworldua_archive_title() ) ); ?></span>
		<?php endif; ?>
		<div>
			<p class="listing__kicker">
				<?php
				if ( is_category() ) {
					esc_html_e( 'Рубрика', 'musicworldua' );
				} elseif ( is_tag() ) {
					esc_html_e( 'Метка', 'musicworldua' );
				} elseif ( is_author() ) {
					esc_html_e( 'Автор', 'musicworldua' );
				} else {
					esc_html_e( 'Архив', 'musicworldua' );
				}
				?>
			</p>
			<h1 class="listing__title"><?php echo musicworldua_safe_title( musicworldua_archive_title() ); // Уже экранировано. ?></h1>
			<?php
			$musicworldua_desc = is_author()
				? wpautop( esc_html( (string) get_the_author_meta( 'description', (int) get_query_var( 'author' ) ) ) )
				: get_the_archive_description();
			if ( trim( wp_strip_all_tags( (string) $musicworldua_desc ) ) ) :
				?>
				<div class="listing__desc"><?php echo wp_kses_post( $musicworldua_desc ); ?></div>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="row">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
			endwhile;
			?>
		</div>
		<?php musicworldua_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'В этой рубрике пока нет статей. Скоро здесь появятся первые материалы.', 'musicworldua' ) ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
