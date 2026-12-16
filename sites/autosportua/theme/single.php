<?php
/**
 * One story: title, author, picture, headings in the body, related stories.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content" class="entry-page">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php $autosportua_cats = get_the_category(); ?>
		<article <?php post_class( 'entry' ); ?>>
			<header class="entry__header">
				<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Хлебные крошки', 'autosportua-theme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Главная', 'autosportua-theme' ); ?></a>
					<?php if ( ! empty( $autosportua_cats ) ) : ?>
						<span aria-hidden="true">»</span>
						<a href="<?php echo esc_url( get_category_link( $autosportua_cats[0] ) ); ?>"><?php echo esc_html( $autosportua_cats[0]->name ); ?></a>
					<?php endif; ?>
					<span aria-hidden="true">»</span>
					<span><?php the_title(); ?></span>
				</nav>
				<?php if ( ! empty( $autosportua_cats ) ) : ?>
					<p><a class="badge badge--link" href="<?php echo esc_url( get_category_link( $autosportua_cats[0] ) ); ?>"><?php echo esc_html( $autosportua_cats[0]->name ); ?></a></p>
				<?php endif; ?>
				<h1><?php echo autosportua_theme_title_html( get_the_title() ); ?></h1>
				<p class="entry-meta">
					<span class="author-mark" aria-hidden="true"><?php echo esc_html( autosportua_theme_initial( get_the_author() ) ); ?></span>
					<?php autosportua_theme_meta( false, true ); ?>
				</p>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry__figure">
					<?php the_post_thumbnail( 'autosportua_hero' ); ?>
				</figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
			<?php $autosportua_bio = get_the_author_meta( 'description' ); ?>
			<?php if ( $autosportua_bio ) : ?>
				<aside class="author-box">
					<p class="author-box__kicker"><?php esc_html_e( 'Об авторе', 'autosportua-theme' ); ?></p>
					<p class="author-box__name"><a href="<?php echo esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ); ?>"><?php echo esc_html( get_the_author() ); ?></a></p>
					<p class="author-box__bio"><?php echo esc_html( $autosportua_bio ); ?></p>
				</aside>
			<?php endif; ?>
		</article>
		<?php
		$autosportua_related = new WP_Query(
			array(
				'post__not_in'        => array( get_the_ID() ),
				'posts_per_page'      => 4,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		?>
		<?php if ( $autosportua_related->have_posts() ) : ?>
			<section class="related">
				<h2><?php esc_html_e( 'Читайте также', 'autosportua-theme' ); ?></h2>
				<div class="related__grid">
					<?php while ( $autosportua_related->have_posts() ) : ?>
						<?php $autosportua_related->the_post(); ?>
						<?php get_template_part( 'template-parts/card', 'related' ); ?>
					<?php endwhile; ?>
				</div>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
