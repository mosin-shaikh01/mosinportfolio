# MosinPortfolio Theme: Progress

- Repo: https://github.com/mosin-shaikh01/mosinportfolio (public, branch `main`)
- Local: http://localhost/mosinportfolio (WP 7.2, DB `mosinportfolio`, table prefix `ms_`, admin user `Dev-admin`)
- Theme path: `C:\xampp\htdocs\mosinportfolio\wp-content\themes\mosinportfolio` (this folder is the git repo)
- Brand assets (outside the repo): `C:\xampp\htdocs\mosinportfolio\design\` holds one 1024×1024 PNG (`Gemini_Generated_Image_bbr7uabbr7uabbr7.png`) showing the "MS" monogram's light and dark versions side by side (blue → teal gradient; the dark version's S ends in orange/amber). There is no SVG or separate file yet, and the image carries a Gemini sparkle watermark in the bottom-right corner, so use it as a reference only and never ship it.
- Code source (read-only): the webagency theme at `C:\xampp\htdocs\stt\wp-content\themes\webagency`. Copy from it and rename; **never edit it**.
- Plan: `C:\Users\admin\.claude\plans\now-i-want-to-functional-tulip-of-2435b5af-0f76-4dac-babe-10271dbff8e6.md`

## Current status
- **Current phase:** Phase 4 done (2026-12-11). **Next:** Phase 5 (projects).
- MosinPortfolio theme is active (checked 2026-12-10).
- Active plugins: ACF (free) 6.8.13, Contact Form 7 6.2.6, Classic Editor 1.7.0. Akismet and Hello Dolly are installed but inactive.

## Next steps (start here)
- [ ] **Phase 5:** `archive-project.php` (+ `taxonomy-project_type.php`) with a GSAP Flip filter by project type (Flip is registered as `gsap-flip`, not enqueued yet), and `single-project.php` as a case study (hero with tagline/role/client/year/links, stats via `mosinportfolio_project_stats()`, challenge/solution/result through `mosinportfolio_rich_field()`, gallery via `mosinportfolio_project_gallery()`, linked testimonial via `mosinportfolio_get_testimonials( $id )`, next project via `mosinportfolio_next_project()`). Reuse `template-parts/cards/project-card.php` and the `.project-card` styles in `sections.css` for the archive grid. The single case-study layout should follow https://novak.framer.ai/work/<slug> as a pattern reference (in our palette and type), as the home case studies now do.
- Reading settings are now a static front page: "Home" (empty page, `front-page.php` renders it) and "Blog" as the posts page. The demo script set this and `remove` puts "latest posts" back.
- Local demo data is loaded (`C:\xampp\htdocs\MosinPortfolio\tools\demo-content.php`, outside the repo): 6 projects (4 featured, each with a featured image and 3 gallery images), 4 project types, 15 skills, 3 jobs + 1 education entry, 4 services, 3 testimonials, About/Contact/Blog/Home pages, 3 blog posts with images, "Demo Primary" and "Demo Footer" menus, and Customizer placeholders (`hello@example.com`, location, LinkedIn/GitHub, a placeholder CV PDF). All names, companies and quotes are invented. Run the script with `remove` to delete all of it.
- Still needed from the user: photo (Customize → Theme Options → Home page → Portrait), bio (same section), real CV, real projects, experience history, real email/phone. Put contact details in Customize → Theme Options. The Phase 2 "Social" menu (real LinkedIn/GitHub) still overrides the Customizer social URLs locally.
- Single project, projects archive and type pages still fall back to `index.php` until Phase 5.

## Session rules (every phase)
1. Read this file first, then run `git pull`.
2. Do **only** the current phase.
3. At the end: run `php -l` on changed PHP files, check the site loads, update this file (status, checkboxes, decisions, next steps), commit and `git push`.
4. Run PHP with `C:\xampp\php\php.exe`. WP-CLI: `php C:\tools\wp-cli\wp-cli.phar` (run it from the install root).
5. Do not touch the webagency theme or the stt site.
6. Prefix everything with `mosinportfolio_` / `MOSINPORTFOLIO_`, and use the text domain `mosinportfolio`. When code is copied from webagency, `grep -ri webagency --exclude=progress.md` must return nothing.

## Phases
- [x] **Phase 0: Repo and scaffolding**
  - [x] `style.css` header, `functions.php` (loads `/inc`), `inc/setup.php`, `inc/enqueue.php`, placeholder `index.php`
  - [x] `.gitignore`, `.gitattributes` (LF), README, progress.md
  - [x] `C:\xampp\htdocs\mosinportfolio\CLAUDE.md` points new sessions to this file
  - [x] git init, remote `origin` → github.com/mosin-shaikh01/mosinportfolio, push `main`
  - [x] Activate the theme in wp-admin (user)
- [x] **Phase 1: Design system.** Palette + font pick with the user; `tokens.css`, `base.css`, `components.css`; self-hosted fonts; logo/monogram SVG and favicons redrawn by hand from the `design/` reference PNG (do not trace or ship the watermarked raster); styleguide page template; `inc/template-tags.php` (`_icon()`, `_button()`, `_site_logo()`)
- [x] **Phase 2: Layout shell + motion.** Copy and rename the vendor files (GSAP, Lenis), `motion.js` and `main.js` from webagency. Then `header.php`, `footer.php` (nav, full-screen menu, socials, "available for work" badge, CTA band), `layout.css`, `motion.css`, light/dark toggle, walker/widgets
- [x] **Phase 3: Content model.** CPTs `project` (/projects/, taxonomy `project_type`), `experience`, `service`, `testimonial`; skills; ACF Local JSON + helpers (copied from webagency); Customizer (contact, socials, CV file, availability); demo-content script outside the repo
- [x] **Phase 4: Home page.** Hero, about snippet, skills marquee, featured projects (horizontal pin), experience timeline (scrub line), services, testimonials, latest posts, contact CTA
- [ ] **Phase 5: Projects.** Archive with Flip filter, single case study, next project
- [ ] **Phase 6: About + Experience + Contact.** About template (story, skills, timeline, education, CV), contact template (CF7, details, socials, FAQ)
- [ ] **Phase 7: Blog.** `home.php`, archive, search, single, comments, 404, page
- [ ] **Phase 8: QA and release.** `php -l`, WP-CLI render with ACF on and off, browser sweep, keyboard, Lighthouse, Theme Check, screenshot, `.pot`, README/readme.txt, tag `v1.0.0`

## Design direction
- Bold dark with heavy GSAP scroll motion, a personal style that must not look like the STT/webagency site.
- Palette B, "teal + amber": ground `#0C1114` (teal-tinted near-black), teal `#2DD4BF`, amber `#F5A524`, the logo's blue `#4C7DFF` for glows and the logo only. Text on teal, amber and the gradient is dark (`--c-on-brand: #0C1114`). The primary button is amber and fills with teal on hover. The light theme swaps text accents to `#0F766E` / `#B45309` (AA on white).
- Fonts: Bricolage Grotesque (display, weight 200–800) + Figtree (body, 300–900, with italic). Self-hosted variable woff2 files, Latin subset, from Fontsource, with OFL licenses in `assets/fonts/`.
- Logo: `assets/img/mark.svg` (blue → teal, for light grounds) and `mark-dark.svg` (blue → teal → amber tip, for dark grounds). Both are a single 11-unit stroke on a 96×96 viewBox, drawn by hand. The site name is live text beside the mark, not part of the SVG. `favicon.svg` puts the dark mark on a rounded `#0C1114` square. The PNGs (`favicon-32`, `apple-touch-icon` 180, `site-icon-512`) were rendered from it with headless Edge and PHP GD.
- Motion must respect `prefers-reduced-motion`, and all content must be visible without JS.

## Decisions log
- 2026-12-10: separate WP install at `htdocs/mosinportfolio`. Classic theme, slug/text domain `mosinportfolio`, and the repo is the theme folder only.
- 2026-12-10: copy webagency's engine (vendor, motion/main JS, ACF helpers, nav walker, SEO, CF7, blog helpers) and rename it; give the theme a new design.
- 2026-12-10: sections are hero + about/bio, projects/case studies, experience timeline + services, blog, contact.
- 2026-12-10: ACF free (numbered fields, no repeaters), vanilla CSS/JS with no build step, Customizer for global settings.
- 2026-12-10: versioning starts at 1.0.0.
- 2026-12-10: setup check: theme active, Classic Editor in use, logo exists only as one watermarked reference PNG, so the SVG gets redrawn in Phase 1. Optional third accent: the amber tip on the dark logo.
- 2026-12-10: Phase 1 picks: palette B (teal + amber) and Bricolage Grotesque + Figtree. A and C/D were the alternatives (logo blue → teal with Space Grotesk + DM Sans; lime/Unbounded; coral/Fraunces).
- 2026-12-10: base.css, components.css and template-tags.php were copied from webagency and renamed (cyan → teal, violet → amber tokens). tokens.css is new. Radii are a little tighter than webagency's. Contact info and CTA helpers wait for Phase 3 (they need the Customizer).
- Known issue: `.text-outline` with Bricolage shows faint inner lines where the variable font's contours overlap. Avoid outlined text in large headings, or switch it to Figtree, when Phase 4 uses it.
- 2026-12-11: the user paused the plain-HTML portfolio brief and the `MosinPortfolio/` static folder; the theme's phases stay the plan. That folder and the `mosinportfolio-site` repo are kept as they are, not used.
- 2026-12-11: Phase 2 shell, with https://novak.framer.ai/ as the reference for patterns only (no copying). Header: logo | availability badge, short social labels ("Li / Gh"), email | amber CTA pair (round arrow + pill), theme toggle, "Menu" pill. The primary menu opens full screen at every width, with numbered rows, arrow buttons, and an aside with contact, socials and the CTA. Without JS it shows as a link bar. Below 30em the theme toggle moves into the menu. The header hides on scroll down and returns on scroll up.
- 2026-12-11: Footer is an inset rounded panel: big "Let's work together." call to action, three columns (Explore / Contact / Social, each replaceable by the footer-1..3 widget areas) and a bottom bar with Back to top. webagency's faded wordmark was dropped (too close to STT).
- 2026-12-11: No preloader and no page transitions. They were stripped from motion.js and motion.css for speed. Kept: GSAP + ScrollTrigger + SplitText + Lenis, reveals, split text, magnetic, cursor, parallax, counters, marquee. Storage keys are `mp-theme` (and the event prefix is `mosinportfolio:`).
- 2026-12-11: Fixed the Phase 1 known issue: `.text-outline` now uses `assets/fonts/bricolage-grotesque-800-outline.woff2`, a static Bricolage ExtraBold (opsz 96) with overlapping contours merged using fontTools (`varLib.instancer --remove-overlaps`), so outlined text has no inner lines.
- 2026-12-11: Checked with Playwright on Edge at 1440 and 360: no console errors, no horizontal scroll, header and footer targets ≥ 44px, menu focus trap + Escape, theme toggle and storage, reduced motion (nothing hidden, no cursor) and no-JS (link bar, nothing hidden).
- 2026-12-11: Phase 3 content model. `project` is public (`/projects/`, `/project-type/<slug>/`, archive shows all projects in menu_order then date). `experience`, `service` and `testimonial` have no front-end URLs. Skills are a **non-public taxonomy `skill`** shared by projects and experience, so a project's stack and a job's tools are the same terms; term fields hold group (frontend/backend/cms/design/tools), level (optional %), order and "in marquee".
- 2026-12-11: Experience covers both work and education (`experience_kind`), which saves a separate CPT for the About page's education list. Dates are ACF date pickers stored as `Ymd`; the timeline sorts by start date in PHP, shows "Mon YYYY – Present" when "Current" is on, and hides the End field while it is.
- 2026-12-11: Project fields: tagline, role, client, year, live + repo URLs, featured, accent colour, challenge/solution/result (WYSIWYG), 3 numbered result stats, 6 numbered gallery images (ACF free has no gallery or repeater). Card image = featured image. Field keys are `field_mp_<name>`, group keys `group_mosinportfolio_<type>`; `acf-json/` is generated, so edits made in wp-admin are written back there and must be committed.
- 2026-12-11: Customizer → Theme Options has five sections: Contact (email, phone, location), Availability, Call to action (+ footer band toggle), Social profiles (LinkedIn, GitHub, X, Instagram, Dribbble, Behance, YouTube) and CV (media control, PDF/Word only, + label). Templates read settings through `mosinportfolio_option()` and the helpers in template-tags.php. A menu in the `social` location wins over the Customizer social URLs (`mosinportfolio_social_nav()` renders either through the same walker; fallback items get no li id).
- 2026-12-11: Checked: `php -l` on all PHP; helpers give the same output with ACF on and skipped; WP-CLI render of /, /projects/, a project, a project type, /about/, /contact/ and /styleguide/ with E_ALL raised no theme notices (ACF on and off); Edge at 1440 and 390 showed no console errors and no horizontal scroll with the email now in the header; webagency is clean.
- 2026-12-11: Phase 4 home page. `front-page.php` loops over `mosinportfolio_home_sections()` (filterable) and loads `template-parts/home/<slug>.php`: hero, about, skills, projects, experience, services, testimonials, posts, contact. Each part returns early when it has no content. Styles live in the new `assets/css/sections.css` (already in the enqueue order between components and motion).
- 2026-12-11: Home copy is in Customize → Theme Options → **Home page** (`inc/home.php`): greeting, headline, intro, portrait, about heading and short bio. Wrapping words in `*asterisks*` colours them (`mosinportfolio_accent_text()`). Defaults are placeholder copy ("Hi, I'm Mosin Shaikh", "WordPress developer building *fast, custom* websites."). Other modules add Customizer defaults through the new `mosinportfolio_customizer_defaults` filter.
- 2026-12-11: Hero: greeting, split-word headline, intro, CTA pair + "See my work", a 4:5 portrait frame (the dark logo mark until a photo is set) with floating chips and the location pill, then counters for years (`mosinportfolio_years_of_experience()`), published projects and skills. The availability badge stays in the header only.
- 2026-12-11: The home page ends with its own contact panel (availability, email/phone/location, socials, CV), so `front-page.php` switches off the footer CTA band there.
- 2026-12-11: Featured projects use webagency's horizontal pin pattern (renamed `.home-projects`) and fall back to the latest projects when fewer than 3 are featured. New reusable cards: `template-parts/cards/project-card.php` (the project's accent colour tints the hover through `--accent`) and `cards/post-card.php` (category, date, read time).
- 2026-12-11: motion.js: `data-scrub-line="y"` draws a vertical line across its `[data-scrub-root]`, and every `[data-scrub-step]` inside gets `.is-reached` (it stays on until you scroll back above it). The experience timeline uses this: the rail fills teal → amber and the dots light up. Without JS or with reduced motion the rail is full and every dot is lit.
- 2026-12-11: Testimonials: the first quote is shown large and the next two sit side by side (max 3). Skills: two marquee rows running in opposite directions, with a plain list for screen readers.
- 2026-12-11: Checked: `php -l`; WP-CLI render of / with E_ALL raised no theme notices (ACF on and off, same output); Edge at 1440 and 390 showed no console errors and no horizontal scroll, the projects row pinned at 1440, and all 3 timeline steps were reached; with reduced motion and no JS nothing stays hidden; the light theme was checked by screenshot; webagency is clean.
- 2026-12-11: At the user's request the home "featured projects" now follows the case studies pattern on https://novak.framer.ai/ (layout pattern only, in our teal + amber and our fonts, with no copied copy or imagery). The section head is an uppercase "Case studies" title with a "(02) Featured work" eyebrow and an "All projects" CTA pair. Each project is a large card, image left (01, 02… outlined numbers), with an amber year pill, an uppercase title, a "type · first skill" line, the tagline and a "View case study" orb; the whole card is the link. From 48em the cards are `position: sticky` with a 1.25rem step, so they stack while you scroll, and motion.js `[data-stack]` shrinks and dims each covered card (scrub). Below 48em, and without JS, they are a plain list. The horizontal-pin code (`[data-horizontal]`) stays in motion.js but the home page no longer uses it.
- 2026-12-11: Also from the reference: home section eyebrows are numbered in page order, "(01) About me", "(02) Featured work"… (`mosinportfolio_home_eyebrow()`, `.eyebrow--num`). `mosinportfolio_cta_pair()` takes an optional third argument `array( 'label', 'url' )` for pairs that are not the main call to action.
