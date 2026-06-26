<?php
/**
 * Site footer.
 *
 * @package Estatein
 */

if (!defined('ABSPATH')) {
    exit;
}

$footer_columns = [
    [
        'title' => 'Home',
        'links' => ['Hero Section', 'Features', 'Properties', 'Testimonials', 'FAQ’s'],
    ],
    [
        'title' => 'About Us',
        'links' => ['Our Story', 'Our Works', 'How It Works', 'Our Team', 'Our Clients'],
    ],
    [
        'title' => 'Properties',
        'links' => ['Portfolio', 'Categories'],
    ],
    [
        'title' => 'Services',
        'links' => ['Valuation Mastery', 'Strategic Marketing', 'Negotiation Wizardry', 'Closing Success', 'Property Management'],
    ],
    [
        'title' => 'Contact Us',
        'links' => ['Contact Form', 'Our Offices'],
    ],
];

$socials = [
    ['label' => 'Facebook', 'icon' => 'images/icons/fb.svg'],
    ['label' => 'LinkedIn', 'icon' => 'images/icons/ig.svg'],
    ['label' => 'Twitter', 'icon' => 'images/icons/twitter.svg'],
    ['label' => 'YouTube', 'icon' => 'images/icons/yt.svg'],
];
?>

<footer class="site-footer">
    <div class="container site-footer__main">
        <div class="site-footer__brand">
            <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo estatein_asset('images/logo.svg'); ?>" alt="<?php esc_attr_e('Estatein', 'estatein'); ?>">
            </a>

            <form class="footer-subscribe" action="#" method="post">
                <label class="screen-reader-text" for="footer-email"><?php esc_html_e('Email address', 'estatein'); ?></label>
                <img src="<?php echo estatein_asset('images/icons/email.svg'); ?>" alt="" aria-hidden="true">
                <input id="footer-email" type="email" placeholder="Enter Your Email">
                <button type="submit" aria-label="<?php esc_attr_e('Subscribe', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/send.svg'); ?>" alt="" aria-hidden="true">
                </button>
            </form>
        </div>

        <nav class="site-footer__nav" aria-label="<?php esc_attr_e('Footer navigation', 'estatein'); ?>">
            <?php foreach ($footer_columns as $column) : ?>
                <div class="site-footer__column">
                    <h2><?php echo esc_html($column['title']); ?></h2>
                    <ul>
                        <?php foreach ($column['links'] as $link) : ?>
                            <li><a href="#"><?php echo esc_html($link); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </nav>
    </div>

    <div class="site-footer__bottom">
        <div class="container site-footer__bottom-inner">
            <div class="site-footer__legal">
                <span>@2023 Estatein. All Rights Reserved.</span>
                <a href="#">Terms & Conditions</a>
            </div>

            <div class="site-footer__socials">
                <?php foreach ($socials as $social) : ?>
                    <a href="#" aria-label="<?php echo esc_attr($social['label']); ?>">
                        <img src="<?php echo estatein_asset($social['icon']); ?>" alt="" aria-hidden="true">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>