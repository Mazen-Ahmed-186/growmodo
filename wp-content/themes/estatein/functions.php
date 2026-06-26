<?php
/**
 * Estatein theme bootstrap.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

define('ESTATEIN_THEME_VERSION', '1.0.0');
define('ESTATEIN_THEME_DIR', get_template_directory());
define('ESTATEIN_THEME_URI', get_template_directory_uri());

require_once ESTATEIN_THEME_DIR . '/inc/setup.php';
require_once ESTATEIN_THEME_DIR . '/inc/enqueue.php';
require_once ESTATEIN_THEME_DIR . '/inc/helpers.php';
require_once ESTATEIN_THEME_DIR . '/inc/custom-post-types.php';
require_once ESTATEIN_THEME_DIR . '/inc/acf.php';
require_once ESTATEIN_THEME_DIR . '/inc/seo.php';