<?php
/**
 * The flagship: a large picture, rubric label, headline, excerpt and byline.
 *
 * Args: post (WP_Post). The first picture of the page: no lazy loading, high fetch priority.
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
$sonnet_mythology_author = (int) $sonnet_mythology_post->post_author;
?>
<article class="flagship">
	<a class="flagship__media media" href="<?php echo esc_url( get_permalink( $sonnet_mythology_post ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail( $sonnet_mythology_post ) ) {
			echo get_the_post_thumbnail(
				$sonnet_mythology_post,
				'sonnet-mythology-lead',
				array(
					'alt'           => sonnet_mythology_thumbnail_alt( $sonnet_mythology_post ),
					'loading'       => false,
					'fetchpriority' => 'high',
					'sizes'         => '(min-width: 1041px) 720px, 100vw',
				)
			);
		} else {
			echo sonnet_mythology_mark_svg( 64, 'mark media__placeholder' ); // Static markup.
		}
		?>
	</a>
	<?php sonnet_mythology_category_tag( $sonnet_mythology_post ); ?>
	<h2 class="flagship__title"><a href="<?php echo esc_url( get_permalink( $sonnet_mythology_post ) ); ?>"><?php echo sonnet_mythology_post_title( $sonnet_mythology_post ); // Escaped inside. ?></a></h2>
	<?php if ( has_excerpt( $sonnet_mythology_post ) ) : ?>
		<p class="flagship__excerpt"><?php echo esc_html( get_the_excerpt( $sonnet_mythology_post ) ); ?></p>
	<?php endif; ?>
	<p class="byline">
		<a href="<?php echo esc_url( get_author_posts_url( $sonnet_mythology_author ) ); ?>" rel="author"><?php echo sonnet_mythology_safe_title( (string) get_the_author_meta( 'display_name', $sonnet_mythology_author ) ); // Escaped inside. ?></a>
		<span aria-hidden="true">&middot;</span>
		<?php sonnet_mythology_posted_on( $sonnet_mythology_post ); ?>
	</p>
</article>
