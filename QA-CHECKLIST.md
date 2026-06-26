# QA Checklist

## Browser Checks

Tested or intended to be tested in:

* Chrome
* Firefox
* Safari
* Edge

## Responsive Checks

Key breakpoints:

* Desktop: 1440px+
* Laptop: 1280px
* Tablet: 768px–1024px
* Mobile: 360px–430px

Pages to check:

* Home
* Properties
* Services
* About Us

## Functional Checks

* Header navigation links work.
* Active navigation state appears correctly.
* Mobile menu opens and closes.
* Announcement bar close button works.
* CTA buttons link to the correct pages.
* Search and filter UI renders correctly.
* Forms are labeled and visually usable.
* Footer subscription UI renders correctly.
* Social icons render correctly.
* Pagination arrows are centered and accessible.

## Visual Checks

* Typography uses Urbanist.
* Colors match the dark Estatein design language.
* Purple accent color is consistent.
* Cards have consistent borders and radius.
* Section spacing is consistent.
* CTA background images render correctly.
* Service abstract backgrounds render correctly.
* Hero images and decorative assets render correctly.
* Property cards match the Figma card structure.
* Testimonials align author data at the bottom.
* FAQ buttons align consistently.
* About process cards have isolated purple accent lines.

## Accessibility Checks

* All interactive controls are keyboard reachable.
* Mobile menu button has an accessible label.
* Form inputs have labels.
* Decorative icons use empty alt text or `aria-hidden`.
* Images that convey content have meaningful alt text.
* Sections use semantic headings.
* Color contrast is acceptable for primary text.

## WordPress Checks

* Theme activates successfully.
* Primary menu can be assigned.
* Pages render through their matching templates.
* Custom post types appear in the admin sidebar.
* Permalinks work after saving `Post name`.
* Theme does not require ACF to run.
* ACF fields appear if ACF is installed.

## Performance Checks

* No page builder is used.
* Assets are enqueued through WordPress APIs.
* JavaScript is minimal.
* Non-critical images use lazy loading.
* CSS is centralized in `assets/css/main.css`.
* No unnecessary external frontend libraries are loaded.
