=== MosinPortfolio ===
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: one-column, custom-logo, custom-menu, featured-images, portfolio, translation-ready

A bold, dark, motion-rich classic theme for Mosin Shaikh's personal portfolio.

== Description ==

MosinPortfolio is a classic WordPress theme with a teal and amber design on a near-black ground (plus a light theme), smooth scrolling and GSAP scroll motion. It has:

* A home page with hero, about, skills marquee, stacked case studies, experience timeline, services, testimonials, latest posts and a contact panel.
* Projects at /projects/ with a project type filter (works without JavaScript) and full case study pages.
* About and Contact page templates (story, skills, experience and education timelines, CV download; Contact Form 7 form, details and FAQ).
* A blog: posts page, archives, search, single posts with share links, related posts and comments, and a 404 page.

All motion respects "prefers-reduced-motion", and all content is visible without JavaScript.

The theme registers its own content types (projects, experience, services, testimonials and the skill taxonomy), so it is meant for this one site and is not submitted to the WordPress.org theme directory.

== Installation ==

1. Copy the `mosinportfolio` folder to `wp-content/themes/` and activate it under Appearance > Themes.
2. Recommended plugins: Advanced Custom Fields (free) for the extra fields and Contact Form 7 for the contact form. The theme works without them.
3. Set Settings > Reading to a static front page and choose a posts page.
4. Assign menus to the Primary, Footer and Social locations under Appearance > Menus.
5. Fill in Appearance > Customize > Theme Options: home page copy and portrait, contact details, availability, call to action, social profiles and CV.
6. Give the About and Contact pages the "About" and "Contact" page templates.

== Frequently Asked Questions ==

= Where are the custom fields stored? =

As ACF Local JSON in `acf-json/`. Every field has a default in the theme, so pages stay complete when ACF is off.

= How do I colour words in a heading? =

Wrap them in asterisks in the Customizer or page fields, e.g. `I build *fast* websites`.

== Changelog ==

= 1.0.0 =
* First release.

== Copyright ==

MosinPortfolio WordPress Theme, Copyright (C) 2026 Mosin Shaikh.
MosinPortfolio is distributed under the terms of the GNU GPL v2 or later.

This theme bundles the following third-party resources:

GSAP 3.15.1 (gsap, ScrollTrigger, SplitText, Flip), https://gsap.com
License: GSAP Standard "no charge" license, https://gsap.com/standard-license

Lenis 1.3.30, https://github.com/darkroomengineering/lenis
License: MIT, see assets/vendor/lenis/LICENSE.txt

Bricolage Grotesque, Copyright 2022 The Bricolage Grotesque Project Authors
License: SIL Open Font License 1.1, see assets/fonts/OFL-Bricolage.txt

Figtree, Copyright 2022 The Figtree Project Authors
License: SIL Open Font License 1.1, see assets/fonts/OFL-Figtree.txt

Logo mark, favicons and all other images in assets/img/ are original work by the theme author, released under the GPL v2 or later.
