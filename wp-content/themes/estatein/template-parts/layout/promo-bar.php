<?php
/**
 * Promo bar.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="promo-bar" data-promo-bar>
    <div class="container promo-bar__inner">
        <p>✨Discover Your Dream Property with Estatein</p>
        <a href="<?php echo esc_url(home_url('/properties')); ?>">Learn More</a>
    </div>

    <button class="promo-bar__close" type="button" aria-label="<?php esc_attr_e('Dismiss announcement', 'estatein'); ?>" data-promo-close>
        <img src="<?php echo estatein_asset('images/icons/close.svg'); ?>" alt="" aria-hidden="true">
    </button>
</div>