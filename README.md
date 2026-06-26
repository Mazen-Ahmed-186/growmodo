# Estatein WordPress Theme — Growmodo Assessment

Custom WordPress theme built from the Estatein Figma design for the Growmodo technical assessment.

## Overview

This project implements a custom WordPress theme using WordPress-native theme development practices. The theme focuses on design fidelity, responsive layouts, reusable template parts, clean asset loading, semantic HTML, accessibility basics, performance-conscious implementation, and extensibility for CMS-managed content.

The implementation includes the following pages:

* Home
* Properties
* Services
* About Us

The Contact page is intentionally not implemented as a full page because the assessment brief notes that completing the entire website is not expected within the timebox. Contact links and form UI are included where relevant.

## Tech Stack

* WordPress
* PHP
* HTML5
* CSS3
* Vanilla JavaScript
* Docker Compose
* MariaDB
* Advanced Custom Fields-ready structure

## Local Setup

### Requirements

* Docker Desktop
* Git
* Browser

### Run Locally

Clone the repository and start the environment:

```bash
docker compose up -d
```

Open WordPress:

```txt
http://localhost:8080
```

Open WordPress admin page:

```txt
http://localhost:8080/wp-admin/
```

Open phpMyAdmin:

```txt
http://localhost:8081
```

Database credentials are defined in `docker-compose.yml`.

### WordPress Setup

After WordPress starts:

1. Complete the WordPress installation.
2. Go to `Appearance → Themes`.
3. Activate the `Estatein` theme.
4. Go to `Settings → Permalinks`.
5. Select `Post name`.
6. Save changes.
7. Create these pages:

   * Home
   * About Us with slug `about`
   * Properties with slug `properties`
   * Services with slug `services`
8. Set the homepage from `Settings → Reading` if needed.
9. Create a primary menu from `Appearance → Menus` and assign it to `Primary Menu`.

## Theme Structure

```txt
wp-content/themes/estatein/
  assets/
    css/
      main.css
    js/
      main.js
    images/
  inc/
    setup.php
    enqueue.php
    helpers.php
    custom-post-types.php
    acf.php
    seo.php
  template-parts/
    components/
    layout/
    sections/
  front-page.php
  page-about.php
  page-properties.php
  page-services.php
  index.php
  header.php
  footer.php
  functions.php
  style.css
```

## WordPress Features Implemented

### Custom Theme

The website is implemented as a custom WordPress theme. It does not use Elementor, Divi, a starter theme, or a page builder.

### Reusable Template Parts

The theme uses reusable template parts for:

* Header
* Footer
* CTA section
* Section headings
* Property cards
* Testimonial cards
* FAQ cards
* Service cards

### Custom Post Types

The theme registers the following custom post types:

* `property`
* `testimonial`

It also registers property-related taxonomies:

* `property_category`
* `property_location`

These provide a CMS-ready foundation for extending the static assessment pages into fully dynamic WordPress-managed content.

### ACF Support

The theme includes guarded ACF local field group registration. If Advanced Custom Fields is installed, editors can manage structured fields for:

Property content:

* Price
* Bedrooms
* Bathrooms
* Property type
* Category label
* Build year

Testimonial content:

* Client name
* Client location
* Rating

The theme remains functional if ACF is not installed.

## SEO Implementation

The theme includes:

* WordPress `title-tag` support
* Page-level meta descriptions
* Open Graph metadata
* Twitter card metadata
* JSON-LD structured data
* Semantic HTML sections
* Descriptive image alt attributes
* Clean permalink support
* Proper heading hierarchy

## Accessibility Notes

Accessibility considerations include:

* Semantic HTML structure
* ARIA labels for navigation and controls
* Screen-reader-only labels where visual labels are not present
* Keyboard-friendly links and buttons
* Labeled form controls
* Accessible mobile menu toggle state
* Decorative images marked with empty alt text and `aria-hidden` where appropriate

## Performance Notes

Performance-conscious choices include:

* No page builder
* No large frontend framework
* Minimal vanilla JavaScript
* CSS-driven UI states
* Assets loaded through `wp_enqueue_style` and `wp_enqueue_script`
* Lazy loading for non-critical images
* Local image assets exported from Figma
* Reusable components to avoid duplicated markup

## Pages Implemented

### Home

Includes:

* Announcement bar
* Header/navigation
* Hero section
* Feature cards
* Featured properties
* Testimonials
* FAQ preview
* CTA section
* Footer

### Properties

Includes:

* Hero section
* Search bar
* Filter controls
* Property listing cards
* Inquiry form
* CTA section
* Footer

### Services

Includes:

* Hero section
* Feature cards
* Property selling services
* Property management services
* Investment advisory services
* CTA section
* Footer

### About Us

Includes:

* Hero/story section
* Statistics
* Values
* Achievements
* Process cards
* Team section
* Client cards
* CTA section
* Footer

## Assessment Trade-offs

The assessment brief notes that completing the full website within the timebox is unlikely. I prioritized:

1. Design fidelity on the main pages.
2. Clean custom theme structure.
3. Responsive implementation.
4. Reusable WordPress template parts.
5. WordPress-native extensibility through CPTs and ACF-ready fields.
6. SEO, accessibility, and performance foundations.

Some areas, such as fully dynamic CMS-managed page sections and real form submission handling, are intentionally left as extension points.
