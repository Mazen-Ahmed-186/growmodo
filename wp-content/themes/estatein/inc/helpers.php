<?php
/**
 * Theme helper functions.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

function estatein_asset(string $path): string
{
    return esc_url(ESTATEIN_THEME_URI . '/assets/' . ltrim($path, '/'));
}

function estatein_get_nav_items(string $location): array
{
    $locations = get_nav_menu_locations();

    if (empty($locations[$location])) {
        return [];
    }

    $menu = wp_get_nav_menu_object($locations[$location]);

    if (!$menu) {
        return [];
    }

    return wp_get_nav_menu_items($menu->term_id) ?: [];
}

function estatein_primary_menu_fallback(): void
{
    $items = [
        [
            'label' => 'Home',
            'url' => home_url('/'),
            'active' => is_front_page(),
        ],
        [
            'label' => 'About Us',
            'url' => home_url('/about'),
            'active' => is_page('about'),
        ],
        [
            'label' => 'Properties',
            'url' => home_url('/properties'),
            'active' => is_page('properties'),
        ],
        [
            'label' => 'Services',
            'url' => home_url('/services'),
            'active' => is_page('services'),
        ],
    ];
    ?>

    <ul class="site-nav__list">
        <?php foreach ($items as $item) : ?>
            <li class="<?php echo $item['active'] ? 'current-menu-item current_page_item' : ''; ?>">
                <a href="<?php echo esc_url($item['url']); ?>">
                    <?php echo esc_html($item['label']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php
}