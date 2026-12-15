<?php
/**
 * Результати пошуку: записи — картками, сторінки — плашками.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="wrap listing">
	<header class="listing__head">
		<div>
			<p class="kicker"><?php esc_html_e( 'Пошук', 'hardwareua' ); ?></p>
			<h1 class="listing__title">
				<?php
				/* translators: %s: пошуковий запит. */
				echo hardwareua_safe_title( sprintf( __( 'Результати: «%s»', 'hardwareua' ), get_search_query( false ) ) ); // Екрановано всередині.
				?>
			</h1>
			<div class="listing__search"><?php get_search_form(); ?></div>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="grid-2">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( 'post' === get_post_type() ) {
					get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
				} else {
					get_template_part(
						'template-parts/card',
						'page',
						array(
							'title' => get_the_title(),
							'url'   => get_permalink(),
							'post'  => get_post(),
						)
					);
				}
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
				'message' => __( 'Нічого не знайшлося. Спробуйте інше слово або загляньте в рубрики.', 'hardwareua' ),
				'rubrics' => true,
			)
		);
		?>
	<?php endif; ?>
</div>
<?php
get_footer();
