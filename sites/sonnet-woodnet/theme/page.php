<?php
/**
 * Page: picture, title and text in the middle column, other pages in the rail.
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$sonnet_wood_others = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'exclude'     => array( get_the_ID() ),
			'number'      => 6,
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

		<div class="article__cols">
			<header class="article__head">
				<h1><?php echo sonnet_wood_post_title(); // Escaped inside. ?></h1>
			</header>

			<div class="article__body">
				<div class="entry">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</div>

			<?php if ( $sonnet_wood_others ) : ?>
				<aside class="article__rail rail">
					<h2 class="rail__title"><?php esc_html_e( 'More pages', 'sonnet-wood' ); ?></h2>
					<ul class="rail__list">
						<?php foreach ( $sonnet_wood_others as $sonnet_wood_page ) : ?>
							<li><a class="rail__story" href="<?php echo esc_url( get_permalink( $sonnet_wood_page ) ); ?>"><?php echo sonnet_wood_post_title( $sonnet_wood_page ); // Escaped inside. ?></a></li>
						<?php endforeach; ?>
					</ul>
				</aside>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
