<?php
/**
 * Post card: picture, section plaque, title and, on large cards, the excerpt.
 *
 * Args: post (WP_Post), variant 'lead'|'small', heading 'h2'|'h3', priority (first picture on the page).
 *
 * @package sonnet-wood
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_wood_args    = wp_parse_args(
	$args,
	array(
		'post'     => null,
		'variant'  => 'small',
		'heading'  => 'h3',
		'priority' => false,
	)
);
$sonnet_wood_post    = get_post( $sonnet_wood_args['post'] );
$sonnet_wood_lead    = 'lead' === $sonnet_wood_args['variant'];
$sonnet_wood_heading = 'h2' === $sonnet_wood_args['heading'] ? 'h2' : 'h3';
if ( ! $sonnet_wood_post ) {
	return;
}

$sonnet_wood_attr = array(
	'alt'   => sonnet_wood_thumbnail_alt( $sonnet_wood_post ),
	'sizes' => $sonnet_wood_lead ? '(min-width: 961px) 560px, 100vw' : '(min-width: 961px) 340px, 50vw',
);
if ( $sonnet_wood_args['priority'] ) {
	$sonnet_wood_attr['loading']       = false;
	$sonnet_wood_attr['fetchpriority'] = 'high';
} else {
	$sonnet_wood_attr['loading'] = 'lazy';
}
?>
<article class="card<?php echo $sonnet_wood_lead ? ' card--lead' : ''; ?>">
	<div class="card__media">
		<?php
		if ( has_post_thumbnail( $sonnet_wood_post ) ) {
			echo get_the_post_thumbnail( $sonnet_wood_post, $sonnet_wood_lead ? 'sonnet-wood-lead' : 'sonnet-wood-card', $sonnet_wood_attr );
		} else {
			echo sonnet_wood_rings_svg( 64, 'rings card__placeholder' ); // Static markup.
		}
		?>
	</div>
	<?php sonnet_wood_category_tag( $sonnet_wood_post ); ?>
	<<?php echo tag_escape( $sonnet_wood_heading ); ?> class="card__title">
		<a href="<?php echo esc_url( get_permalink( $sonnet_wood_post ) ); ?>"><?php echo sonnet_wood_post_title( $sonnet_wood_post ); // Escaped inside. ?></a>
	</<?php echo tag_escape( $sonnet_wood_heading ); ?>>
	<?php if ( $sonnet_wood_lead && has_excerpt( $sonnet_wood_post ) ) : ?>
		<p class="card__excerpt"><?php echo esc_html( get_the_excerpt( $sonnet_wood_post ) ); ?></p>
	<?php endif; ?>
</article>
