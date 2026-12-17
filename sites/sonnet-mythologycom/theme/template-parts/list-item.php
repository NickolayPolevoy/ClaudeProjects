<?php
/**
 * One row of the "Latest" list: small picture, rubric label, headline, date.
 *
 * Args: post (WP_Post).
 *
 * @package sonnet-mythology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sonnet_mythology_post = get_post( $args['post'] ?? null );
if ( ! $sonnet_mythology_post ) {
	return;
}
?>
<li class="latest__item">
	<a class="latest__media media" href="<?php echo esc_url( get_permalink( $sonnet_mythology_post ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail( $sonnet_mythology_post ) ) {
			echo get_the_post_thumbnail(
				$sonnet_mythology_post,
				'sonnet-mythology-thumb',
				array(
					'alt'     => '',
					'loading' => 'lazy',
					'sizes'   => '92px',
				)
			);
		} else {
			echo sonnet_mythology_mark_svg( 28, 'mark media__placeholder' ); // Static markup.
		}
		?>
	</a>
	<div class="latest__text">
		<?php sonnet_mythology_category_tag( $sonnet_mythology_post ); ?>
		<h3 class="latest__title"><a href="<?php echo esc_url( get_permalink( $sonnet_mythology_post ) ); ?>"><?php echo sonnet_mythology_post_title( $sonnet_mythology_post ); // Escaped inside. ?></a></h3>
		<p class="byline"><?php sonnet_mythology_posted_on( $sonnet_mythology_post ); ?></p>
	</div>
</li>
