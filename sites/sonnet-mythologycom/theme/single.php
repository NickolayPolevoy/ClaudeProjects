<?php
/**
 * Article: label, headline, byline, picture, text column, author box, then "Read next".
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$sonnet_mythology_cat    = sonnet_mythology_primary_category();
	$sonnet_mythology_author = (int) get_post_field( 'post_author' );
	$sonnet_mythology_name   = (string) get_the_author_meta( 'display_name', $sonnet_mythology_author );
	$sonnet_mythology_bio    = (string) get_the_author_meta( 'description', $sonnet_mythology_author );
	$sonnet_mythology_next   = sonnet_mythology_read_next( get_the_ID(), $sonnet_mythology_cat );
	?>
	<article <?php post_class( 'article wrap' ); ?>>
		<header class="article__head">
			<?php sonnet_mythology_category_tag(); ?>
			<h1><?php echo sonnet_mythology_post_title(); // Escaped inside. ?></h1>
			<div class="article__byline">
				<span class="avatar" aria-hidden="true"><?php echo esc_html( sonnet_mythology_initials( $sonnet_mythology_name ) ); ?></span>
				<span>
					<a class="article__author" href="<?php echo esc_url( get_author_posts_url( $sonnet_mythology_author ) ); ?>" rel="author"><?php echo sonnet_mythology_safe_title( $sonnet_mythology_name ); // Escaped inside. ?></a><br>
					<?php sonnet_mythology_posted_on(); ?>
					&middot;
					<?php
					/* translators: %d: minutes. */
					echo esc_html( sprintf( __( '%d min read', 'sonnet-mythology' ), sonnet_mythology_reading_time() ) );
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
						'alt'           => sonnet_mythology_thumbnail_alt(),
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

			<?php if ( '' !== trim( $sonnet_mythology_bio ) ) : ?>
				<div class="author-box">
					<span class="avatar" aria-hidden="true"><?php echo esc_html( sonnet_mythology_initials( $sonnet_mythology_name ) ); ?></span>
					<div>
						<h2 class="author-box__title"><?php esc_html_e( 'About the author', 'sonnet-mythology' ); ?></h2>
						<p><?php echo esc_html( $sonnet_mythology_bio ); ?></p>
						<a href="<?php echo esc_url( get_author_posts_url( $sonnet_mythology_author ) ); ?>">
							<?php
							/* translators: %s: author name. */
							echo esc_html( sprintf( __( 'All essays by %s →', 'sonnet-mythology' ), $sonnet_mythology_name ) );
							?>
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</article>

	<?php if ( $sonnet_mythology_next ) : ?>
		<section class="wrap read-next" aria-labelledby="read-next">
			<h2 id="read-next" class="label-rule"><?php esc_html_e( 'Read next', 'sonnet-mythology' ); ?></h2>
			<div class="cards">
				<?php
				foreach ( $sonnet_mythology_next as $sonnet_mythology_item ) {
					get_template_part( 'template-parts/card', null, array( 'post' => $sonnet_mythology_item ) );
				}
				?>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
