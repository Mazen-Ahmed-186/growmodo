# Development Notes

## Approach

I approached the assessment as a custom WordPress theme build rather than a static HTML conversion. The theme is structured around WordPress conventions, reusable template parts, clean asset enqueueing, and CMS-ready extensibility.

The design was implemented with a focus on:

* High visual fidelity to the provided Figma design.
* Responsive layouts across desktop, tablet, and mobile.
* Reusable UI components.
* Maintainable CSS tokens for colors, spacing, borders, typography, and buttons.
* WordPress-native functionality where it adds value.

## Theme Architecture

The theme uses a lightweight modular structure:

* `functions.php` bootstraps the theme.
* `inc/setup.php` registers theme support and menus.
* `inc/enqueue.php` loads styles, fonts, and scripts properly.
* `inc/helpers.php` contains shared helper functions.
* `inc/custom-post-types.php` registers CMS content models.
* `inc/acf.php` registers optional ACF local field groups.
* `inc/seo.php` outputs basic SEO metadata and JSON-LD.
* `template-parts/` contains reusable components and layout sections.

This avoids overengineering while keeping the codebase maintainable and easy to extend.

## ACF Decision

ACF support is implemented defensively. The theme checks whether ACF is available before registering local field groups.

This means:

* The theme does not crash if ACF is not installed.
* The theme can be extended with structured CMS fields immediately when ACF is active.
* Static fallback content remains available for the assessment demo.

## Custom Post Type Decision

The `property` and `testimonial` custom post types are included to demonstrate how the theme can evolve from static assessment pages into a CMS-managed website.

In a production implementation, the property cards and testimonial sections would be powered by `WP_Query`, featured images, custom taxonomies, and ACF fields.

## SEO Decision

The theme includes basic SEO support directly in `inc/seo.php`. This includes meta descriptions, Open Graph tags, Twitter card metadata, and lightweight JSON-LD schema.

For a production build, this could be replaced or extended with a dedicated SEO plugin such as Yoast SEO or Rank Math, depending on the client's content workflow.

## Performance Decision

The implementation avoids page builders and heavy JavaScript. Most interactions are CSS-driven, with a small vanilla JavaScript file used for the mobile navigation and announcement bar dismissal.

Images are loaded from local theme assets, and non-critical images use lazy loading.

## Form Handling

The forms are implemented as accessible front-end UI components. Full backend submission handling was not implemented because the assessment primarily evaluates theme development, layout fidelity, and code quality.

In production, I would connect forms to one of the following depending on the client stack:

* A secure custom WordPress handler with nonce validation.
* Contact Form 7.
* Gravity Forms.
* WPForms.
* A CRM or marketing automation integration.

## Known Extension Points

Recommended next improvements:

1. Convert static property cards to dynamic `property` CPT queries.
2. Convert testimonials to dynamic `testimonial` CPT queries.
3. Add ACF fields for page sections.
4. Add real form submission handling.
5. Add archive and single templates for properties.
6. Add a Contact page.
7. Add image optimization pipeline or WebP exports.
8. Add deeper accessibility testing.
9. Add production SEO plugin integration if required.
