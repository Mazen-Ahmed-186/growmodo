<?php
/**
 * About page template.
 *
 * @package Estatein
 */

get_header();

$values = [
    [
        'title' => 'Trust',
        'description' => 'Trust is the cornerstone of every successful real estate transaction.',
        'icon' => 'images/about/trust.svg',
    ],
    [
        'title' => 'Excellence',
        'description' => 'We set the bar high for ourselves. From the properties we list to the services we provide.',
        'icon' => 'images/about/excellence.svg',
    ],
    [
        'title' => 'Client-Centric',
        'description' => 'Your dreams and needs are at the center of our universe. We listen, understand.',
        'icon' => 'images/about/client-centric.svg',
    ],
    [
        'title' => 'Our Commitment',
        'description' => 'We are dedicated to providing you with the highest level of service, professionalism, and support.',
        'icon' => 'images/about/our-commitment.svg',
    ],
];

$achievements = [
    [
        'title' => '3+ Years of Excellence',
        'description' => 'With over 3 years in the industry, we’ve amassed a wealth of knowledge and experience, becoming a go-to resource for all things real estate.',
    ],
    [
        'title' => 'Happy Clients',
        'description' => 'Our greatest achievement is the satisfaction of our clients. Their success stories fuel our passion for what we do.',
    ],
    [
        'title' => 'Industry Recognition',
        'description' => 'We’ve earned the respect of our peers and industry leaders, with accolades and awards that reflect our commitment to excellence.',
    ],
];

$steps = [
    [
        'step' => 'Step 01',
        'title' => 'Discover a World of Possibilities',
        'description' => 'Your journey begins with exploring our carefully curated property listings. Use our intuitive search tools to filter properties based on your preferences, including location, type, size, and budget.',
    ],
    [
        'step' => 'Step 02',
        'title' => 'Narrowing Down Your Choices',
        'description' => 'Once you’ve found properties that catch your eye, save them to your account or make a shortlist. This allows you to compare and revisit your favorites as you make your decision.',
    ],
    [
        'step' => 'Step 03',
        'title' => 'Personalized Guidance',
        'description' => 'Have questions about a property or need more information? Our dedicated team of real estate experts is just a call or message away.',
    ],
    [
        'step' => 'Step 04',
        'title' => 'See It for Yourself',
        'description' => 'Arrange viewings of the properties you’re interested in. We’ll coordinate with the property owners and accompany you to ensure you get a firsthand look at your potential new home.',
    ],
    [
        'step' => 'Step 05',
        'title' => 'Making Informed Decisions',
        'description' => 'Before making an offer, our team will assist you with due diligence, including property inspections, legal checks, and market analysis. We want you to be fully informed and confident in your choice.',
    ],
    [
        'step' => 'Step 06',
        'title' => 'Getting the Best Deal',
        'description' => 'We’ll help you negotiate the best terms and prepare your offer. Our goal is to secure the property at the right price and on favorable terms.',
    ],
];

$team = [
    [
        'name' => 'Max Mitchell',
        'role' => 'Founder',
        'image' => 'images/about/member1.svg',
    ],
    [
        'name' => 'Sarah Johnson',
        'role' => 'Chief Real Estate Officer',
        'image' => 'images/about/member2.svg',
    ],
    [
        'name' => 'David Brown',
        'role' => 'Head of Property Management',
        'image' => 'images/about/member3.svg',
    ],
    [
        'name' => 'Michael Turner',
        'role' => 'Legal Counsel',
        'image' => 'images/about/member4.svg',
    ],
];

$clients = [
    [
        'since' => 'Since 2019',
        'name' => 'ABC Corporation',
        'domain' => 'Commercial Real Estate',
        'category' => 'Luxury Home Development',
        'quote' => 'Estatein’s expertise in finding the perfect office space for our expanding operations was invaluable. They truly understand our business needs.',
    ],
    [
        'since' => 'Since 2018',
        'name' => 'GreenTech Enterprises',
        'domain' => 'Commercial Real Estate',
        'category' => 'Retail Space',
        'quote' => 'Estatein’s ability to identify prime retail locations helped us expand our brand presence. They are a trusted partner in our growth.',
    ],
];
?>

<section class="about-hero section">
    <div class="container about-hero__layout">
        <div class="about-hero__copy">
            <img class="section-heading__stars" src="<?php echo estatein_asset('images/icons/stars.svg'); ?>" alt="" aria-hidden="true">

            <h1>Our Journey</h1>
            <p>Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary. Over the years, we’ve expanded our reach, forged valuable partnerships, and gained the trust of countless clients.</p>

            <div class="stats-grid about-hero__stats" aria-label="<?php esc_attr_e('Estatein statistics', 'estatein'); ?>">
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

        <div class="about-hero__image-wrap">
            <img src="<?php echo estatein_asset('images/about/about-home.jpg'); ?>" alt="<?php esc_attr_e('Miniature house held in hand', 'estatein'); ?>">
        </div>
    </div>
</section>

<section class="section about-values">
    <div class="container about-split">
        <div class="about-split__copy">
            <img class="section-heading__stars" src="<?php echo estatein_asset('images/icons/stars.svg'); ?>" alt="" aria-hidden="true">
            <h2>Our Values</h2>
            <p>Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.</p>
        </div>

        <div class="value-panel">
            <?php foreach ($values as $value) : ?>
                <article class="value-card">
                    <div class="value-card__header">
                        <span class="value-card__icon">
                            <img src="<?php echo estatein_asset($value['icon']); ?>" alt="" aria-hidden="true">
                        </span>
                        <h3><?php echo esc_html($value['title']); ?></h3>
                    </div>
                    <p><?php echo esc_html($value['description']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section about-achievements">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Our Achievements',
            'description' => 'Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.',
            'action_label' => '',
            'action_url' => '',
        ]);
        ?>

        <div class="achievement-grid">
            <?php foreach ($achievements as $achievement) : ?>
                <article class="achievement-card">
                    <h3><?php echo esc_html($achievement['title']); ?></h3>
                    <p><?php echo esc_html($achievement['description']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section about-process">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Navigating the Estatein Experience',
            'description' => 'At Estatein, we’ve designed a straightforward process to help you find and purchase your dream property with ease. Here’s a step-by-step guide to how it all works.',
            'action_label' => '',
            'action_url' => '',
        ]);
        ?>

        <div class="process-grid">
            <?php foreach ($steps as $item) : ?>
                <article class="process-card">
                    <div class="process-card__label">
                        <span><?php echo esc_html($item['step']); ?></span>
                    </div>
                    <div class="process-card__body">
                        <h3><?php echo esc_html($item['title']); ?></h3>
                        <p><?php echo esc_html($item['description']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section about-team">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Meet the Estatein Team',
            'description' => 'At Estatein, our success is driven by the dedication and expertise of our team. Get to know the people behind our mission to make your real estate dreams a reality.',
            'action_label' => '',
            'action_url' => '',
        ]);
        ?>

        <div class="team-grid">
            <?php foreach ($team as $member) : ?>
                <article class="team-card">
                    <div class="team-card__image-wrap">
                        <img src="<?php echo estatein_asset($member['image']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
                        <a class="team-card__social" href="#" aria-label="<?php echo esc_attr('Contact ' . $member['name']); ?>">
                            <img src="<?php echo estatein_asset('images/icons/twitter.svg'); ?>" alt="" aria-hidden="true">
                        </a>
                    </div>

                    <h3><?php echo esc_html($member['name']); ?></h3>
                    <p><?php echo esc_html($member['role']); ?></p>

                    <a class="team-card__hello" href="<?php echo esc_url(home_url('/contact')); ?>">
                        <span>Say Hello 👋</span>
                        <strong>➤</strong>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section about-clients">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Our Valued Clients',
            'description' => 'At Estatein, we have had the privilege of working with a diverse range of clients across various industries. Here are some of the clients we’ve had the pleasure of serving.',
            'action_label' => '',
            'action_url' => '',
        ]);
        ?>

        <div class="client-grid">
            <?php foreach ($clients as $client) : ?>
                <article class="client-card">
                    <div class="client-card__top">
                        <div>
                            <span><?php echo esc_html($client['since']); ?></span>
                            <h3><?php echo esc_html($client['name']); ?></h3>
                        </div>

                        <a class="btn btn--secondary" href="#">
                            Visit Website
                        </a>
                    </div>

                    <div class="client-card__meta">
                        <div>
                            <span>
                                <img src="<?php echo estatein_asset('images/about/domain.svg'); ?>" alt="" aria-hidden="true">
                                Domain
                            </span>
                            <strong><?php echo esc_html($client['domain']); ?></strong>
                        </div>

                        <div>
                            <span>
                                <img src="<?php echo estatein_asset('images/about/category.svg'); ?>" alt="" aria-hidden="true">
                                Category
                            </span>
                            <strong><?php echo esc_html($client['category']); ?></strong>
                        </div>
                    </div>

                    <div class="client-card__quote">
                        <span>What They Said 🤗</span>
                        <p><?php echo esc_html($client['quote']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="section-pagination">
            <span>01 of 10</span>
            <div class="section-pagination__buttons">
                <button type="button" aria-label="<?php esc_attr_e('Previous clients', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/left-arrow.svg'); ?>" alt="" aria-hidden="true">
                </button>
                <button type="button" aria-label="<?php esc_attr_e('Next clients', 'estatein'); ?>">
                    <img src="<?php echo estatein_asset('images/icons/right-arrow.svg'); ?>" alt="" aria-hidden="true">
                </button>
            </div>
        </div>
    </div>
</section>

<?php
get_template_part('template-parts/layout/cta');
get_footer();