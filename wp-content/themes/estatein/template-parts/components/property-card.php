<?php
/**
 * Property card component.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

$property = $args['property'] ?? [];
$title = $property['title'] ?? '';
$description = $property['description'] ?? '';
$price = $property['price'] ?? '';
$image = $property['image'] ?? '';
$meta = $property['meta'] ?? [];
?>

<article class="property-card">
    <?php if ($image) : ?>
        <img class="property-card__image" src="<?php echo estatein_asset($image); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
    <?php endif; ?>

    <div class="property-card__body">
        <h3><?php echo esc_html($title); ?></h3>

        <?php if ($description) : ?>
            <p><?php echo esc_html($description); ?> <a href="<?php echo esc_url(home_url('/properties')); ?>">Read More</a></p>
        <?php endif; ?>

        <?php if (!empty($meta)) : ?>
            <div class="property-card__meta">
                <?php foreach ($meta as $item) : ?>
                    <?php
                    $label = is_array($item) ? ($item['label'] ?? '') : $item;
                    $icon = is_array($item) ? ($item['icon'] ?? '') : '';
                    ?>

                    <span>
                        <?php if ($icon) : ?>
                            <img src="<?php echo estatein_asset($icon); ?>" alt="" aria-hidden="true">
                        <?php endif; ?>

                        <?php echo esc_html($label); ?>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="property-card__footer">
            <div>
                <span class="property-card__label">Price</span>
                <strong><?php echo esc_html($price); ?></strong>
            </div>

            <a class="btn btn--primary property-card__button" href="<?php echo esc_url(home_url('/properties')); ?>">
                View Property Details
            </a>
        </div>
    </div>
</article>