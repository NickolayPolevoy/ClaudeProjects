<?php
/**
 * Home and listing sidebar: latest stories and category chips.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$autosportua_popular = new WP_Query(
	array(
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<aside class="site-sidebar" aria-label="<?php esc_attr_e( 'Боковая колонка', 'autosportua-theme' ); ?>">
	<?php if ( $autosportua_popular->have_posts() ) : ?>
		<section class="popular">
			<h2><?php esc_html_e( 'Свежее', 'autosportua-theme' ); ?></h2>
			<ol>
				<?php while ( $autosportua_popular->have_posts() ) : ?>
					<?php $autosportua_popular->the_post(); ?>
					<li>
						<span class="popular__n"><?php echo esc_html( (string) ( $autosportua_popular->current_post + 1 ) ); ?></span>
						<div>
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							<?php autosportua_theme_meta( true, false ); ?>
						</div>
					</li>
				<?php endwhile; ?>
			</ol>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>

	<section class="topic-cloud">
		<h2><?php esc_html_e( 'Актуальные темы', 'autosportua-theme' ); ?></h2>
		<ul>
			<?php foreach ( autosportua_theme_category_slugs() as $autosportua_slug ) : ?>
				<?php $autosportua_term = get_category_by_slug( $autosportua_slug ); ?>
				<?php if ( ! $autosportua_term ) : ?>
					<?php continue; ?>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( get_category_link( $autosportua_term ) ); ?>"><?php echo esc_html( $autosportua_term->name ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</section>
</aside>
