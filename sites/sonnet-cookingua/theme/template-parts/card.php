<?php
/**
 * Post card: picture, section tag, title, excerpt and date.
 *
 * Args: post (WP_Post), heading 'h2'|'h3', priority (first picture on the page).
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_cookingua_args    = wp_parse_args(
	$args,
	array(
		'post'     => null,
		'heading'  => 'h3',
		'priority' => false,
	)
);
$sonnet_cookingua_post    = get_post( $sonnet_cookingua_args['post'] );
$sonnet_cookingua_heading = 'h2' === $sonnet_cookingua_args['heading'] ? 'h2' : 'h3';
if ( ! $sonnet_cookingua_post ) {
	return;
}

$sonnet_cookingua_attr = array(
	'alt'   => sonnet_cookingua_thumbnail_alt( $sonnet_cookingua_post ),
	'sizes' => '(min-width: 961px) 360px, (min-width: 601px) 50vw, 100vw',
);
if ( $sonnet_cookingua_args['priority'] ) {
	$sonnet_cookingua_attr['loading']       = false;
	$sonnet_cookingua_attr['fetchpriority'] = 'high';
} else {
	$sonnet_cookingua_attr['loading'] = 'lazy';
}
?>
<article class="card">
	<?php if ( has_post_thumbnail( $sonnet_cookingua_post ) ) : ?>
		<div class="card__media"><?php echo get_the_post_thumbnail( $sonnet_cookingua_post, 'sonnet-cookingua-card', $sonnet_cookingua_attr ); ?></div>
	<?php endif; ?>
	<div class="card__body">
		<?php sonnet_cookingua_category_tag( $sonnet_cookingua_post ); ?>
		<<?php echo tag_escape( $sonnet_cookingua_heading ); ?> class="card__title">
			<a href="<?php echo esc_url( get_permalink( $sonnet_cookingua_post ) ); ?>"><?php echo sonnet_cookingua_post_title( $sonnet_cookingua_post ); // Escaped inside. ?></a>
		</<?php echo tag_escape( $sonnet_cookingua_heading ); ?>>
		<?php if ( has_excerpt( $sonnet_cookingua_post ) ) : ?>
			<p class="card__excerpt"><?php echo esc_html( get_the_excerpt( $sonnet_cookingua_post ) ); ?></p>
		<?php endif; ?>
		<?php if ( 'post' === $sonnet_cookingua_post->post_type ) : ?>
			<p class="meta"><?php sonnet_cookingua_posted_on( $sonnet_cookingua_post ); ?></p>
		<?php endif; ?>
	</div>
</article>
