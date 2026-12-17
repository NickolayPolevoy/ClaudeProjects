<?php
/**
 * Home hero: one column on a dark band, site name and tagline as the H1, lead and a large search field.
 *
 * Args: title (array name/tagline), lead (string).
 *
 * @package scienceua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$scienceua_title = $args['title'] ?? array( 'name' => '', 'tagline' => '' );
$scienceua_lead  = (string) ( $args['lead'] ?? '' );
$scienceua_field = wp_unique_id( 'hero-search-' );
?>
<section class="hero">
	<svg class="hero__waves" viewBox="0 0 800 420" preserveAspectRatio="xMaxYMax slice" fill="none" stroke-linecap="round" aria-hidden="true" focusable="false">
		<path d="M0 300C80 180 160 180 240 300S400 420 480 300S640 180 720 300S800 360 800 300" stroke="#E4572E" stroke-width="3" opacity=".75"/>
		<path d="M0 250C60 170 120 170 180 250S300 330 360 250S480 170 540 250S660 330 720 250S800 200 800 250" stroke="#1496B8" stroke-width="3" opacity=".75"/>
		<circle cx="560" cy="150" r="90" stroke="#6FD0EA" stroke-width="1.5" opacity=".35"/>
		<ellipse cx="560" cy="150" rx="150" ry="52" stroke="#6FD0EA" stroke-width="1.5" opacity=".45" transform="rotate(-24 560 150)"/>
		<ellipse cx="560" cy="150" rx="150" ry="52" stroke="#FF8D68" stroke-width="1.5" opacity=".45" transform="rotate(36 560 150)"/>
		<circle cx="560" cy="150" r="9" fill="#fff"/>
		<circle cx="684" cy="102" r="5" fill="#FF8D68"/>
		<circle cx="452" cy="200" r="5" fill="#6FD0EA"/>
	</svg>
	<div class="wrap">
		<div class="hero__in">
			<h1>
				<b><?php echo scienceua_safe_title( $scienceua_title['name'] ); // Escaped inside. ?></b>
				<?php if ( '' !== $scienceua_title['tagline'] ) : ?>
					<span><?php echo scienceua_safe_title( $scienceua_title['tagline'] ); // Escaped inside. ?></span>
				<?php endif; ?>
			</h1>
			<?php if ( '' !== $scienceua_lead ) : ?>
				<p class="hero__lead"><?php echo scienceua_safe_title( $scienceua_lead ); // Escaped inside. ?></p>
			<?php endif; ?>
			<form role="search" method="get" class="find" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="<?php echo esc_attr( $scienceua_field ); ?>"><?php esc_html_e( 'Пошук по сайту', 'scienceua' ); ?></label>
				<input type="search" id="<?php echo esc_attr( $scienceua_field ); ?>" name="s" placeholder="<?php esc_attr_e( 'Запитайте, як це працює…', 'scienceua' ); ?>">
				<button type="submit"><?php esc_html_e( 'Знайти', 'scienceua' ); ?></button>
			</form>
		</div>
	</div>
</section>
