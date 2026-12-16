<?php
/**
 * A static page: editorial, contacts, or the rules.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content" class="entry">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<article <?php post_class(); ?>>
			<header class="entry__header">
				<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Хлебные крошки', 'autosportua-theme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Главная', 'autosportua-theme' ); ?></a>
					<span aria-hidden="true">»</span>
					<span><?php the_title(); ?></span>
				</nav>
				<h1><?php echo autosportua_theme_title_html( get_the_title() ); ?></h1>
			</header>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
