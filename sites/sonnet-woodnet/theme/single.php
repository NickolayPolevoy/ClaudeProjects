<?php
/**
 * Article: wide picture, then author and date | text | more from the section, then "Read next".
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$sonnet_wood_cat    = sonnet_wood_primary_category();
	$sonnet_wood_author = (int) get_post_field( 'post_author' );
	$sonnet_wood_name   = (string) get_the_author_meta( 'display_name', $sonnet_wood_author );
	$sonnet_wood_bio    = (string) get_the_author_meta( 'description', $sonnet_wood_author );

	$sonnet_wood_more = $sonnet_wood_cat ? get_posts(
		array(
			'numberposts'  => 4,
			'category'     => $sonnet_wood_cat->term_id,
			'post__not_in' => array( get_the_ID() ),
		)
	) : array();

	$sonnet_wood_exclude = array_merge( array( get_the_ID() ), wp_list_pluck( $sonnet_wood_more, 'ID' ) );
	$sonnet_wood_next    = get_posts(
		array(
			'numberposts'  => 3,
			'post__not_in' => $sonnet_wood_exclude,
		)
	);
	?>
	<article <?php post_class( 'article' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article__hero">
				<?php
				the_post_thumbnail(
					'full',
					array(
						'alt'           => sonnet_wood_thumbnail_alt(),
						'loading'       => false,
						'fetchpriority' => 'high',
						'sizes'         => '(min-width: 1200px) 1136px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>
		<?php sonnet_wood_category_tag(); ?>

		<div class="article__cols">
			<header class="article__head">
				<h1><?php echo sonnet_wood_post_title(); // Escaped inside. ?></h1>
			</header>

			<div class="article__meta">
				<a class="article__author" href="<?php echo esc_url( get_author_posts_url( $sonnet_wood_author ) ); ?>" rel="author"><?php echo sonnet_wood_safe_title( $sonnet_wood_name ); // Escaped inside. ?></a>
				<?php sonnet_wood_posted_on(); ?>
				<span>
					<?php
					/* translators: %d: minutes. */
					echo esc_html( sprintf( __( '%d min read', 'sonnet-wood' ), sonnet_wood_reading_time() ) );
					?>
				</span>
			</div>

			<div class="article__body">
				<div class="entry">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>

				<?php if ( '' !== trim( $sonnet_wood_bio ) ) : ?>
					<div class="author-box">
						<span class="avatar" aria-hidden="true"><?php echo esc_html( sonnet_wood_initials( $sonnet_wood_name ) ); ?></span>
						<div>
							<h2 class="author-box__title"><?php esc_html_e( 'About the author', 'sonnet-wood' ); ?></h2>
							<p><?php echo esc_html( $sonnet_wood_bio ); ?></p>
							<a href="<?php echo esc_url( get_author_posts_url( $sonnet_wood_author ) ); ?>">
								<?php
								/* translators: %s: author name. */
								echo esc_html( sprintf( __( 'All stories by %s →', 'sonnet-wood' ), $sonnet_wood_name ) );
								?>
							</a>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $sonnet_wood_more ) : ?>
				<aside class="article__rail rail">
					<h2 class="rail__title">
						<?php
						/* translators: %s: section name. */
						echo esc_html( sprintf( __( 'More in %s', 'sonnet-wood' ), $sonnet_wood_cat->name ) );
						?>
					</h2>
					<ul class="rail__list">
						<?php foreach ( $sonnet_wood_more as $sonnet_wood_item ) : ?>
							<li><a class="rail__story" href="<?php echo esc_url( get_permalink( $sonnet_wood_item ) ); ?>"><?php echo sonnet_wood_post_title( $sonnet_wood_item ); // Escaped inside. ?></a></li>
						<?php endforeach; ?>
					</ul>
				</aside>
			<?php endif; ?>
		</div>
	</article>

	<?php if ( $sonnet_wood_next ) : ?>
		<section class="section" aria-labelledby="read-next">
			<div class="stitle"><h2 id="read-next"><?php esc_html_e( 'Read next', 'sonnet-wood' ); ?></h2></div>
			<div class="three">
				<?php
				foreach ( $sonnet_wood_next as $sonnet_wood_item ) {
					get_template_part( 'template-parts/card', null, array( 'post' => $sonnet_wood_item ) );
				}
				?>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
