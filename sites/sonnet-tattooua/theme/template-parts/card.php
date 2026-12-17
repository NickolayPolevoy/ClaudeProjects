<?php
/**
 * Post card. Variants: grid (archives), big and small (home flash sheet).
 *
 * Args: post (WP_Post), variant, heading 'h2'|'h3', priority (first picture on the page).
 *
 * @package sonnet-tattooua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_tattooua_args    = wp_parse_args(
	$args,
	array(
		'post'     => null,
		'variant'  => 'grid',
		'heading'  => 'h3',
		'priority' => false,
	)
);
$sonnet_tattooua_post    = get_post( $sonnet_tattooua_args['post'] );
$sonnet_tattooua_variant = in_array( $sonnet_tattooua_args['variant'], array( 'big', 'small' ), true ) ? $sonnet_tattooua_args['variant'] : 'grid';
$sonnet_tattooua_heading = 'h2' === $sonnet_tattooua_args['heading'] ? 'h2' : 'h3';
if ( ! $sonnet_tattooua_post ) {
	return;
}

$sonnet_tattooua_sizes = array(
	'big'   => '(min-width: 761px) 640px, 100vw',
	'small' => '(min-width: 761px) 190px, 130px',
	'grid'  => '(min-width: 961px) 360px, (min-width: 601px) 50vw, 100vw',
);

$sonnet_tattooua_attr = array(
	'alt'   => sonnet_tattooua_thumbnail_alt( $sonnet_tattooua_post ),
	'sizes' => $sonnet_tattooua_sizes[ $sonnet_tattooua_variant ],
);
if ( $sonnet_tattooua_args['priority'] ) {
	$sonnet_tattooua_attr['loading']       = false;
	$sonnet_tattooua_attr['fetchpriority'] = 'high';
} else {
	$sonnet_tattooua_attr['loading'] = 'lazy';
}
?>
<article class="card card--<?php echo esc_attr( $sonnet_tattooua_variant ); ?>">
	<div class="card__media<?php echo 'big' === $sonnet_tattooua_variant ? ' frame' : ''; ?>">
		<?php
		if ( has_post_thumbnail( $sonnet_tattooua_post ) ) {
			echo get_the_post_thumbnail( $sonnet_tattooua_post, 'sonnet-tattooua-card', $sonnet_tattooua_attr );
		} else {
			echo '<span class="card__placeholder" aria-hidden="true"></span>';
		}
		?>
	</div>
	<div class="card__body">
		<<?php echo tag_escape( $sonnet_tattooua_heading ); ?> class="card__title">
			<a href="<?php echo esc_url( get_permalink( $sonnet_tattooua_post ) ); ?>"><?php echo sonnet_tattooua_post_title( $sonnet_tattooua_post ); // Escaped inside. ?></a>
		</<?php echo tag_escape( $sonnet_tattooua_heading ); ?>>
		<?php if ( has_excerpt( $sonnet_tattooua_post ) ) : ?>
			<p class="card__excerpt"><?php echo esc_html( get_the_excerpt( $sonnet_tattooua_post ) ); ?></p>
		<?php endif; ?>
		<?php if ( 'grid' === $sonnet_tattooua_variant ) : ?>
			<p class="meta"><?php sonnet_tattooua_category_tag( $sonnet_tattooua_post ); ?> <?php sonnet_tattooua_posted_on( $sonnet_tattooua_post ); ?></p>
		<?php endif; ?>
	</div>
</article>
