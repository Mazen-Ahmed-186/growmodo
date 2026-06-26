<?php
/**
 * Front page template.
 *
 * @package Estatein
 */

get_header();

$features = [
    [
        'title' => 'Find Your Dream Home',
        'icon' => 'images/icons/dream-home.svg',
    ],
    [
        'title' => 'Unlock Property Value',
        'icon' => 'images/icons/property-value.svg',
    ],
    [
        'title' => 'Effortless Property Management',
        'icon' => 'images/icons/property-management.svg',
    ],
    [
        'title' => 'Smart Investments, Informed Decisions',
        'icon' => 'images/icons/investments.svg',
    ],
];

$properties = [
    [
        'title' => 'Seaside Serenity Villa',
        'description' => 'A stunning 4-bedroom, 3-bathroom villa in a peaceful suburban neighborhood.',
        'price' => '$550,000',
        'image' => 'images/properties/prop1.jpg',
        'meta' => [
    ['label' => '4-Bedroom', 'icon' => 'images/icons/bedroom.svg'],
    ['label' => '3-Bathroom', 'icon' => 'images/icons/bathroom.svg'],
    ['label' => 'Villa', 'icon' => 'images/icons/villa.svg'],
],
    ],
    [
        'title' => 'Metropolitan Haven',
        'description' => 'A chic and fully-furnished 2-bedroom apartment with panoramic city views.',
        'price' => '$550,000',
        'image' => 'images/properties/prop2.jpg',
    'meta' => [
    ['label' => '3-Bedroom', 'icon' => 'images/icons/bedroom.svg'],
    ['label' => '3-Bathroom', 'icon' => 'images/icons/bathroom.svg'],
    ['label' => 'Villa', 'icon' => 'images/icons/villa.svg'],
],
],
    [
        'title' => 'Rustic Retreat Cottage',
        'description' => 'An elegant 3-bedroom, 2.5-bathroom townhouse in a gated community.',
        'price' => '$550,000',
        'image' => 'images/properties/prop3.jpg',
        'meta' => ['3-Bedroom', '3-Bathroom', 'Villa'],
    ],
];

$testimonials = [
    [
        'title' => 'Exceptional Service!',
        'quote' => 'Our experience with Estatein was outstanding. Their team dedication and professionalism made finding our dream home a breeze. Highly recommended!',
        'name' => 'Wade Warren',
        'location' => 'USA, California',
        'avatar' => 'images/testimonials/test1.svg',
    ],
    [
        'title' => 'Efficient and Reliable',
        'quote' => 'Estatein provided us with top-notch service. They helped us sell our property quickly and at a great price. We could not be happier with the results.',
        'name' => 'Emelie Thomson',
        'location' => 'USA, Florida',
        'avatar' => 'images/testimonials/test2.svg',
    ],
    [
        'title' => 'Trusted Advisors',
        'quote' => 'The Estatein team guided us through the entire buying process. Their knowledge and commitment to our needs were impressive. Thank you for your support!',
        'name' => 'John Mars',
        'location' => 'USA, Nevada',
        'avatar' => 'images/testimonials/test3.svg',
    ],
];

$faqs = [
    [
        'question' => 'How do I search for properties on Estatein?',
        'answer' => 'Learn how to use our user-friendly search tools to find properties that match your criteria.',
    ],
    [
        'question' => 'What documents do I need to sell my property through Estatein?',
        'answer' => 'Find out about the necessary documentation for listing your property with us.',
    ],
    [
        'question' => 'How can I contact an Estatein agent?',
        'answer' => 'Discover the different ways you can get in touch with our experienced agents.',
    ],
];
?>

<section class="home-hero">
    <div class="home-hero__content">
        <div class="home-hero__copy">
            <h1>Discover Your Dream Property with Estatein</h1>
            <p>Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.</p>

            <div class="home-hero__actions">
                <a class="btn btn--secondary" href="<?php echo esc_url(home_url('/about')); ?>">Learn More</a>
                <a class="btn btn--primary" href="<?php echo esc_url(home_url('/properties')); ?>">Browse Properties</a>
            </div>

            <div class="stats-grid" aria-label="<?php esc_attr_e('Estatein statistics', 'estatein'); ?>">
                <div class="stat-card">
                    <strong>200+</strong>
                    <span>Happy Customers</span>
                </div>
                <div class="stat-card">
                    <strong>10k+</strong>
                    <span>Properties For Clients</span>
                </div>
                <div class="stat-card">
                    <strong>16+</strong>
                    <span>Years of Experience</span>
                </div>
            </div>
        </div>

        <div class="home-hero__visual">
            <img class="home-hero__building" src="<?php echo estatein_asset('images/containers/right-side-container.jpg'); ?>" alt="<?php esc_attr_e('Modern blue glass real estate building', 'estatein'); ?>" fetchpriority="high">
            <img class="home-hero__badge" src="<?php echo estatein_asset('images/containers/sub-container.png'); ?>" alt="" aria-hidden="true">
        </div>
    </div>
</section>

<section class="feature-strip" aria-label="<?php esc_attr_e('Estatein services overview', 'estatein'); ?>">
    <div class="feature-strip__grid">
        <?php foreach ($features as $feature) : ?>
            <a class="feature-card" href="<?php echo esc_url(home_url('/services')); ?>">
                <span class="feature-card__arrow" aria-hidden="true">
                    <img src="<?php echo estatein_asset('images/icons/arrow.svg'); ?>" alt="">
                </span>
                <span class="feature-card__icon">
                    <img src="<?php echo estatein_asset($feature['icon']); ?>" alt="" aria-hidden="true">
                </span>
                <span><?php echo esc_html($feature['title']); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--featured">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Featured Properties',
            'description' => 'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein. Click “View Details” for more information.',
            'action_label' => 'View All Properties',
            'action_url' => home_url('/properties'),
        ]);
        ?>

        <div class="card-grid card-grid--properties">
            <?php
            foreach ($properties as $property) {
                get_template_part('template-parts/components/property-card', null, [
                    'property' => $property,
                ]);
            }
            ?>
        </div>

        <div class="section-pagination">
            <span>01 of 60</span>
            <div class="section-pagination__buttons">
                <button type="button" aria-label="<?php esc_attr_e('Previous properties', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/left-arrow.svg'); ?>" alt="" aria-hidden="true">
                </button>
                <button type="button" aria-label="<?php esc_attr_e('Next properties', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/right-arrow.svg'); ?>" alt="" aria-hidden="true">
                </button>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'What Our Clients Say',
            'description' => 'Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.',
            'action_label' => 'View All Testimonials',
            'action_url' => '#',
        ]);
        ?>

        <div class="card-grid card-grid--testimonials">
            <?php
            foreach ($testimonials as $testimonial) {
                get_template_part('template-parts/components/testimonial-card', null, [
                    'testimonial' => $testimonial,
                ]);
            }
            ?>
        </div>

        <div class="section-pagination">
            <span>01 of 10</span>
            <div class="section-pagination__buttons">
                <button type="button" aria-label="<?php esc_attr_e('Previous properties', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/left-arrow.svg'); ?>" alt="" aria-hidden="true">
                </button>
                <button type="button" aria-label="<?php esc_attr_e('Next properties', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/right-arrow.svg'); ?>" alt="" aria-hidden="true">
                </button>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Frequently Asked Questions',
            'description' => 'Find answers to common questions about Estatein’s services, property listings, and the real estate process. We’re here to provide clarity and assist you every step of the way.',
            'action_label' => 'View All FAQ’s',
            'action_url' => '#',
        ]);
        ?>

        <div class="card-grid card-grid--faqs">
            <?php
            foreach ($faqs as $faq) {
                get_template_part('template-parts/components/faq-card', null, [
                    'faq' => $faq,
                ]);
            }
            ?>
        </div>

        <div class="section-pagination">
            <span>01 of 10</span>
            <div class="section-pagination__buttons">
                <button type="button" aria-label="<?php esc_attr_e('Previous properties', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/left-arrow.svg'); ?>" alt="" aria-hidden="true">
                </button>
                <button type="button" aria-label="<?php esc_attr_e('Next properties', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/right-arrow.svg'); ?>" alt="" aria-hidden="true">
                </button>
            </div>
        </div>
    </div>
</section>

<?php
get_template_part('template-parts/layout/cta');
get_footer();