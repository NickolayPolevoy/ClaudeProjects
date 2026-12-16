<?php
/**
 * Article: tag, heading, byline, picture, text, the other language, author box, more to read.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$sonnet_cookingua_cat    = sonnet_cookingua_primary_category();
	$sonnet_cookingua_author = (int) get_post_field( 'post_author' );
	$sonnet_cookingua_name   = (string) get_the_author_meta( 'display_name', $sonnet_cookingua_author );
	$sonnet_cookingua_bio    = (string) get_the_author_meta( 'description', $sonnet_cookingua_author );

	// The same section first; the row is topped up from the others.
	$sonnet_cookingua_next = $sonnet_cookingua_cat ? get_posts(
		array(
			'numberposts'  => 3,
			'category'     => $sonnet_cookingua_cat->term_id,
			'post__not_in' => array( get_the_ID() ),
		)
	) : array();
	if ( count( $sonnet_cookingua_next ) < 3 ) {
		$sonnet_cookingua_next = array_merge(
			$sonnet_cookingua_next,
			get_posts(
				array(
					'numberposts'  => 3 - count( $sonnet_cookingua_next ),
					'post__not_in' => array_merge( array( get_the_ID() ), wp_list_pluck( $sonnet_cookingua_next, 'ID' ) ),
				)
			)
		);
	}
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="article__head">
			<?php sonnet_cookingua_category_tag(); ?>
			<h1><?php echo sonnet_cookingua_post_title(); // Escaped inside. ?></h1>
			<p class="meta">
				<a href="<?php echo esc_url( get_author_posts_url( $sonnet_cookingua_author ) ); ?>" rel="author"><?php echo sonnet_cookingua_safe_title( $sonnet_cookingua_name ); // Escaped inside. ?></a>
				<?php sonnet_cookingua_posted_on(); ?>
				<span>
					<?php
					/* translators: %d: minutes. */
					echo esc_html( sprintf( __( '%d хв читання', 'sonnet-cookingua' ), sonnet_cookingua_reading_time() ) );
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
						'alt'           => sonnet_cookingua_thumbnail_alt(),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 900px) 860px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="entry">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>

		<div class="article__after">
			<?php get_template_part( 'template-parts/lang-note' ); ?>

			<?php if ( '' !== trim( $sonnet_cookingua_bio ) ) : ?>
				<div class="author-box">
					<span class="avatar" aria-hidden="true"><?php echo esc_html( sonnet_cookingua_initials( $sonnet_cookingua_name ) ); ?></span>
					<div>
						<h2 class="author-box__title"><?php echo sonnet_cookingua_safe_title( $sonnet_cookingua_name ); // Escaped inside. ?></h2>
						<p><?php echo esc_html( $sonnet_cookingua_bio ); ?></p>
						<a href="<?php echo esc_url( get_author_posts_url( $sonnet_cookingua_author ) ); ?>">
							<?php esc_html_e( 'Усі статті автора', 'sonnet-cookingua' ); ?> <span aria-hidden="true">→</span>
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</article>

	<?php if ( $sonnet_cookingua_next ) : ?>
		<section class="section" aria-labelledby="read-next">
			<div class="section__head">
				<h2 id="read-next"><?php esc_html_e( 'Читати далі', 'sonnet-cookingua' ); ?></h2>
			</div>
			<div class="cards">
				<?php
				foreach ( $sonnet_cookingua_next as $sonnet_cookingua_item ) {
					get_template_part( 'template-parts/card', null, array( 'post' => $sonnet_cookingua_item ) );
				}
				?>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
