<?php
/**
 * Service card component.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

$service = $args['service'] ?? [];
$title = $service['title'] ?? '';
$description = $service['description'] ?? '';
$icon = $service['icon'] ?? '';
?>

<article class="service-card">
    <div class="service-card__header">
        <?php if ($icon) : ?>
            <span class="service-card__icon">
                <img src="<?php echo estatein_asset($icon); ?>" alt="" aria-hidden="true">
            </span>
        <?php endif; ?>

        <h3><?php echo esc_html($title); ?></h3>
    </div>

    <p><?php echo esc_html($description); ?></p>
</article>