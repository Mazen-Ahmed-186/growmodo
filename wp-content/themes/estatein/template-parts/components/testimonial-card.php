<?php
/**
 * Testimonial card component.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

$testimonial = $args['testimonial'] ?? [];
$title = $testimonial['title'] ?? '';
$quote = $testimonial['quote'] ?? '';
$name = $testimonial['name'] ?? '';
$location = $testimonial['location'] ?? '';
$avatar = $testimonial['avatar'] ?? '';
?>

<article class="testimonial-card">
    <div class="testimonial-card__stars" aria-label="<?php esc_attr_e('Five star rating', 'estatein'); ?>">
        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
    </div>

    <h3><?php echo esc_html($title); ?></h3>
    <p><?php echo esc_html($quote); ?></p>

    <div class="testimonial-card__author">
        <?php if ($avatar) : ?>
            <img src="<?php echo estatein_asset($avatar); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
        <?php endif; ?>

        <div>
            <strong><?php echo esc_html($name); ?></strong>
            <span><?php echo esc_html($location); ?></span>
        </div>
    </div>
</article>