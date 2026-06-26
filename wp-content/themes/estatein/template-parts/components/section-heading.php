<?php
/**
 * Section heading component.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

$title = $args['title'] ?? '';
$description = $args['description'] ?? '';
$action_label = $args['action_label'] ?? '';
$action_url = $args['action_url'] ?? '';
?>

<div class="section-heading">
    <div class="section-heading__copy">
        <img class="section-heading__stars" src="<?php echo estatein_asset('images/icons/stars.svg'); ?>" alt="" aria-hidden="true">
        <?php if ($title) : ?>
            <h2><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if ($description) : ?>
            <p><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>

    <?php if ($action_label && $action_url) : ?>
        <a class="btn btn--secondary section-heading__action" href="<?php echo esc_url($action_url); ?>">
            <?php echo esc_html($action_label); ?>
        </a>
    <?php endif; ?>
</div>