<?php
/**
 * Секція рубрики на головній.
 * Аргументи: section (масив з hardwareua_home_sections()), posts (WP_Post[]),
 * variant: wide (велика картка + дві менші) | narrow (список заголовків) | solo (ряд карток на всю ширину),
 * eager (bool — перша картинка сторінки без lazy).
 *
 * @package hardwareua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hardwareua_section = $args['section'];
$hardwareua_posts   = (array) $args['posts'];
$hardwareua_variant = in_array( $args['variant'] ?? '', array( 'wide', 'narrow', 'solo' ), true ) ? $args['variant'] : 'solo';
$hardwareua_eager   = ! empty( $args['eager'] );
$hardwareua_term    = $hardwareua_section['term'];
$hardwareua_head_id = 'section-' . (int) $hardwareua_term->term_id;
$hardwareua_desc    = wp_strip_all_tags( (string) $hardwareua_term->description );

global $post;
?>
<section class="home-section home-section--<?php echo esc_attr( $hardwareua_variant ); ?>" aria-labelledby="<?php echo esc_attr( $hardwareua_head_id ); ?>">
	<header class="section-head">
		<h2 class="section-head__title" id="<?php echo esc_attr( $hardwareua_head_id ); ?>">
			<a href="<?php echo esc_url( $hardwareua_section['url'] ); ?>"><?php echo hardwareua_safe_title( $hardwareua_section['title'] ); // Екрановано всередині. ?><?php echo hardwareua_arrow(); // Статична розмітка. ?></a>
		</h2>
		<?php if ( '' !== $hardwareua_desc ) : ?>
			<p class="section-head__desc"><?php echo esc_html( $hardwareua_desc ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( 'narrow' === $hardwareua_variant ) : ?>
		<ul class="row-list">
			<?php
			foreach ( array_slice( $hardwareua_posts, 0, 6 ) as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- стандартний цикл через setup_postdata.
				setup_postdata( $post );
				get_template_part( 'template-parts/card', 'row' );
			endforeach;
			wp_reset_postdata();
			?>
		</ul>
	<?php elseif ( 'wide' === $hardwareua_variant ) : ?>
		<div class="stack">
			<?php
			foreach ( array_slice( $hardwareua_posts, 0, 3 ) as $hardwareua_i => $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- стандартний цикл через setup_postdata.
				setup_postdata( $post );
				if ( 0 === $hardwareua_i ) {
					get_template_part(
						'template-parts/card',
						null,
						array(
							'size' => 'lg',
							'lazy' => ! $hardwareua_eager,
						)
					);
					echo '<div class="stack__pair">';
				} else {
					get_template_part( 'template-parts/card', null, array( 'excerpt' => false ) );
				}
			endforeach;
			echo '</div>';
			wp_reset_postdata();
			?>
		</div>
	<?php else : ?>
		<div class="grid-3">
			<?php
			foreach ( array_slice( $hardwareua_posts, 0, 3 ) as $hardwareua_i => $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- стандартний цикл через setup_postdata.
				setup_postdata( $post );
				get_template_part( 'template-parts/card', null, array( 'lazy' => ! ( $hardwareua_eager && 0 === $hardwareua_i ) ) );
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	<?php endif; ?>
</section>
