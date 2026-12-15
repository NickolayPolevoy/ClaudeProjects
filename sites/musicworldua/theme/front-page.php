<?php
/**
 * Главная: H1 с названием и описанием, мозаика свежих материалов и секции из меню
 * «Секции главной» (или из непустых рубрик). Без записей — рубрики с описаниями и ссылки на страницы.
 * Если в настройках чтения выбрана статическая главная, выводится эта страница.
 *
 * @package musicworldua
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

$musicworldua_fresh = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
$musicworldua_shown = wp_list_pluck( $musicworldua_fresh->posts, 'ID' );
?>
<div class="home">
	<header class="wrap intro">
		<h1 class="intro__title">
			<span class="intro__site"><?php echo musicworldua_safe_title( get_bloginfo( 'name' ) ); // Уже экранировано. ?></span>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<span class="intro__tag"><?php echo musicworldua_safe_title( get_bloginfo( 'description' ) ); // Уже экранировано. ?></span>
			<?php endif; ?>
		</h1>
	</header>

	<?php if ( $musicworldua_fresh->have_posts() ) : ?>
		<section class="wrap mosaic" aria-label="<?php esc_attr_e( 'Свежие материалы', 'musicworldua' ); ?>">
			<?php
			while ( $musicworldua_fresh->have_posts() ) :
				$musicworldua_fresh->the_post();
				if ( 0 === $musicworldua_fresh->current_post ) {
					get_template_part( 'template-parts/card', 'lead' );
				} else {
					get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
				}
			endwhile;
			wp_reset_postdata();
			?>
		</section>
	<?php else : ?>
		<section class="wrap home-empty" aria-labelledby="home-empty-title">
			<h2 class="home-empty__title" id="home-empty-title"><?php esc_html_e( 'Скоро здесь появятся первые статьи', 'musicworldua' ); ?></h2>
			<?php
			$musicworldua_cats = get_categories(
				array(
					'hide_empty' => false,
					'exclude'    => array( (int) get_option( 'default_category' ) ),
				)
			);
			if ( $musicworldua_cats ) :
				?>
				<ul class="rubrics">
					<?php foreach ( $musicworldua_cats as $musicworldua_cat ) : ?>
						<li class="rubric">
							<a class="chip <?php echo esc_attr( musicworldua_chip_class( $musicworldua_cat ) ); ?>" href="<?php echo esc_url( get_category_link( $musicworldua_cat ) ); ?>"><?php echo musicworldua_safe_title( $musicworldua_cat->name ); // Уже экранировано. ?></a>
							<?php if ( $musicworldua_cat->description ) : ?>
								<p><?php echo esc_html( wp_strip_all_tags( $musicworldua_cat->description ) ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php musicworldua_page_links(); ?>
		</section>
	<?php endif; ?>

	<?php
	$musicworldua_sections = $musicworldua_shown ? musicworldua_home_sections() : array();
	$musicworldua_number   = 0;

	foreach ( $musicworldua_sections as $musicworldua_section ) :
		if ( 'category' !== $musicworldua_section['type'] ) {
			echo '<section class="wrap home__page">';
			get_template_part( 'template-parts/card', 'page', $musicworldua_section );
			echo '</section>';
			continue;
		}

		$musicworldua_args  = array(
			'post_type'           => 'post',
			'cat'                 => (int) $musicworldua_section['term']->term_id,
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);
		$musicworldua_query = new WP_Query( $musicworldua_args + array( 'post__not_in' => $musicworldua_shown ) );
		// Без материалов мозаики в рубрике меньше трёх записей — лучше повторить их, чем оставить дыру в ряду.
		if ( $musicworldua_query->post_count < 3 ) {
			$musicworldua_query = new WP_Query( $musicworldua_args );
		}
		if ( ! $musicworldua_query->have_posts() ) {
			continue;
		}
		++$musicworldua_number;
		$musicworldua_heading_id = 'section-' . (int) $musicworldua_section['term']->term_id;
		$musicworldua_desc       = wp_strip_all_tags( (string) $musicworldua_section['term']->description );
		?>
		<section class="wrap section" aria-labelledby="<?php echo esc_attr( $musicworldua_heading_id ); ?>">
			<?php musicworldua_wave(); ?>
			<header class="section__head">
				<span class="chip <?php echo esc_attr( musicworldua_chip_class( $musicworldua_section['term'] ) ); ?>" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $musicworldua_number ) ); ?></span>
				<h2 class="section__title" id="<?php echo esc_attr( $musicworldua_heading_id ); ?>"><?php echo musicworldua_safe_title( $musicworldua_section['title'] ); // Уже экранировано. ?></h2>
				<?php if ( '' !== $musicworldua_desc ) : ?>
					<p class="section__desc"><?php echo esc_html( $musicworldua_desc ); ?></p>
				<?php endif; ?>
				<a class="section__more" href="<?php echo esc_url( $musicworldua_section['url'] ); ?>"><?php esc_html_e( 'Все', 'musicworldua' ); ?><span class="screen-reader-text"> <?php esc_html_e( 'материалы рубрики', 'musicworldua' ); ?> <?php echo esc_html( $musicworldua_section['title'] ); ?></span> →</a>
			</header>
			<div class="row">
				<?php
				while ( $musicworldua_query->have_posts() ) :
					$musicworldua_query->the_post();
					get_template_part( 'template-parts/card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
		<?php
	endforeach;
	?>
</div>
<?php
get_footer();
