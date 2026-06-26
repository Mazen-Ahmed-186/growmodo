<?php
/**
 * Basic SEO helpers.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

function estatein_get_meta_description(): string
{
    if (is_front_page()) {
        return 'Estatein helps buyers, sellers, and investors discover premium real estate opportunities with expert guidance.';
    }

    if (is_page('properties')) {
        return 'Explore Estatein’s curated property listings and find real estate opportunities that match your goals.';
    }

    if (is_page('services')) {
        return 'Discover Estatein’s real estate services, including property selling, management, valuation, and investment advisory.';
    }

    if (is_page('about')) {
        return 'Learn about Estatein’s journey, values, team, achievements, and commitment to modern real estate experiences.';
    }

    if (is_singular()) {
        $excerpt = get_the_excerpt();

        if ($excerpt) {
            return wp_strip_all_tags($excerpt);
        }
    }

    return get_bloginfo('description') ?: 'Estatein real estate website.';
}

function estatein_output_meta_tags(): void
{
    $description = estatein_get_meta_description();
    $title = wp_get_document_title();
    $url = home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));

    ?>
    <meta name="description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:type" content="<?php echo is_singular() ? 'article' : 'website'; ?>">
    <meta property="og:url" content="<?php echo esc_url($url); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <?php
}

add_action('wp_head', 'estatein_output_meta_tags', 5);

function estatein_output_json_ld(): void
{
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'RealEstateAgent',
        'name' => 'Estatein',
        'url' => home_url('/'),
        'description' => estatein_get_meta_description(),
        'areaServed' => 'United States',
        'sameAs' => [
            home_url('/'),
        ],
    ];

    if (is_page('properties')) {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Estatein Properties',
            'url' => home_url('/properties'),
            'description' => estatein_get_meta_description(),
        ];
    }

    ?>
    <script type="application/ld+json">
        <?php echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
    </script>
    <?php
}

add_action('wp_head', 'estatein_output_json_ld', 30);