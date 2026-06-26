<?php
/**
 * CTA section.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<section class="site-cta">
    <div class="container site-cta__inner">
        <div>
            <h2>Start Your Real Estate Journey Today</h2>
            <p>Your dream property is just a click away. Whether you’re looking for a new home, a strategic investment, or expert real estate advice, Estatein is here to assist you every step of the way.</p>
        </div>

        <a class="btn btn--primary" href="<?php echo esc_url(home_url('/properties')); ?>">
            Explore Properties
        </a>
    </div>
</section>