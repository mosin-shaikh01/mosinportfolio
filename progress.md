# MosinPortfolio Theme: Progress

- Repo: https://github.com/mosin-shaikh01/mosinportfolio (public, branch `main`)
- Local: http://localhost/mosinportfolio (WP 7.2, DB `mosinportfolio`, table prefix `ms_`, admin user `Dev-admin`)
- Theme path: `C:\xampp\htdocs\mosinportfolio\wp-content\themes\mosinportfolio` (this folder is the git repo)
- Brand assets (outside the repo): `C:\xampp\htdocs\mosinportfolio\design\` holds one 1024×1024 PNG (`Gemini_Generated_Image_bbr7uabbr7uabbr7.png`) showing the "MS" monogram's light and dark versions side by side (blue → teal gradient; the dark version's S ends in orange/amber). There is no SVG or separate file yet, and the image carries a Gemini sparkle watermark in the bottom-right corner, so use it as a reference only and never ship it.
- Code source (read-only): the webagency theme at `C:\xampp\htdocs\stt\wp-content\themes\webagency`. Copy from it and rename; **never edit it**.
- Plan: `C:\Users\admin\.claude\plans\now-i-want-to-functional-tulip-of-2435b5af-0f76-4dac-babe-10271dbff8e6.md`

## Current status
- **Current phase:** Phase 1 done (2026-12-10). **Next:** Phase 2 (layout shell + motion).
- MosinPortfolio theme is active (checked 2026-12-10).
- Active plugins: ACF (free) 6.8.13, Contact Form 7 6.2.6, Classic Editor 1.7.0. Akismet and Hello Dolly are installed but inactive.

## Next steps (start here)
- [ ] **Phase 2:** copy the vendor files (GSAP, Lenis), `motion.js` and `main.js` from webagency and rename them. Build `header.php` and `footer.php` using `mosinportfolio_site_logo()`. Add `layout.css`, `motion.css` and the light/dark toggle (the tokens already define `[data-theme="light"]`).
- [ ] When `header.php`/`footer.php` exist, switch `page-templates/template-styleguide.php` from its own document shell to `get_header()` / `get_footer()`.
- Styleguide page: http://localhost/mosinportfolio/styleguide/ (page ID 8, published on the local site only, noindex). Use it to check every phase's styling.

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
- [ ] **Phase 2: Layout shell + motion.** Copy and rename the vendor files (GSAP, Lenis), `motion.js` and `main.js` from webagency. Then `header.php`, `footer.php` (nav, full-screen menu, socials, "available for work" badge, CTA band), `layout.css`, `motion.css`, light/dark toggle, walker/widgets
- [ ] **Phase 3: Content model.** CPTs `project` (/projects/, taxonomy `project_type`), `experience`, `service`, `testimonial`; skills; ACF Local JSON + helpers (copied from webagency); Customizer (contact, socials, CV file, availability); demo-content script outside the repo
- [ ] **Phase 4: Home page.** Hero, about snippet, skills marquee, featured projects (horizontal pin), experience timeline (scrub line), services, testimonials, latest posts, contact CTA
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
