<?php
/**
 * Article: label, headline, byline, picture, text column, author box, then "Read next".
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$scienceua_cat    = scienceua_primary_category();
	$scienceua_author = (int) get_post_field( 'post_author' );
	$scienceua_name   = (string) get_the_author_meta( 'display_name', $scienceua_author );
	$scienceua_bio    = (string) get_the_author_meta( 'description', $scienceua_author );
	$scienceua_next   = scienceua_read_next( get_the_ID(), $scienceua_cat );
	?>
	<article <?php post_class( 'article wrap' ); ?>>
		<header class="article__head">
			<?php scienceua_category_tag(); ?>
			<h1><?php echo scienceua_post_title(); // Escaped inside. ?></h1>
			<div class="article__byline">
				<span class="avatar" aria-hidden="true"><?php echo esc_html( scienceua_initials( $scienceua_name ) ); ?></span>
				<span>
					<a class="article__author" href="<?php echo esc_url( get_author_posts_url( $scienceua_author ) ); ?>" rel="author"><?php echo scienceua_safe_title( $scienceua_name ); // Escaped inside. ?></a><br>
					<?php scienceua_posted_on(); ?>
					&middot;
					<?php
					/* translators: %d: minutes. */
					echo esc_html( sprintf( __( '%d хв читання', 'scienceua' ), scienceua_reading_time() ) );
					?>
				</span>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article__hero media">
				<?php
				the_post_thumbnail(
					'full',
					array(
						'alt'           => scienceua_thumbnail_alt(),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 961px) 840px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="article__body">
			<div class="entry">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<?php if ( '' !== trim( $scienceua_bio ) ) : ?>
				<div class="author-box">
					<span class="avatar" aria-hidden="true"><?php echo esc_html( scienceua_initials( $scienceua_name ) ); ?></span>
					<div>
						<h2 class="author-box__title"><?php esc_html_e( 'Про автора', 'scienceua' ); ?></h2>
						<p><?php echo esc_html( $scienceua_bio ); ?></p>
						<a href="<?php echo esc_url( get_author_posts_url( $scienceua_author ) ); ?>">
							<?php
							/* translators: %s: author name. */
							echo esc_html( sprintf( __( 'Усі матеріали автора: %s →', 'scienceua' ), $scienceua_name ) );
							?>
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</article>

	<?php if ( $scienceua_next ) : ?>
		<section class="wrap read-next" aria-labelledby="read-next">
			<h2 id="read-next" class="label-rule"><?php esc_html_e( 'Читайте далі', 'scienceua' ); ?></h2>
			<div class="cards">
				<?php
				foreach ( $scienceua_next as $scienceua_item ) {
					get_template_part( 'template-parts/feed-card', null, array( 'post' => $scienceua_item ) );
				}
				?>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
