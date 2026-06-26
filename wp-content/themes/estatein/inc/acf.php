<?php
/**
 * ACF field groups.
 *
 * The theme works without ACF installed. If Advanced Custom Fields is active,
 * these field groups provide a more flexible content editing experience.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

function estatein_register_acf_field_groups(): void
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_estatein_property_details',
        'title' => 'Property Details',
        'fields' => [
            [
                'key' => 'field_estatein_property_price',
                'label' => 'Price',
                'name' => 'property_price',
                'type' => 'text',
                'instructions' => 'Example: $550,000',
                'required' => 0,
            ],
            [
                'key' => 'field_estatein_property_bedrooms',
                'label' => 'Bedrooms',
                'name' => 'property_bedrooms',
                'type' => 'number',
                'min' => 0,
                'step' => 1,
            ],
            [
                'key' => 'field_estatein_property_bathrooms',
                'label' => 'Bathrooms',
                'name' => 'property_bathrooms',
                'type' => 'number',
                'min' => 0,
                'step' => 1,
            ],
            [
                'key' => 'field_estatein_property_type',
                'label' => 'Property Type',
                'name' => 'property_type',
                'type' => 'select',
                'choices' => [
                    'villa' => 'Villa',
                    'apartment' => 'Apartment',
                    'cottage' => 'Cottage',
                    'townhouse' => 'Townhouse',
                ],
                'allow_null' => 1,
                'ui' => 1,
            ],
            [
                'key' => 'field_estatein_property_category_label',
                'label' => 'Category Label',
                'name' => 'property_category_label',
                'type' => 'text',
                'instructions' => 'Short label shown above the property title.',
            ],
            [
                'key' => 'field_estatein_property_build_year',
                'label' => 'Build Year',
                'name' => 'property_build_year',
                'type' => 'number',
                'min' => 1800,
                'max' => 2100,
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'property',
                ],
            ],
        ],
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
        'show_in_rest' => true,
    ]);

    acf_add_local_field_group([
        'key' => 'group_estatein_testimonial_details',
        'title' => 'Testimonial Details',
        'fields' => [
            [
                'key' => 'field_estatein_testimonial_client_name',
                'label' => 'Client Name',
                'name' => 'client_name',
                'type' => 'text',
            ],
            [
                'key' => 'field_estatein_testimonial_location',
                'label' => 'Client Location',
                'name' => 'client_location',
                'type' => 'text',
                'instructions' => 'Example: USA, California',
            ],
            [
                'key' => 'field_estatein_testimonial_rating',
                'label' => 'Rating',
                'name' => 'rating',
                'type' => 'number',
                'default_value' => 5,
                'min' => 1,
                'max' => 5,
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'testimonial',
                ],
            ],
        ],
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
        'show_in_rest' => true,
    ]);
}

add_action('acf/init', 'estatein_register_acf_field_groups');