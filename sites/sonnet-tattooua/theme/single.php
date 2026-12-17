<?php
/**
 * Article: heading and byline, framed picture, text, author box, then more to read.
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$sonnet_tattooua_cat    = sonnet_tattooua_primary_category();
	$sonnet_tattooua_author = (int) get_post_field( 'post_author' );
	$sonnet_tattooua_name   = (string) get_the_author_meta( 'display_name', $sonnet_tattooua_author );
	$sonnet_tattooua_bio    = (string) get_the_author_meta( 'description', $sonnet_tattooua_author );

	// The same section first; the row is topped up from the others.
	$sonnet_tattooua_next = $sonnet_tattooua_cat ? get_posts(
		array(
			'numberposts'  => 3,
			'category'     => $sonnet_tattooua_cat->term_id,
			'post__not_in' => array( get_the_ID() ),
		)
	) : array();
	if ( count( $sonnet_tattooua_next ) < 3 ) {
		$sonnet_tattooua_next = array_merge(
			$sonnet_tattooua_next,
			get_posts(
				array(
					'numberposts'  => 3 - count( $sonnet_tattooua_next ),
					'post__not_in' => array_merge( array( get_the_ID() ), wp_list_pluck( $sonnet_tattooua_next, 'ID' ) ),
				)
			)
		);
	}
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="article__head col">
			<h1><?php echo sonnet_tattooua_post_title(); // Escaped inside. ?></h1>
			<p class="meta">
				<a href="<?php echo esc_url( get_author_posts_url( $sonnet_tattooua_author ) ); ?>" rel="author"><?php echo sonnet_tattooua_safe_title( $sonnet_tattooua_name ); // Escaped inside. ?></a>
				<?php sonnet_tattooua_posted_on(); ?>
				<span>
					<?php
					/* translators: %d: minutes. */
					echo esc_html( sprintf( __( '%d мин чтения', 'sonnet-tattooua' ), sonnet_tattooua_reading_time() ) );
					?>
				</span>
				<?php sonnet_tattooua_category_tag(); ?>
			</p>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article__hero">
				<div class="frame">
					<?php
					the_post_thumbnail(
						'full',
						array(
							'alt'           => sonnet_tattooua_thumbnail_alt(),
							'loading'       => false,
							'fetchpriority' => 'high',
							'sizes'         => '(min-width: 960px) 920px, 100vw',
						)
					);
					?>
				</div>
			</div>
		<?php endif; ?>

		<div class="col">
			<div class="entry">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<?php if ( '' !== trim( $sonnet_tattooua_bio ) ) : ?>
				<div class="author-box">
					<span class="avatar" aria-hidden="true"><?php echo esc_html( sonnet_tattooua_initials( $sonnet_tattooua_name ) ); ?></span>
					<div>
						<h2 class="author-box__title"><?php esc_html_e( 'Об авторе', 'sonnet-tattooua' ); ?></h2>
						<p><?php echo esc_html( $sonnet_tattooua_bio ); ?></p>
						<a href="<?php echo esc_url( get_author_posts_url( $sonnet_tattooua_author ) ); ?>">
							<?php
							/* translators: %s: author name. */
							echo esc_html( sprintf( __( 'Все статьи автора: %s', 'sonnet-tattooua' ), $sonnet_tattooua_name ) );
							?>
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</article>

	<?php if ( $sonnet_tattooua_next ) : ?>
		<section class="wrap section section--next" aria-labelledby="read-next">
			<div class="section__head">
				<h2 id="read-next"><?php esc_html_e( 'Читать дальше', 'sonnet-tattooua' ); ?></h2>
				<span class="section__cut" aria-hidden="true"></span>
			</div>
			<div class="cards">
				<?php
				foreach ( $sonnet_tattooua_next as $sonnet_tattooua_item ) {
					get_template_part( 'template-parts/card', null, array( 'post' => $sonnet_tattooua_item ) );
				}
				?>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
