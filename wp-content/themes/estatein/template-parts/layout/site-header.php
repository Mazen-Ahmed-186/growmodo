<?php
/**
 * Site header.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<header class="site-header">
    <div class="container site-header__inner">
        <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Estatein home', 'estatein'); ?>">
            <img src="<?php echo estatein_asset('images/logo.svg'); ?>" alt="<?php esc_attr_e('Estatein', 'estatein'); ?>">
        </a>

        <button class="mobile-menu-toggle" type="button" aria-label="<?php esc_attr_e('Toggle navigation', 'estatein'); ?>" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="site-nav" aria-label="<?php esc_attr_e('Primary navigation', 'estatein'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'site-nav__list',
                'fallback_cb' => 'estatein_primary_menu_fallback',
            ]);
            ?>
        </nav>

        <a class="btn btn--secondary site-header__cta" href="<?php echo esc_url(home_url('/contact')); ?>">
            Contact Us
        </a>
    </div>
</header>