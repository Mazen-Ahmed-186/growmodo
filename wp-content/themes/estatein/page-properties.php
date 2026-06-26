<?php
/**
 * Properties page template.
 *
 * @package Estatein
 */

get_header();

$properties = [
    [
        'title' => 'Seaside Serenity Villa',
        'category' => 'Coastal Escapes - Where Waves Beckon',
        'description' => 'Wake up to the soothing melody of waves. This beachfront villa offers.',
        'price' => '$1,250,000',
        'image' => 'images/properties/prop1.jpg',
    ],
    [
        'title' => 'Metropolitan Haven',
        'category' => 'Urban Oasis - Life in the Heart of the City',
        'description' => 'Immerse yourself in the energy of the city. This modern apartment in the heart.',
        'price' => '$650,000',
        'image' => 'images/properties/prop2.jpg',
    ],
    [
        'title' => 'Rustic Retreat Cottage',
        'category' => 'Countryside Charm - Escape to Nature’s Embrace',
        'description' => 'Find tranquility in the countryside. This charming cottage is nestled amidst rolling hills.',
        'price' => '$350,000',
        'image' => 'images/properties/prop3.jpg',
    ],
];

$filters = [
    'Location',
    'Property Type',
    'Pricing Range',
    'Property Size',
    'Build Year',
];
?>

<section class="properties-hero">
    <div class="container">
        <div class="properties-hero__copy">
            <h1>Find Your Dream Property</h1>
            <p>Welcome to Estatein, where your dream property awaits in every corner of our beautiful world. Explore our curated selection of properties, each offering a unique story and a chance to redefine your life. With categories to suit every dreamer, your journey starts here.</p>
        </div>

        <form class="property-search" action="#" method="get">
            <label class="screen-reader-text" for="property-search-input">Search for a property</label>

            <div class="property-search__bar">
                <input id="property-search-input" type="search" name="property_search" placeholder="Search For A Property">
                <button class="btn btn--primary" type="submit">
                    Find Property
                </button>
            </div>

            <div class="property-search__filters" aria-label="<?php esc_attr_e('Property filters', 'estatein'); ?>">
                <?php foreach ($filters as $filter) : ?>
                    <label class="filter-select">
                        <span><?php echo esc_html($filter); ?></span>
                        <select name="<?php echo esc_attr(sanitize_title($filter)); ?>">
                            <option value=""><?php echo esc_html($filter); ?></option>
                            <option value="option-1">Option 1</option>
                            <option value="option-2">Option 2</option>
                        </select>
                    </label>
                <?php endforeach; ?>
            </div>
        </form>
    </div>
</section>

<section class="section properties-showcase">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Discover a World of Possibilities',
            'description' => 'Our portfolio of properties is as diverse as your dreams. Explore the following categories to find the perfect property that resonates with your vision of home.',
            'action_label' => '',
            'action_url' => '',
        ]);
        ?>

        <div class="properties-showcase__grid">
            <?php foreach ($properties as $property) : ?>
                <article class="listing-card">
                    <img class="listing-card__image" src="<?php echo estatein_asset($property['image']); ?>" alt="<?php echo esc_attr($property['title']); ?>" loading="lazy">

                    <div class="listing-card__body">
                        <span class="listing-card__category">
                            <?php echo esc_html($property['category']); ?>
                        </span>

                        <h2><?php echo esc_html($property['title']); ?></h2>

                        <p>
                            <?php echo esc_html($property['description']); ?>
                            <a href="<?php echo esc_url(home_url('/properties')); ?>">Read More</a>
                        </p>

                        <div class="listing-card__footer">
                            <div>
                                <span class="listing-card__label">Price</span>
                                <strong><?php echo esc_html($property['price']); ?></strong>
                            </div>

                            <a class="btn btn--primary" href="<?php echo esc_url(home_url('/properties')); ?>">
                                View Property Details
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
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

<section class="section property-contact">
    <div class="container">
        <?php
        get_template_part('template-parts/components/section-heading', null, [
            'title' => 'Let’s Make it Happen',
            'description' => 'Ready to take the first step toward your dream property? Fill out the form below, and our real estate wizards will work their magic to find your perfect match. Don’t wait; let’s embark on this exciting journey together.',
            'action_label' => '',
            'action_url' => '',
        ]);
        ?>

        <form class="property-form" action="#" method="post">
            <div class="property-form__grid">
                <label class="form-field">
                    <span>First Name</span>
                    <input type="text" name="first_name" placeholder="Enter First Name">
                </label>

                <label class="form-field">
                    <span>Last Name</span>
                    <input type="text" name="last_name" placeholder="Enter Last Name">
                </label>

                <label class="form-field">
                    <span>Email</span>
                    <input type="email" name="email" placeholder="Enter your Email">
                </label>

                <label class="form-field">
                    <span>Phone</span>
                    <input type="tel" name="phone" placeholder="Enter Phone Number">
                </label>

                <label class="form-field">
                    <span>Preferred Location</span>
                    <select name="preferred_location">
                        <option value="">Select Location</option>
                        <option value="california">California</option>
                        <option value="florida">Florida</option>
                        <option value="nevada">Nevada</option>
                    </select>
                </label>

                <label class="form-field">
                    <span>Property Type</span>
                    <select name="property_type">
                        <option value="">Select Property Type</option>
                        <option value="villa">Villa</option>
                        <option value="apartment">Apartment</option>
                        <option value="cottage">Cottage</option>
                    </select>
                </label>

                <label class="form-field">
                    <span>No. of Bathrooms</span>
                    <select name="bathrooms">
                        <option value="">Select no. of Bathrooms</option>
                        <option value="1">1 Bathroom</option>
                        <option value="2">2 Bathrooms</option>
                        <option value="3">3 Bathrooms</option>
                    </select>
                </label>

                <label class="form-field">
                    <span>No. of Bedrooms</span>
                    <select name="bedrooms">
                        <option value="">Select no. of Bedrooms</option>
                        <option value="1">1 Bedroom</option>
                        <option value="2">2 Bedrooms</option>
                        <option value="3">3 Bedrooms</option>
                    </select>
                </label>

                <label class="form-field form-field--wide">
                    <span>Budget</span>
                    <select name="budget">
                        <option value="">Select Budget</option>
                        <option value="350000">$350,000+</option>
                        <option value="650000">$650,000+</option>
                        <option value="1000000">$1,000,000+</option>
                    </select>
                </label>

                <fieldset class="contact-method">
                    <legend>Preferred Contact Method</legend>

                    <label>
                        <img src="<?php echo estatein_asset('images/icons/phone.svg'); ?>" alt="" aria-hidden="true">
                        <span>Enter Your Number</span>
                        <input type="radio" name="contact_method" value="phone" checked>
                    </label>

                    <label>
                        <img src="<?php echo estatein_asset('images/icons/email-filled.svg'); ?>" alt="" aria-hidden="true">
                        <span>Enter Your Email</span>
                        <input type="radio" name="contact_method" value="email">
                    </label>
                </fieldset>

                <label class="form-field form-field--full">
                    <span>Message</span>
                    <textarea name="message" rows="6" placeholder="Enter your Message here."></textarea>
                </label>
            </div>

            <div class="property-form__footer">
                <label class="terms-field">
                    <input type="checkbox" name="terms">
                    <span>I agree with Terms of Use and Privacy Policy</span>
                </label>

                <button class="btn btn--primary" type="submit">
                    Send Your Message
                </button>
            </div>
        </form>
    </div>
</section>

<?php
get_template_part('template-parts/layout/cta');
get_footer();