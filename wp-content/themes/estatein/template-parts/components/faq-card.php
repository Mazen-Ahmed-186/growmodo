<?php
/**
 * FAQ card component.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

$faq = $args['faq'] ?? [];
$question = $faq['question'] ?? '';
$answer = $faq['answer'] ?? '';
?>

<article class="faq-card">
    <h3><?php echo esc_html($question); ?></h3>
    <p><?php echo esc_html($answer); ?></p>
    <a class="btn btn--secondary faq-card__button" href="#">Read More</a>
</article>