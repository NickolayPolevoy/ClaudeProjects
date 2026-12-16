<?php
/**
 * Standard story card for sections, archives, and search.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'story-card' ); ?>>
	<a class="story-card__media" href="<?php the_permalink(); ?>">
		<?php autosportua_theme_picture( 'autosportua_card' ); ?>
		<?php autosportua_theme_badge(); ?>
	</a>
	<div class="story-card__body">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php the_excerpt(); ?>
		<?php autosportua_theme_meta( false, true ); ?>
	</div>
</article>
