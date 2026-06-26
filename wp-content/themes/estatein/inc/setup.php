<?php
/**
 * Theme setup.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

function estatein_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    register_nav_menus([
        'primary' => __('Primary Menu', 'estatein'),
        'footer_home' => __('Footer Home Links', 'estatein'),
        'footer_about' => __('Footer About Links', 'estatein'),
        'footer_properties' => __('Footer Properties Links', 'estatein'),
        'footer_services' => __('Footer Services Links', 'estatein'),
        'footer_contact' => __('Footer Contact Links', 'estatein'),
    ]);

    add_image_size('estatein_property_card', 600, 360, true);
}

add_action('after_setup_theme', 'estatein_theme_setup');