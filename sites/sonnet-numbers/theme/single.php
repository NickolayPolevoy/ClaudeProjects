<?php
/**
 * Article: heading and byline, picture, text with a red margin line, author box, then more to read.
 *
 * @package sonnet-numbers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$sonnet_numbers_cat    = sonnet_numbers_primary_category();
	$sonnet_numbers_author = (int) get_post_field( 'post_author' );
	$sonnet_numbers_name   = (string) get_the_author_meta( 'display_name', $sonnet_numbers_author );
	$sonnet_numbers_bio    = (string) get_the_author_meta( 'description', $sonnet_numbers_author );

	// The same section first; the row is topped up from the others.
	$sonnet_numbers_next = $sonnet_numbers_cat ? get_posts(
		array(
			'numberposts'  => 3,
			'category'     => $sonnet_numbers_cat->term_id,
			'post__not_in' => array( get_the_ID() ),
		)
	) : array();
	if ( count( $sonnet_numbers_next ) < 3 ) {
		$sonnet_numbers_next = array_merge(
			$sonnet_numbers_next,
			get_posts(
				array(
					'numberposts'  => 3 - count( $sonnet_numbers_next ),
					'post__not_in' => array_merge( array( get_the_ID() ), wp_list_pluck( $sonnet_numbers_next, 'ID' ) ),
				)
			)
		);
	}
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="article__head">
			<?php sonnet_numbers_category_tag(); ?>
			<h1><?php echo sonnet_numbers_post_title(); // Escaped inside. ?></h1>
			<p class="meta">
				<a href="<?php echo esc_url( get_author_posts_url( $sonnet_numbers_author ) ); ?>" rel="author"><?php echo sonnet_numbers_safe_title( $sonnet_numbers_name ); // Escaped inside. ?></a>
				<?php sonnet_numbers_posted_on(); ?>
				<span>
					<?php
					/* translators: %d: minutes. */
					echo esc_html( sprintf( __( '%d мин чтения', 'sonnet-numbers' ), sonnet_numbers_reading_time() ) );
					?>
				</span>
			</p>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article__hero">
				<?php
				the_post_thumbnail(
					'full',
					array(
						'alt'           => sonnet_numbers_thumbnail_alt(),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 960px) 920px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="sheet">
			<div class="entry">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<?php if ( '' !== trim( $sonnet_numbers_bio ) ) : ?>
				<div class="author-box">
					<span class="avatar" aria-hidden="true"><?php echo esc_html( sonnet_numbers_initials( $sonnet_numbers_name ) ); ?></span>
					<div>
						<h2 class="author-box__title"><?php esc_html_e( 'Об авторе', 'sonnet-numbers' ); ?></h2>
						<p><?php echo esc_html( $sonnet_numbers_bio ); ?></p>
						<a href="<?php echo esc_url( get_author_posts_url( $sonnet_numbers_author ) ); ?>">
							<?php
							/* translators: %s: author name. */
							echo esc_html( sprintf( __( 'Все статьи автора: %s →', 'sonnet-numbers' ), $sonnet_numbers_name ) );
							?>
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</article>

	<?php if ( $sonnet_numbers_next ) : ?>
		<section class="section section--next" aria-labelledby="read-next">
			<h2 id="read-next" class="section__title"><?php esc_html_e( 'Читать дальше', 'sonnet-numbers' ); ?></h2>
			<div class="cards">
				<?php
				foreach ( $sonnet_numbers_next as $sonnet_numbers_item ) {
					get_template_part( 'template-parts/card', null, array( 'post' => $sonnet_numbers_item ) );
				}
				?>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
