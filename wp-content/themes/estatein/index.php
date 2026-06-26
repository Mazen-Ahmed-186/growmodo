<?php
/**
 * Fallback template.
 *
 * @package Estatein
 */

get_header();
?>

<section class="section">
    <div class="container">
        <h1><?php esc_html_e('Estatein', 'estatein'); ?></h1>
        <p><?php esc_html_e('Custom WordPress theme is active.', 'estatein'); ?></p>
    </div>
</section>

<?php
get_footer();