<?php
/**
 * Отдельная запись.
 *
 * @package musicworldua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$musicworldua_cat       = musicworldua_primary_category();
	$musicworldua_author_id = (int) get_the_author_meta( 'ID' );
	$musicworldua_author    = (string) get_the_author();
	?>
	<article <?php post_class( 'entry' ); ?>>
		<header class="entry__header wrap wrap--text">
			<?php musicworldua_category_label(); ?>
			<h1 class="entry__title"><?php echo musicworldua_post_title(); // Уже экранировано. ?></h1>
			<div class="byline">
				<span class="avatar" aria-hidden="true"><?php echo esc_html( musicworldua_initial( $musicworldua_author ) ); ?></span>
				<p class="meta">
					<?php esc_html_e( 'Автор:', 'musicworldua' ); ?>
					<a class="meta__author" href="<?php echo esc_url( get_author_posts_url( $musicworldua_author_id ) ); ?>" rel="author"><?php echo musicworldua_safe_title( $musicworldua_author ); // Уже экранировано. ?></a>
					<span class="meta__dot" aria-hidden="true">·</span><?php musicworldua_posted_on(); ?>
					<span class="meta__dot" aria-hidden="true">·</span>
					<?php
					/* translators: %d: минуты чтения. */
					echo esc_html( sprintf( __( '%d мин чтения', 'musicworldua' ), musicworldua_reading_time() ) );
					?>
				</p>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="entry__media wrap wrap--text">
				<?php
				the_post_thumbnail(
					'musicworldua-hero',
					array(
						'loading'       => false,
						'fetchpriority' => 'high',
						'alt'           => musicworldua_thumbnail_alt(),
						'sizes'         => '(max-width: 830px) 100vw, 780px',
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
					'before' => '<nav class="page-links-nav" aria-label="' . esc_attr__( 'Части записи', 'musicworldua' ) . '">',
					'after'  => '</nav>',
				)
			);
			?>
		</div>

		<?php
		$musicworldua_tags = get_the_tags();
		if ( $musicworldua_tags ) :
			?>
			<footer class="entry__footer wrap wrap--text">
				<ul class="tags" aria-label="<?php esc_attr_e( 'Метки', 'musicworldua' ); ?>">
					<?php foreach ( $musicworldua_tags as $musicworldua_tag ) : ?>
						<li><a href="<?php echo esc_url( get_tag_link( $musicworldua_tag ) ); ?>">#<?php echo esc_html( $musicworldua_tag->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</footer>
		<?php endif; ?>

		<?php
		$musicworldua_bio = trim( (string) get_the_author_meta( 'description' ) );
		if ( '' !== $musicworldua_bio ) :
			?>
			<aside class="about wrap wrap--text" aria-labelledby="about-title">
				<span class="avatar avatar--big" aria-hidden="true"><?php echo esc_html( musicworldua_initial( $musicworldua_author ) ); ?></span>
				<div>
					<h2 class="about__kicker" id="about-title"><?php esc_html_e( 'Об авторе', 'musicworldua' ); ?></h2>
					<p class="about__name"><?php echo musicworldua_safe_title( $musicworldua_author ); // Уже экранировано. ?></p>
					<p class="about__bio"><?php echo esc_html( $musicworldua_bio ); ?></p>
					<a class="about__more" href="<?php echo esc_url( get_author_posts_url( $musicworldua_author_id ) ); ?>"><?php esc_html_e( 'Все материалы автора', 'musicworldua' ); ?> →</a>
				</div>
			</aside>
		<?php endif; ?>
	</article>

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}

	if ( $musicworldua_cat ) :
		$musicworldua_related = new WP_Query(
			array(
				'post_type'           => 'post',
				'cat'                 => (int) $musicworldua_cat->term_id,
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $musicworldua_related->have_posts() ) :
			?>
			<section class="wrap section section--related" aria-labelledby="related-title">
				<?php musicworldua_wave(); ?>
				<header class="section__head">
					<h2 class="section__title" id="related-title"><?php esc_html_e( 'Ещё в рубрике', 'musicworldua' ); ?> «<?php echo musicworldua_safe_title( $musicworldua_cat->name ); // Уже экранировано. ?>»</h2>
					<a class="section__more" href="<?php echo esc_url( get_category_link( $musicworldua_cat ) ); ?>"><?php esc_html_e( 'Все', 'musicworldua' ); ?> →</a>
				</header>
				<div class="row">
					<?php
					while ( $musicworldua_related->have_posts() ) :
						$musicworldua_related->the_post();
						get_template_part( 'template-parts/card' );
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
