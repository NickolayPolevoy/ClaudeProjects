<?php
/**
 * Large lead card: image, category, title, author.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'hero-card' ); ?>>
	<a class="hero-card__link" href="<?php the_permalink(); ?>">
		<?php autosportua_theme_picture( 'autosportua_hero' ); ?>
		<span class="hero-card__shade" aria-hidden="true"></span>
		<span class="hero-card__body">
			<?php autosportua_theme_badge(); ?>
			<h2><?php the_title(); ?></h2>
			<?php autosportua_theme_meta( false, false ); ?>
		</span>
	</a>
</article>
