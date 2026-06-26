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
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="site-shell">
    <?php get_template_part('template-parts/layout/promo-bar'); ?>
    <?php get_template_part('template-parts/layout/site-header'); ?>

    <main id="primary" class="site-main">