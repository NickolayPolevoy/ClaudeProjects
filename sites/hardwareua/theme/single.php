<?php
/**
 * Окремий запис: мітка рубрики над H1, лід, рядок «мітки / дати», ілюстрація, текст з буквицею,
 * «Про автора», ще три матеріали рубрики.
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$hardwareua_cat       = hardwareua_primary_category();
	$hardwareua_author_id = (int) get_the_author_meta( 'ID' );
	$hardwareua_author    = (string) get_the_author();
	$hardwareua_tags      = get_the_tags();
	$hardwareua_updated   = hardwareua_updated_on();
	?>
	<article <?php post_class( 'entry' ); ?>>
		<header class="entry__head wrap wrap--text">
			<?php if ( $hardwareua_cat ) : ?>
				<p class="kicker"><?php hardwareua_category_link( null, 'kicker__link' ); ?></p>
			<?php endif; ?>
			<h1 class="entry__title"><?php echo hardwareua_post_title(); // Екрановано всередині. ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="entry__lead"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
			<?php endif; ?>
			<div class="entry__meta">
				<div class="entry__meta-left">
					<p class="meta">
						<?php esc_html_e( 'Автор:', 'hardwareua' ); ?>
						<a class="meta__author" href="<?php echo esc_url( get_author_posts_url( $hardwareua_author_id ) ); ?>" rel="author"><?php echo hardwareua_safe_title( $hardwareua_author ); // Екрановано всередині. ?></a>
					</p>
					<?php if ( $hardwareua_tags ) : ?>
						<ul class="tags" aria-label="<?php esc_attr_e( 'Мітки', 'hardwareua' ); ?>">
							<?php foreach ( $hardwareua_tags as $hardwareua_tag ) : ?>
								<li><a href="<?php echo esc_url( get_tag_link( $hardwareua_tag ) ); ?>"><?php echo esc_html( $hardwareua_tag->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<div class="entry__meta-right meta">
					<p><?php esc_html_e( 'Опубліковано', 'hardwareua' ); ?> <?php hardwareua_posted_on(); ?></p>
					<?php if ( '' !== $hardwareua_updated ) : ?>
						<p><?php esc_html_e( 'Оновлено', 'hardwareua' ); ?> <?php echo $hardwareua_updated; // Екрановано в hardwareua_updated_on(). ?></p>
					<?php endif; ?>
					<p>
						<?php
						$hardwareua_minutes = hardwareua_reading_time();
						echo esc_html(
							sprintf(
								/* translators: 1: число хвилин, 2: «хвилина», «хвилини» або «хвилин». */
								__( '%1$d %2$s читання', 'hardwareua' ),
								$hardwareua_minutes,
								hardwareua_plural( $hardwareua_minutes, __( 'хвилина', 'hardwareua' ), __( 'хвилини', 'hardwareua' ), __( 'хвилин', 'hardwareua' ) )
							)
						);
						?>
					</p>
				</div>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="entry__media wrap wrap--media">
				<?php
				the_post_thumbnail(
					'hardwareua-hero',
					array(
						'loading'       => false,
						'fetchpriority' => 'high',
						'alt'           => hardwareua_thumbnail_alt(),
						'sizes'         => '(max-width: 960px) 100vw, 920px',
					)
				);
				?>
			</figure>
		<?php endif; ?>

		<div class="entry__content entry__content--dropcap wrap wrap--text">
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<nav class="page-links-nav" aria-label="' . esc_attr__( 'Частини запису', 'hardwareua' ) . '">',
					'after'  => '</nav>',
				)
			);
			?>
		</div>

		<?php
		$hardwareua_bio = trim( (string) get_the_author_meta( 'description' ) );
		if ( '' !== $hardwareua_bio ) :
			?>
			<aside class="about wrap wrap--text" aria-labelledby="about-title">
				<span class="avatar" aria-hidden="true"><?php echo esc_html( hardwareua_initial( $hardwareua_author ) ); ?></span>
				<div>
					<h2 class="about__kicker" id="about-title"><?php esc_html_e( 'Про автора', 'hardwareua' ); ?></h2>
					<p class="about__name"><?php echo hardwareua_safe_title( $hardwareua_author ); // Екрановано всередині. ?></p>
					<p class="about__bio"><?php echo esc_html( $hardwareua_bio ); ?></p>
					<a class="about__more" href="<?php echo esc_url( get_author_posts_url( $hardwareua_author_id ) ); ?>"><?php esc_html_e( 'Усі матеріали автора', 'hardwareua' ); ?> →</a>
				</div>
			</aside>
		<?php endif; ?>
	</article>

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}

	if ( $hardwareua_cat ) :
		$hardwareua_related = new WP_Query(
			array(
				'post_type'           => 'post',
				'cat'                 => (int) $hardwareua_cat->term_id,
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $hardwareua_related->have_posts() ) :
			?>
			<section class="wrap related" aria-labelledby="related-title">
				<header class="section-head">
					<h2 class="section-head__title" id="related-title">
						<a href="<?php echo esc_url( get_category_link( $hardwareua_cat ) ); ?>"><?php esc_html_e( 'Ще в рубриці', 'hardwareua' ); ?> «<?php echo hardwareua_safe_title( $hardwareua_cat->name ); // Екрановано всередині. ?>»<?php echo hardwareua_arrow(); // Статична розмітка. ?></a>
					</h2>
				</header>
				<div class="grid-3">
					<?php
					while ( $hardwareua_related->have_posts() ) :
						$hardwareua_related->the_post();
						get_template_part( 'template-parts/card', null, array( 'excerpt' => false ) );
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
