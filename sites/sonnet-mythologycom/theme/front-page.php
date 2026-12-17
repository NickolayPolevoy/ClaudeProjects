<?php
/**
 * Front page, flagship layout: one large latest story, a list of the next ones, a tile per rubric.
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'page' === get_option( 'show_on_front' ) ) {
	get_template_part( 'page' );
	return;
}

get_header();

$sonnet_mythology_title    = sonnet_mythology_home_title();
$sonnet_mythology_flagship = sonnet_mythology_flagship_post();
$sonnet_mythology_sections = sonnet_mythology_home_sections();
?>
<div class="wrap">
	<div class="intro">
		<h1><b><?php echo sonnet_mythology_safe_title( $sonnet_mythology_title['name'] ); // Escaped inside. ?></b><?php if ( '' !== $sonnet_mythology_title['tagline'] ) : ?> <span>&mdash; <?php echo sonnet_mythology_safe_title( $sonnet_mythology_title['tagline'] ); // Escaped inside. ?></span><?php endif; ?></h1>
	</div>

	<?php if ( $sonnet_mythology_flagship ) : ?>
		<section class="flag" aria-label="<?php esc_attr_e( 'Latest essays', 'sonnet-mythology' ); ?>">
			<?php get_template_part( 'template-parts/flagship', null, array( 'post' => $sonnet_mythology_flagship ) ); ?>

			<?php $sonnet_mythology_latest = sonnet_mythology_latest_posts( $sonnet_mythology_flagship->ID ); ?>
			<?php if ( $sonnet_mythology_latest ) : ?>
				<aside class="latest">
					<h2 class="label-rule"><?php esc_html_e( 'Latest', 'sonnet-mythology' ); ?></h2>
					<ol class="latest__list">
						<?php
						foreach ( $sonnet_mythology_latest as $sonnet_mythology_post ) {
							get_template_part( 'template-parts/list-item', null, array( 'post' => $sonnet_mythology_post ) );
						}
						?>
					</ol>
				</aside>
			<?php endif; ?>
		</section>
	<?php else : ?>
		<section class="flag flag--empty">
			<div class="flag__empty">
				<?php echo sonnet_mythology_mark_svg( 56, 'mark' ); // Static markup. ?>
				<p><?php esc_html_e( 'The first essays are on the way. Meanwhile, the rubrics below say what to expect.', 'sonnet-mythology' ); ?></p>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$sonnet_mythology_tiles = array_filter(
		$sonnet_mythology_sections,
		static function ( array $section ): bool {
			return 'category' === $section['type'];
		}
	);
	$sonnet_mythology_links = array_filter(
		$sonnet_mythology_sections,
		static function ( array $section ): bool {
			return 'category' !== $section['type'];
		}
	);
	?>
	<?php if ( $sonnet_mythology_tiles ) : ?>
		<section class="home-rubrics" aria-labelledby="home-rubrics-title">
			<h2 id="home-rubrics-title" class="label-rule"><?php esc_html_e( 'Three ways in', 'sonnet-mythology' ); ?></h2>
			<div class="tiles">
				<?php
				foreach ( $sonnet_mythology_tiles as $sonnet_mythology_section ) {
					get_template_part( 'template-parts/rubric-tile', null, array( 'section' => $sonnet_mythology_section ) );
				}
				?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $sonnet_mythology_links ) : ?>
		<ul class="page-links">
			<?php foreach ( $sonnet_mythology_links as $sonnet_mythology_link ) : ?>
				<li><a href="<?php echo esc_url( $sonnet_mythology_link['url'] ); ?>"><?php echo sonnet_mythology_safe_title( $sonnet_mythology_link['title'] ); // Escaped inside. ?> &rarr;</a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
<?php
get_footer();
