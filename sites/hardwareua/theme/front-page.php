<?php
/**
 * Головна: H1-маніфест (назва + опис сайту), далі ряди секцій з меню «Секції головної»
 * (або з непорожніх рубрик): рубрики парами — велика колонка карток і вузький список, ряди дзеркально;
 * пункт-сторінка — плашка-посилання. Унизу — блок «Рубрики».
 * Без записів — оформлений порожній стан: рубрики з описами і сторінки проєкту.
 * Якщо в налаштуваннях читання вибрана статична головна, виводиться ця сторінка.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( 'page' === get_option( 'show_on_front' ) && is_page() ) :
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content', 'page' );
	endwhile;
	get_footer();
	return;
endif;

$hardwareua_total    = (int) wp_count_posts( 'post' )->publish;
$hardwareua_sections = hardwareua_home_sections();
$hardwareua_rubrics  = hardwareua_rubrics();
$hardwareua_tagline  = hardwareua_tagline_inline();
?>
<div class="home">
	<header class="wrap hero">
		<h1 class="hero__title">
			<span class="hero__site"><?php echo hardwareua_safe_title( get_bloginfo( 'name' ) ); // Екрановано всередині. ?></span><?php if ( '' !== $hardwareua_tagline ) : ?> — <?php echo hardwareua_safe_title( $hardwareua_tagline ); // Екрановано всередині. ?><?php endif; ?>
		</h1>
		<p class="hero__sub">
			<?php
			if ( $hardwareua_total > 0 ) {
				$hardwareua_n = count( $hardwareua_rubrics );
				echo esc_html(
					sprintf(
						/* translators: 1: «12 матеріалів», 2: число рубрик, 3: «рубриці» або «рубриках». */
						__( '%1$s у %2$d %3$s. Пояснюємо, як працюють технології і що з цим робити.', 'hardwareua' ),
						hardwareua_count_label( $hardwareua_total ),
						$hardwareua_n,
						1 === $hardwareua_n % 10 && 11 !== $hardwareua_n % 100 ? __( 'рубриці', 'hardwareua' ) : __( 'рубриках', 'hardwareua' )
					)
				);
			} else {
				esc_html_e( 'Сайт щойно запустився: перші матеріали вже готуються. Поки що — знайомтеся з рубриками і з тим, як ми працюємо.', 'hardwareua' );
			}
			?>
		</p>
	</header>

	<?php if ( 0 === $hardwareua_total ) : ?>

		<?php
		get_template_part(
			'template-parts/rubrics',
			null,
			array(
				'title' => __( 'Про що ми писатимемо', 'hardwareua' ),
				'note'  => __( 'Скоро тут з’являться перші статті. Ось рубрики, у яких вони виходитимуть.', 'hardwareua' ),
			)
		);

		$hardwareua_pages = array_values(
			array_filter(
				$hardwareua_sections,
				static function ( array $section ): bool {
					return 'category' !== $section['type'];
				}
			)
		);
		?>
		<section class="wrap home-pages" aria-labelledby="home-pages-title">
			<header class="section-head">
				<h2 class="section-head__title" id="home-pages-title"><?php esc_html_e( 'Знайомтеся з редакцією', 'hardwareua' ); ?></h2>
			</header>
			<?php if ( $hardwareua_pages ) : ?>
				<div class="home-pages__list">
					<?php
					foreach ( $hardwareua_pages as $hardwareua_page ) {
						get_template_part( 'template-parts/card', 'page', $hardwareua_page + array( 'heading' => 'h3' ) );
					}
					?>
				</div>
			<?php endif; ?>
			<?php
			hardwareua_page_links(
				array_filter(
					array_map(
						static function ( array $section ): int {
							return $section['post'] instanceof WP_Post ? (int) $section['post']->ID : 0;
						},
						$hardwareua_pages
					)
				)
			);
			?>
		</section>

	<?php else : ?>

		<?php
		$hardwareua_buffer = array();
		$hardwareua_row    = 0;
		$hardwareua_eager  = true;

		/*
		 * Виводить накопичені секції: дві — рядом «широка + вузька» (непарні ряди дзеркально),
		 * одна — рядом карток на всю ширину.
		 */
		$hardwareua_flush = static function () use ( &$hardwareua_buffer, &$hardwareua_row, &$hardwareua_eager ): void {
			if ( ! $hardwareua_buffer ) {
				return;
			}
			if ( 1 === count( $hardwareua_buffer ) ) {
				echo '<div class="wrap home-row">';
				get_template_part( 'template-parts/section', null, $hardwareua_buffer[0] + array( 'variant' => 'solo', 'eager' => $hardwareua_eager ) );
				echo '</div>';
			} else {
				$flip = 1 === $hardwareua_row % 2;
				printf( '<div class="wrap home-row duo%s">', $flip ? ' duo--flip' : '' );
				get_template_part( 'template-parts/section', null, $hardwareua_buffer[0] + array( 'variant' => $flip ? 'narrow' : 'wide', 'eager' => $hardwareua_eager && ! $flip ) );
				get_template_part( 'template-parts/section', null, $hardwareua_buffer[1] + array( 'variant' => $flip ? 'wide' : 'narrow', 'eager' => false ) );
				echo '</div>';
			}
			++$hardwareua_row;
			$hardwareua_eager  = false;
			$hardwareua_buffer = array();
		};

		foreach ( $hardwareua_sections as $hardwareua_section ) {
			if ( 'category' !== $hardwareua_section['type'] ) {
				$hardwareua_flush();
				echo '<div class="wrap home-row home-row--page">';
				get_template_part( 'template-parts/card', 'page', $hardwareua_section );
				echo '</div>';
				continue;
			}
			$hardwareua_posts = get_posts(
				array(
					'post_type'           => 'post',
					'cat'                 => (int) $hardwareua_section['term']->term_id,
					'posts_per_page'      => 6,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);
			if ( ! $hardwareua_posts ) {
				continue;
			}
			$hardwareua_buffer[] = array(
				'section' => $hardwareua_section,
				'posts'   => $hardwareua_posts,
			);
			if ( 2 === count( $hardwareua_buffer ) ) {
				$hardwareua_flush();
			}
		}
		$hardwareua_flush();

		get_template_part( 'template-parts/rubrics', null, array( 'title' => __( 'Усі рубрики', 'hardwareua' ) ) );
		?>

	<?php endif; ?>
</div>
<?php
get_footer();
