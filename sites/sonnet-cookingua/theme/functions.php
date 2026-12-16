<?php
/**
 * Sonnet Cooking: theme entry point.
 *
 * @package sonnet-cookingua
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/i18n.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/nav.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/frame-shortcode.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/hardening.php';
