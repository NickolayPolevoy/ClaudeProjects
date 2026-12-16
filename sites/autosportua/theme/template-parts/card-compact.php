<?php
/**
 * Short row used beside the lead cards.
 *
 * @package Autosportua_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<a class="compact-card" href="<?php the_permalink(); ?>">
	<span class="compact-card__media">
		<?php autosportua_theme_picture( 'autosportua_card' ); ?>
	</span>
	<span class="compact-card__body">
		<?php autosportua_theme_badge(); ?>
		<span class="meta__dot" aria-hidden="true">·</span>
		<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( autosportua_theme_format_date( true ) ); ?></time>
		<h3><?php the_title(); ?></h3>
	</span>
</a>
