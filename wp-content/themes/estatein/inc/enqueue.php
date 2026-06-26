<?php
/**
 * Asset loading.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

function estatein_enqueue_assets(): void
{
    wp_enqueue_style(
        'estatein-fonts',
        'https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'estatein-main',
        ESTATEIN_THEME_URI . '/assets/css/main.css',
        ['estatein-fonts'],
        ESTATEIN_THEME_VERSION
    );

    wp_enqueue_script(
        'estatein-main',
        ESTATEIN_THEME_URI . '/assets/js/main.js',
        [],
        ESTATEIN_THEME_VERSION,
        true
    );
}

add_action('wp_enqueue_scripts', 'estatein_enqueue_assets');