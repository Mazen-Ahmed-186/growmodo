<?php
/**
 * Custom post types and taxonomies.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

function estatein_register_property_post_type(): void
{
    $labels = [
        'name' => __('Properties', 'estatein'),
        'singular_name' => __('Property', 'estatein'),
        'menu_name' => __('Properties', 'estatein'),
        'name_admin_bar' => __('Property', 'estatein'),
        'add_new' => __('Add New', 'estatein'),
        'add_new_item' => __('Add New Property', 'estatein'),
        'edit_item' => __('Edit Property', 'estatein'),
        'new_item' => __('New Property', 'estatein'),
        'view_item' => __('View Property', 'estatein'),
        'search_items' => __('Search Properties', 'estatein'),
        'not_found' => __('No properties found.', 'estatein'),
        'not_found_in_trash' => __('No properties found in Trash.', 'estatein'),
    ];

    register_post_type('property', [
        'labels' => $labels,
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-building',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'has_archive' => false,
        'rewrite' => [
            'slug' => 'property',
            'with_front' => false,
        ],
    ]);
}

function estatein_register_testimonial_post_type(): void
{
    $labels = [
        'name' => __('Testimonials', 'estatein'),
        'singular_name' => __('Testimonial', 'estatein'),
        'menu_name' => __('Testimonials', 'estatein'),
        'add_new_item' => __('Add New Testimonial', 'estatein'),
        'edit_item' => __('Edit Testimonial', 'estatein'),
        'new_item' => __('New Testimonial', 'estatein'),
        'view_item' => __('View Testimonial', 'estatein'),
        'search_items' => __('Search Testimonials', 'estatein'),
        'not_found' => __('No testimonials found.', 'estatein'),
    ];

    register_post_type('testimonial', [
        'labels' => $labels,
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-format-quote',
        'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
        'has_archive' => false,
        'rewrite' => [
            'slug' => 'testimonial',
            'with_front' => false,
        ],
    ]);
}

function estatein_register_property_taxonomies(): void
{
    register_taxonomy('property_category', ['property'], [
        'labels' => [
            'name' => __('Property Categories', 'estatein'),
            'singular_name' => __('Property Category', 'estatein'),
        ],
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite' => [
            'slug' => 'property-category',
            'with_front' => false,
        ],
    ]);

    register_taxonomy('property_location', ['property'], [
        'labels' => [
            'name' => __('Property Locations', 'estatein'),
            'singular_name' => __('Property Location', 'estatein'),
        ],
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite' => [
            'slug' => 'property-location',
            'with_front' => false,
        ],
    ]);
}

function estatein_register_content_types(): void
{
    estatein_register_property_post_type();
    estatein_register_testimonial_post_type();
    estatein_register_property_taxonomies();
}

add_action('init', 'estatein_register_content_types');