<?php
/**
 * Services page template.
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

$selling_services = [
    [
        'title' => 'Valuation Mastery',
        'description' => 'Discover the true worth of your property with our expert valuation services.',
        'icon' => 'images/services/valuation.svg',
    ],
    [
        'title' => 'Strategic Marketing',
        'description' => 'Selling a property requires more than just a listing. It demands a strategic marketing approach.',
        'icon' => 'images/services/strategic.svg',
    ],
    [
        'title' => 'Negotiation Wizardry',
        'description' => 'Negotiating the best deal is an art, and our negotiation experts are masters of it.',
        'icon' => 'images/services/negotiation.svg',
    ],
    [
        'title' => 'Closing Success',
        'description' => 'A successful sale is not complete until the closing. We guide you through the intricate closing process.',
        'icon' => 'images/services/closing.svg',
    ],
];

$management_services = [
    [
        'title' => 'Tenant Harmony',
        'description' => 'Our Tenant Management services ensure that your tenants have a smooth and reducing vacancies.',
        'icon' => 'images/services/tenant.svg',
    ],
    [
        'title' => 'Maintenance Ease',
        'description' => 'Say goodbye to property maintenance headaches. We handle all aspects of property upkeep.',
        'icon' => 'images/services/maintenance.svg',
    ],
    [
        'title' => 'Financial Peace of Mind',
        'description' => 'Managing property finances can be complex. Our financial experts take care of rent collection.',
        'icon' => 'images/services/financial.svg',
    ],
    [
        'title' => 'Legal Guardian',
        'description' => 'Stay compliant with property laws and regulations effortlessly.',
        'icon' => 'images/services/legal.svg',
    ],
];

$investment_services = [
    [
        'title' => 'Market Insight',
        'description' => 'Stay ahead of market trends with our expert Market Analysis. We provide in-depth insights into real estate market conditions.',
        'icon' => 'images/services/market.svg',
    ],
    [
        'title' => 'ROI Assessment',
        'description' => 'Make investment decisions with confidence. Our ROI Assessment services evaluate the potential returns on your investments.',
        'icon' => 'images/services/roi.svg',
    ],
    [
        'title' => 'Customized Strategies',
        'description' => 'Every investor is unique, and so are their goals. We develop Customized Investment Strategies tailored to your specific needs.',
        'icon' => 'images/services/customized.svg',
    ],
    [
        'title' => 'Diversification Mastery',
        'description' => 'Diversify your real estate portfolio effectively. Our experts guide you in spreading your investments across various property types and locations.',
        'icon' => 'images/services/diversification.svg',
    ],
];
?>

<section class="services-hero">
    <div class="container">
        <div class="services-hero__copy">
            <h1>Elevate Your Real Estate Experience</h1>
            <p>Welcome to Estatein, where your real estate aspirations meet expert guidance. Explore our comprehensive range of services, each designed to cater to your unique needs and dreams.</p>
        </div>
    </div>
</section>

<section class="feature-strip feature-strip--services" aria-label="<?php esc_attr_e('Estatein services overview', 'estatein'); ?>">
    <div class="feature-strip__grid">
        <?php foreach ($features as $feature) : ?>
            <a class="feature-card" href="#services-content">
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

<section id="services-content" class="section services-block">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Unlock Property Value',
            'description' => 'Selling your property should be a rewarding experience, and at Estatein, we make sure it is. Our Property Selling Service is designed to maximize the value of your property, ensuring you get the best deal possible. Explore the categories below to see how we can help you at every step of your selling journey.',
            'action_label' => '',
            'action_url' => '',
        ]);
        ?>

        <div class="service-grid">
            <?php foreach (array_slice($selling_services, 0, 3) as $service) : ?>
                <?php get_template_part('template-parts/components/service-card', null, ['service' => $service]); ?>
            <?php endforeach; ?>

            <?php get_template_part('template-parts/components/service-card', null, ['service' => $selling_services[3]]); ?>

            <article class="service-banner-card">
                <div>
                    <h3>Unlock the Value of Your Property Today</h3>
                    <p>Ready to unlock the true value of your property? Explore our Property Selling Service categories and let us help you achieve the best deal possible for your valuable asset.</p>
                </div>

                <a class="btn btn--secondary" href="<?php echo esc_url(home_url('/contact')); ?>">
                    Learn More
                </a>
            </article>
        </div>
    </div>
</section>

<section class="section services-block">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Effortless Property Management',
            'description' => 'Owning a property should be a pleasure, not a hassle. Estatein’s Property Management Service takes the stress out of property ownership, offering comprehensive solutions tailored to your needs. Explore the categories below to see how we can make property management effortless for you.',
            'action_label' => '',
            'action_url' => '',
        ]);
        ?>

        <div class="service-grid">
            <?php foreach (array_slice($management_services, 0, 3) as $service) : ?>
                <?php get_template_part('template-parts/components/service-card', null, ['service' => $service]); ?>
            <?php endforeach; ?>

            <?php get_template_part('template-parts/components/service-card', null, ['service' => $management_services[3]]); ?>

            <article class="service-banner-card">
                <div>
                    <h3>Experience Effortless Property Management</h3>
                    <p>Ready to experience hassle-free property management? Explore our Property Management Service categories and let us handle the complexities while you enjoy the benefits of property ownership.</p>
                </div>

                <a class="btn btn--secondary" href="<?php echo esc_url(home_url('/contact')); ?>">
                    Learn More
                </a>
            </article>
        </div>
    </div>
</section>

<section class="section services-investment">
    <div class="container services-investment__layout">
        <div class="services-investment__intro">
            <img class="section-heading__stars" src="<?php echo estatein_asset('images/icons/stars.svg'); ?>" alt="" aria-hidden="true">

            <h2>Smart Investments, Informed Decisions</h2>
            <p>Building a real estate portfolio requires a strategic approach. Estatein’s Investment Advisory Service empowers you to make smart investments and informed decisions.</p>

            <article class="investment-cta-card">
                <h3>Unlock Your Investment Potential</h3>
                <p>Explore our Property Management Service categories and let us handle the complexities while you enjoy the benefits of property ownership.</p>
                <a class="btn btn--secondary" href="<?php echo esc_url(home_url('/contact')); ?>">
                    Learn More
                </a>
            </article>
        </div>

        <div class="investment-service-grid">
            <?php foreach ($investment_services as $service) : ?>
                <?php get_template_part('template-parts/components/service-card', null, ['service' => $service]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
get_template_part('template-parts/layout/cta');
get_footer();