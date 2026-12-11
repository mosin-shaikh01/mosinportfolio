# MosinPortfolio

A bold, dark, motion-rich classic WordPress theme for Mosin Shaikh's personal portfolio.

- **Status:** 1.0.0, released. The build history and decisions are in [`progress.md`](progress.md).
- **Requires:** WordPress 6.5+, PHP 8.0+. Advanced Custom Fields (free) and Contact Form 7 are recommended.
- **Stack:** classic PHP templates, vanilla CSS/JS with no build step, vendored GSAP + Lenis.

## Local setup
1. The theme lives in `wp-content/themes/mosinportfolio/` of the local install at http://localhost/mosinportfolio.
2. Activate **MosinPortfolio** under Appearance → Themes.
3. Optional demo content (kept outside this repo): from the WordPress root run
   `php C:/tools/wp-cli/wp-cli.phar eval-file tools/demo-content.php` (add `remove` to delete it again).

## Content model
- **Projects** (`/projects/`, filtered by **Project Types**), **Experience** (work + education timeline), **Services**, **Testimonials**, and **Skills** (a taxonomy shared by projects and experience).
- Fields are ACF Local JSON in `acf-json/`. Templates read them through `inc/acf-helpers.php` and `inc/content.php`, so the site still works with ACF switched off.
- Global settings: Appearance → Customize → Theme Options (contact details, availability badge, call to action, social profiles, CV).

## Templates
- `front-page.php` (home sections in `template-parts/home/`), `archive-project.php` + `taxonomy-project_type.php`, `single-project.php`
- Page templates: About, Contact, Styleguide (`page-templates/`)
- Blog: `home.php`, `archive.php`, `search.php`, `single.php`, `comments.php`, `page.php`, `404.php`, `index.php`

## Translations
`languages/mosinportfolio.pot` is generated with
`php C:/tools/wp-cli/wp-cli.phar i18n make-pot . languages/mosinportfolio.pot --exclude=assets/vendor,acf-json` (run it in the theme folder).

## Credits
GSAP 3.15.1 (GSAP Standard licence), Lenis 1.3.30 (MIT), Bricolage Grotesque and Figtree (SIL OFL 1.1). Details in `readme.txt` and `assets/vendor/README.md`.

## Licence
GNU GPL v2 or later. Copyright (C) 2026 Mosin Shaikh.
