<?php
/**
 * One home section for a category, in one of three layouts: round index, arched cards, dark rows.
 *
 * Args: section (item of sonnet_cookingua_home_sections()), shown (ids above), index (0, 1, 2…).
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_cookingua_section = $args['section'] ?? null;
if ( ! $sonnet_cookingua_section ) {
	return;
}
$sonnet_cookingua_layouts = array( 'index', 'tall', 'rows' );
$sonnet_cookingua_layout  = $sonnet_cookingua_layouts[ (int) ( $args['index'] ?? 0 ) % 3 ];
$sonnet_cookingua_term    = $sonnet_cookingua_section['term'];
$sonnet_cookingua_posts   = sonnet_cookingua_section_posts(
	(int) $sonnet_cookingua_term->term_id,
	(array) ( $args['shown'] ?? array() ),
	'index' === $sonnet_cookingua_layout ? 6 : 3
);
if ( 5 === count( $sonnet_cookingua_posts ) ) {
	array_pop( $sonnet_cookingua_posts ); // Two full columns.
}
$sonnet_cookingua_id    = 'section-' . $sonnet_cookingua_term->term_id;
$sonnet_cookingua_image = array(
	'index' => array( 'sonnet-cookingua-round', '150px' ),
	'tall'  => array( 'sonnet-cookingua-tall', '(min-width: 801px) 350px, 100vw' ),
	'rows'  => array( 'sonnet-cookingua-card', '(min-width: 801px) 500px, 100vw' ),
)[ $sonnet_cookingua_layout ];
$sonnet_cookingua_class = $sonnet_cookingua_layout;
if ( 'index' === $sonnet_cookingua_layout && 1 === count( $sonnet_cookingua_posts ) % 2 ) {
	$sonnet_cookingua_class .= ' index--three';
}
?>
<section class="section" aria-labelledby="<?php echo esc_attr( $sonnet_cookingua_id ); ?>">
	<div class="section__head">
		<h2 id="<?php echo esc_attr( $sonnet_cookingua_id ); ?>"><?php echo sonnet_cookingua_safe_title( $sonnet_cookingua_section['title'] ); // Escaped inside. ?></h2>
		<?php if ( $sonnet_cookingua_posts ) : ?>
			<a class="section__more" href="<?php echo esc_url( $sonnet_cookingua_section['url'] ); ?>">
				<?php esc_html_e( 'Уся рубрика', 'sonnet-cookingua' ); ?><span class="screen-reader-text">: <?php echo esc_html( $sonnet_cookingua_section['title'] ); ?></span> <span aria-hidden="true">→</span>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( $sonnet_cookingua_posts ) : ?>
		<div class="<?php echo esc_attr( $sonnet_cookingua_class ); ?>">
			<?php foreach ( $sonnet_cookingua_posts as $sonnet_cookingua_post ) : ?>
				<article class="<?php echo esc_attr( $sonnet_cookingua_layout ); ?>__item">
					<div class="<?php echo esc_attr( $sonnet_cookingua_layout ); ?>__media">
						<?php
						echo get_the_post_thumbnail(
							$sonnet_cookingua_post,
							$sonnet_cookingua_image[0],
							array(
								'alt'     => sonnet_cookingua_thumbnail_alt( $sonnet_cookingua_post ),
								'loading' => 'lazy',
								'sizes'   => $sonnet_cookingua_image[1],
							)
						);
						?>
					</div>
					<div class="<?php echo esc_attr( $sonnet_cookingua_layout ); ?>__body">
						<?php
						if ( 'rows' === $sonnet_cookingua_layout ) {
							sonnet_cookingua_category_tag( $sonnet_cookingua_post );
						}
						?>
						<h3><a href="<?php echo esc_url( get_permalink( $sonnet_cookingua_post ) ); ?>"><?php echo sonnet_cookingua_post_title( $sonnet_cookingua_post ); // Escaped inside. ?></a></h3>
						<?php if ( has_excerpt( $sonnet_cookingua_post ) ) : ?>
							<p><?php echo esc_html( get_the_excerpt( $sonnet_cookingua_post ) ); ?></p>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<p class="empty-line"><?php esc_html_e( 'Перші статті цієї рубрики вже готуються.', 'sonnet-cookingua' ); ?></p>
	<?php endif; ?>
</section>
