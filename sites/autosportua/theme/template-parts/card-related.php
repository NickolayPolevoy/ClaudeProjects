<?php
/**
 * Short related card: picture, title, date.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'related-card' ); ?>>
	<a class="related-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php autosportua_theme_picture( 'autosportua_card' ); ?>
	</a>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( autosportua_theme_format_date( false ) ); ?></time>
</article>
