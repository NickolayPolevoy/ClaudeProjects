<?php
/**
 * Отдельная запись.
 *
 * @package gamedevua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$gamedevua_cat = gamedevua_primary_category();
	?>
	<article <?php post_class( 'entry' ); ?>>
		<header class="entry__header wrap wrap--text">
			<p class="meta"><?php gamedevua_category_label(); ?><?php gamedevua_posted_on(); ?>
				<span class="meta__item">
					<?php
					/* translators: %d: минуты чтения. */
					echo esc_html( sprintf( __( '%d мин чтения', 'gamedevua' ), gamedevua_reading_time() ) );
					?>
				</span>
			</p>
			<h1 class="entry__title"><?php echo gamedevua_post_title(); // Уже экранировано. ?></h1>
			<p class="byline">
				<?php esc_html_e( 'Автор:', 'gamedevua' ); ?>
				<a href="<?php echo esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ); ?>" rel="author"><?php echo esc_html( get_the_author() ); ?></a>
			</p>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="entry__media wrap wrap--wide">
				<?php
				the_post_thumbnail(
					'gamedevua-hero',
					array(
						'loading'       => false,
						'fetchpriority' => 'high',
						'alt'           => wp_strip_all_tags( get_the_title() ),
						'sizes'         => '(max-width: 1040px) 100vw, 1000px',
					)
				);
				?>
			</figure>
		<?php endif; ?>

		<div class="entry__content wrap wrap--text">
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<nav class="page-links-nav" aria-label="' . esc_attr__( 'Части записи', 'gamedevua' ) . '">',
					'after'  => '</nav>',
				)
			);
			?>
		</div>

		<?php
		$gamedevua_bio = (string) get_the_author_meta( 'description' );
		if ( '' !== trim( $gamedevua_bio ) ) :
			?>
			<aside class="author-box wrap wrap--text" aria-label="<?php esc_attr_e( 'Об авторе', 'gamedevua' ); ?>">
				<p class="author-box__name">
					<a href="<?php echo esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ); ?>"><?php echo gamedevua_safe_title( get_the_author() ); // Уже экранировано. ?></a>
				</p>
				<p class="author-box__bio"><?php echo esc_html( $gamedevua_bio ); ?></p>
			</aside>
		<?php endif; ?>

		<?php
		$gamedevua_tags = get_the_tags();
		if ( $gamedevua_tags ) :
			?>
			<footer class="entry__footer wrap wrap--text">
				<ul class="tags" aria-label="<?php esc_attr_e( 'Метки', 'gamedevua' ); ?>">
					<?php foreach ( $gamedevua_tags as $gamedevua_tag ) : ?>
						<li><a href="<?php echo esc_url( get_tag_link( $gamedevua_tag ) ); ?>">#<?php echo esc_html( $gamedevua_tag->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</footer>
		<?php endif; ?>
	</article>

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}

	if ( $gamedevua_cat ) :
		$gamedevua_related = new WP_Query(
			array(
				'post_type'           => 'post',
				'cat'                 => (int) $gamedevua_cat->term_id,
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $gamedevua_related->have_posts() ) :
			?>
			<section class="wrap section section--related" aria-labelledby="related-title">
				<header class="section__head">
					<h2 class="section__title" id="related-title"><?php esc_html_e( 'Ещё в рубрике', 'gamedevua' ); ?> <?php echo gamedevua_safe_title( $gamedevua_cat->name ); // Уже экранировано. ?></h2>
					<a class="section__more" href="<?php echo esc_url( get_category_link( $gamedevua_cat ) ); ?>"><?php esc_html_e( 'Все материалы', 'gamedevua' ); ?> →</a>
				</header>
				<div class="grid">
					<?php
					while ( $gamedevua_related->have_posts() ) :
						$gamedevua_related->the_post();
						get_template_part( 'template-parts/card', null, array( 'heading' => 'h3' ) );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
			<?php
		endif;
	endif;
endwhile;

get_footer();
