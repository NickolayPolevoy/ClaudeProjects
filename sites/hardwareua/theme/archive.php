<?php
/**
 * Архіви: рубрики, мітки, автори, дати. Картки двома колонками.
 * Порожня рубрика — опис + порожній стан (noindex ставить inc/seo.php).
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_category() ) {
	$hardwareua_kicker = __( 'Рубрика', 'hardwareua' );
} elseif ( is_tag() ) {
	$hardwareua_kicker = __( 'Мітка', 'hardwareua' );
} elseif ( is_author() ) {
	$hardwareua_kicker = __( 'Автор', 'hardwareua' );
} else {
	$hardwareua_kicker = __( 'Архів', 'hardwareua' );
}
$hardwareua_desc = is_author()
	? wpautop( esc_html( (string) get_the_author_meta( 'description', (int) get_query_var( 'author' ) ) ) )
	: get_the_archive_description();
$hardwareua_count = ( is_category() || is_tag() ) ? (int) get_queried_object()->count : 0;
?>
<div class="wrap listing">
	<header class="listing__head">
		<?php if ( is_author() ) : ?>
			<span class="avatar avatar--big" aria-hidden="true"><?php echo esc_html( hardwareua_initial( hardwareua_archive_title() ) ); ?></span>
		<?php endif; ?>
		<div>
			<p class="kicker"><?php echo esc_html( $hardwareua_kicker ); ?></p>
			<h1 class="listing__title"><?php echo hardwareua_safe_title( hardwareua_archive_title() ); // Екрановано всередині. ?></h1>
			<?php if ( trim( wp_strip_all_tags( (string) $hardwareua_desc ) ) ) : ?>
				<div class="listing__desc"><?php echo wp_kses_post( $hardwareua_desc ); ?></div>
			<?php endif; ?>
			<?php if ( $hardwareua_count > 0 ) : ?>
				<p class="meta"><?php echo esc_html( hardwareua_count_label( $hardwareua_count ) ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="grid-2">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part(
					'template-parts/card',
					null,
					array(
						'heading' => 'h2',
						'lazy'    => $wp_query->current_post > 1,
					)
				);
			endwhile;
			?>
		</div>
		<?php hardwareua_pagination(); ?>
	<?php else : ?>
		<?php
		get_template_part(
			'template-parts/empty',
			null,
			array(
				'message' => is_category()
					? __( 'У цій рубриці поки немає статей. Перші матеріали вже готуються — загляньте трохи згодом.', 'hardwareua' )
					: __( 'Тут поки немає матеріалів.', 'hardwareua' ),
				'rubrics' => true,
			)
		);
		?>
	<?php endif; ?>
</div>
<?php
get_footer();
