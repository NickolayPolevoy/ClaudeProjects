<?php
/**
 * Главная: лид-материал и секции из меню «Секции главной» (или из непустых рубрик).
 * Если в настройках чтения выбрана статическая главная, выводится эта страница.
 *
 * @package gamedevua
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

// Лид — самая свежая запись с миниатюрой; если таких нет, просто самая свежая.
$gamedevua_lead_args = array(
	'post_type'           => 'post',
	'posts_per_page'      => 1,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
$gamedevua_lead      = new WP_Query( $gamedevua_lead_args + array( 'meta_key' => '_thumbnail_id' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( ! $gamedevua_lead->have_posts() ) {
	$gamedevua_lead = new WP_Query( $gamedevua_lead_args );
}
$gamedevua_lead_id = 0;
?>
<div class="home">
	<?php if ( $gamedevua_lead->have_posts() ) : ?>
		<section class="wrap home__lead" aria-label="<?php esc_attr_e( 'Главный материал', 'gamedevua' ); ?>">
			<?php
			while ( $gamedevua_lead->have_posts() ) :
				$gamedevua_lead->the_post();
				$gamedevua_lead_id = get_the_ID();
				get_template_part( 'template-parts/card', 'lead' );
			endwhile;
			wp_reset_postdata();
			?>
		</section>
	<?php else : ?>
		<section class="wrap">
			<?php get_template_part( 'template-parts/empty', null, array( 'message' => __( 'Пока нет записей. Скоро здесь появятся первые материалы.', 'gamedevua' ) ) ); ?>
		</section>
	<?php endif; ?>

	<?php
	$gamedevua_sections = $gamedevua_lead_id ? gamedevua_home_sections() : array();
	$gamedevua_number   = 0;
	$gamedevua_promos   = array();

	/**
	 * Печатает накопленные подряд плашки страниц одним рядом.
	 */
	$gamedevua_flush_promos = static function () use ( &$gamedevua_promos ): void {
		if ( ! $gamedevua_promos ) {
			return;
		}
		echo '<section class="wrap home__promos" aria-label="' . esc_attr__( 'Разделы сайта', 'gamedevua' ) . '"><div class="promos">';
		foreach ( $gamedevua_promos as $gamedevua_promo ) {
			get_template_part( 'template-parts/card', 'page', $gamedevua_promo );
		}
		echo '</div></section>';
		$gamedevua_promos = array();
	};

	foreach ( $gamedevua_sections as $gamedevua_section ) :
		if ( 'category' !== $gamedevua_section['type'] ) {
			$gamedevua_promos[] = $gamedevua_section;
			continue;
		}
		$gamedevua_flush_promos();

		$gamedevua_section_args = array(
			'post_type'           => 'post',
			'cat'                 => (int) $gamedevua_section['term']->term_id,
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);
		$gamedevua_query        = new WP_Query( $gamedevua_section_args + array( 'post__not_in' => array( $gamedevua_lead_id ) ) );
		// Если без лида в рубрике меньше трёх записей, лучше повторить лид, чем оставить дыру в сетке.
		if ( $gamedevua_query->post_count < 3 ) {
			$gamedevua_query = new WP_Query( $gamedevua_section_args );
		}
		if ( ! $gamedevua_query->have_posts() ) {
			continue;
		}
		++$gamedevua_number;
		$gamedevua_heading_id = 'section-' . (int) $gamedevua_section['term']->term_id;
		?>
		<section class="wrap section" aria-labelledby="<?php echo esc_attr( $gamedevua_heading_id ); ?>">
			<header class="section__head">
				<h2 class="section__title" id="<?php echo esc_attr( $gamedevua_heading_id ); ?>">
					<span class="section__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d /', $gamedevua_number ) ); ?></span>
					<?php echo gamedevua_safe_title( $gamedevua_section['title'] ); // Уже экранировано. ?>
				</h2>
				<a class="section__more" href="<?php echo esc_url( $gamedevua_section['url'] ); ?>">
					<?php esc_html_e( 'Все материалы', 'gamedevua' ); ?><span class="screen-reader-text">: <?php echo esc_html( $gamedevua_section['title'] ); ?></span> →
				</a>
			</header>
			<div class="grid">
				<?php
				while ( $gamedevua_query->have_posts() ) :
					$gamedevua_query->the_post();
					get_template_part( 'template-parts/card', null, array( 'heading' => 'h3' ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
		<?php
	endforeach;
	$gamedevua_flush_promos();
	?>
</div>
<?php
get_footer();
