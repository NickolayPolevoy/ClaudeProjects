<?php
/**
 * Home: lead, one block per motorsport category, then every story.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$autosportua_lead = new WP_Query(
	array(
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
$autosportua_posts = $autosportua_lead->posts;
$autosportua_big   = array_slice( $autosportua_posts, 0, 2 );
$autosportua_side  = array_slice( $autosportua_posts, 2, 3 );
?>
<main id="content">
	<section class="hero">
		<div class="wrap">
			<h1><?php esc_html_e( 'Главное сейчас', 'autosportua-theme' ); ?></h1>
			<?php if ( $autosportua_big || $autosportua_side ) : ?>
				<div class="hero__grid">
					<div class="hero__lead">
						<?php foreach ( $autosportua_big as $post ) : ?>
							<?php setup_postdata( $post ); ?>
							<?php get_template_part( 'template-parts/card', 'hero' ); ?>
						<?php endforeach; ?>
					</div>
					<?php if ( $autosportua_side ) : ?>
						<div class="hero__side">
							<?php foreach ( $autosportua_side as $post ) : ?>
								<?php setup_postdata( $post ); ?>
								<?php get_template_part( 'template-parts/card', 'compact' ); ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Пока нет новостей.', 'autosportua-theme' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<div class="wrap home-layout">
		<div class="home-layout__main">
			<?php foreach ( autosportua_theme_category_slugs() as $autosportua_slug ) : ?>
				<?php
				$autosportua_term = get_category_by_slug( $autosportua_slug );
				if ( ! $autosportua_term ) {
					continue;
				}
				$autosportua_section = new WP_Query(
					array(
						'cat'                 => $autosportua_term->term_id,
						'posts_per_page'      => 3,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
				if ( ! $autosportua_section->have_posts() ) {
					continue;
				}
				?>
				<?php $autosportua_boxed = ( 'ralli' === $autosportua_slug ); ?>
				<section class="story-list<?php echo $autosportua_boxed ? ' story-list--boxed' : ''; ?>">
					<header class="section-head">
						<h2><?php echo esc_html( $autosportua_term->name ); ?></h2>
						<a class="section-head__more<?php echo $autosportua_boxed ? ' section-head__more--quiet' : ''; ?>" href="<?php echo esc_url( get_category_link( $autosportua_term ) ); ?>">
							<?php echo $autosportua_boxed ? esc_html__( 'Ещё', 'autosportua-theme' ) : esc_html__( 'Смотреть все', 'autosportua-theme' ); ?>
						</a>
					</header>
					<div class="story-list__grid<?php echo $autosportua_boxed ? ' story-list__grid--boxed' : ''; ?>">
						<?php while ( $autosportua_section->have_posts() ) : ?>
							<?php $autosportua_section->the_post(); ?>
							<?php get_template_part( 'template-parts/card', $autosportua_boxed ? 'plain' : 'story' ); ?>
						<?php endwhile; ?>
					</div>
				</section>
				<?php wp_reset_postdata(); ?>
			<?php endforeach; ?>

			<?php
			$autosportua_all = new WP_Query(
				array(
					'posts_per_page'      => 20,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);
			?>
			<?php if ( $autosportua_all->have_posts() ) : ?>
				<section class="story-list">
					<header class="section-head">
						<h2><?php esc_html_e( 'Все новости', 'autosportua-theme' ); ?></h2>
					</header>
					<div class="story-list__grid story-list__grid--wide">
						<?php while ( $autosportua_all->have_posts() ) : ?>
							<?php $autosportua_all->the_post(); ?>
							<?php get_template_part( 'template-parts/card', 'story' ); ?>
						<?php endwhile; ?>
					</div>
				</section>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>
		</div>
		<?php get_template_part( 'template-parts/sidebar' ); ?>
	</div>
</main>
<?php
get_footer();
