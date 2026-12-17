<?php
/**
 * Front page, hybrid layout: a hero and key sections on top, a paginated feed of the newest posts below.
 * /page/N/ shows the feed only.
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'page' === get_option( 'show_on_front' ) ) {
	get_template_part( 'page' );
	return;
}

get_header();

$scienceua_paged    = is_paged();
$scienceua_total    = (int) wp_count_posts()->publish;
$scienceua_sections = $scienceua_paged ? array() : scienceua_home_sections();
$scienceua_tiles    = array_values(
	array_filter(
		$scienceua_sections,
		static function ( array $section ): bool {
			return 'category' === $section['type'];
		}
	)
);
$scienceua_links    = array_filter(
	$scienceua_sections,
	static function ( array $section ): bool {
		return 'category' !== $section['type'];
	}
);
?>
<?php if ( ! $scienceua_paged ) : ?>
	<?php get_template_part( 'template-parts/hero', null, array( 'title' => scienceua_home_title(), 'lead' => scienceua_home_lead() ) ); ?>

	<?php if ( $scienceua_tiles || $scienceua_links ) : ?>
		<section class="keys" aria-labelledby="keys-title">
			<div class="wrap">
				<h2 id="keys-title" class="screen-reader-text"><?php esc_html_e( 'Ключові розділи', 'scienceua' ); ?></h2>
				<?php if ( $scienceua_tiles ) : ?>
					<div class="keys__grid">
						<?php
						foreach ( $scienceua_tiles as $scienceua_i => $scienceua_section ) {
							get_template_part( 'template-parts/key-card', null, array( 'section' => $scienceua_section, 'index' => $scienceua_i + 1 ) );
						}
						?>
					</div>
				<?php endif; ?>
				<?php foreach ( $scienceua_links as $scienceua_link ) : ?>
					<a class="pagelink" href="<?php echo esc_url( $scienceua_link['url'] ); ?>">
						<b><?php echo scienceua_safe_title( $scienceua_link['title'] ); // Escaped inside. ?></b>
						<?php if ( ! empty( $scienceua_link['post'] ) && has_excerpt( $scienceua_link['post'] ) ) : ?>
							<span><?php echo esc_html( get_the_excerpt( $scienceua_link['post'] ) ); ?></span>
						<?php endif; ?>
						<i aria-hidden="true"><?php esc_html_e( 'Читати →', 'scienceua' ); ?></i>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>

<section class="feed" aria-labelledby="feed-title">
	<div class="wrap">
		<div class="feed__head">
			<?php if ( $scienceua_paged ) : ?>
				<h1 id="feed-title">
					<?php
					/* translators: %d: page number. */
					echo esc_html( sprintf( __( 'Матеріали, сторінка %d', 'scienceua' ), max( 2, (int) get_query_var( 'paged' ) ) ) );
					?>
				</h1>
			<?php else : ?>
				<h2 id="feed-title"><?php esc_html_e( 'Свіжі матеріали', 'scienceua' ); ?></h2>
			<?php endif; ?>
			<?php if ( $scienceua_total ) : ?>
				<span class="feed__count"><?php echo esc_html( sprintf( /* translators: %s: "12 матеріалів". */ __( '%s на сайті', 'scienceua' ), scienceua_count_label( $scienceua_total ) ) ); ?></span>
			<?php endif; ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="cards">
				<?php
				$scienceua_n = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/feed-card',
						null,
						array(
							'post'     => get_post(),
							'priority' => $scienceua_paged && 0 === $scienceua_n,
							'eager'    => $scienceua_paged && $scienceua_n < 3,
						)
					);
					++$scienceua_n;
				endwhile;
				?>
			</div>
			<?php scienceua_pagination(); ?>
		<?php else : ?>
			<div class="feed__empty">
				<?php echo scienceua_mark_svg( 48, 'mark' ); // Static markup. ?>
				<p><?php esc_html_e( 'Скоро тут з’являться матеріали: перші вже готуються.', 'scienceua' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
