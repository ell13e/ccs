# CCS codebase guide

Where things live in the theme. Checked against the code on 23 December 2026. Update it when a main part moves.

## Basics

- **Type:** classic PHP WordPress theme with a `theme.json`. No build step. Text domain `ccs-wp-theme`.
- **Constants:** `THEME_VERSION`, `THEME_DIR`, `THEME_URL` (in `functions.php`).
- **Loading:** `functions.php` registers the autoloader (`inc/class-autoloader.php`) and requires the other files in order.
- **SEO** is a separate plugin, `../ccs-seo/`. Without it there are no descriptions, schema or old-site redirects.

## Folders

```
CCS/
├── assets/          css, js, images, fonts
├── bin/             qa.sh, build-release.py and other tools (not in the release)
├── design-system/   MASTER.md
├── docs/            guides, drafts, research (not in the release)
├── inc/             theme logic
├── page-templates/  one file per page type
├── reference/       planning material from the rebuild (not in the release)
├── template-parts/  sections shared by templates
└── *.php            header, footer, single, archive, search and 404 templates
```

## inc

| Area | Files |
|---|---|
| Setup, menus, styles and scripts | `theme-setup.php` |
| Contact details, header and footer helpers | `header-footer-helpers.php`, `menu-update.php`, `icons.php` |
| First-time setup and the setup screen | `class-theme-activation.php`, `admin/class-welcome-screen.php` |
| Editable wording | `home-content.php`, `customizer/class-theme-customizer.php` |
| One-time content changes | `content-updates.php`, `content-sections.php`, `data/*.json` |
| Services | `services-2026-11b.php`, `services-2026-11c.php`, `service-copy.php`, `service-guides.php` |
| Areas | `locations-2026-11.php`, `location-services.php`, `area-local-support.php` |
| Team | `team.php` |
| Costs and switching | `costs-page.php`, `switching.php` |
| Finding what fits | `care-finder.php`, `care-finder-email.php`, `care-finder-followups.php`, `care-chat.php`, `admin/class-care-finder-map.php` |
| News | `news-helpers.php`, `articles-2026-11.php`, `article-keelie-2026-11.php` |
| Links and addresses | `internal-links.php`, `short-addresses.php`, `old-site-redirects.php` |
| SEO details for the plugin | `seo-bridge.php` |
| Care guides, off the site | `care-guides-off.php`, `coming-soon.php`, `resource-downloads.php`, `resource-download-ajax.php` |
| Forms and enquiries | `forms.php`, `api/class-ccs-form-handlers.php`, `admin/class-enquiry-manager.php`, `admin/class-dashboard-widget.php`, `integrations/class-email-notifications.php` |
| Analytics | `integrations/class-analytics.php` |
| Post types, taxonomies and their fields | `post-types/`, `taxonomies/`, `custom-fields/` |
| Images | `theme-images.php`, `performance/class-image-optimization.php`, `performance/class-lazy-load.php` |
| Speed | `performance/class-critical-css.php`, `performance/class-cache-control.php`, `cli/` |
| Security and errors | `class-security.php`, `core/class-error-handler.php` |
| Appearance extras | `auto-dark.php`, `seasonal-snow.php` |
| Blocks and patterns | `blocks/`, `block-patterns.php` |

## Post types and taxonomies

- `service`, `location`, `enquiry`, `testimonial`, and `ccs_resource` (care guide downloads).
- `service_category`, `condition`, `location_area`, `ccs_resource_category`.

## Styles and scripts

All loaded from `ccs_theme_scripts()` in `inc/theme-setup.php`.

- **Every page:** `design-system.css`, `components.css`, `sections.css`, `header.css`, `footer.css`, `responsive.css`; `navigation.js`, `a11y-menu.js`, `video-embed.js`, `form-handler.js`.
- **Every page but the homepage:** `inner-pages.css`, `inner-pages.js`.
- **By page type:** `homepage.css`, `service-page.css`, `location-page.css`, `contact-page.css`, `current-vacancies.css`, `cost-estimator.js`, `interactive.js`.
- **Loaded by their own files:** `care-chat.*`, `snow.*`, and the admin styles and scripts.

## Where to look

| To change | Look in |
|---|---|
| Homepage sections | `page-templates/template-homepage.php`, `template-parts/home/` |
| A service page | `single-service.php`, `template-parts/service-body.php` |
| An area page | `single-location.php`; the list is `archive-location.php` |
| An article | `single.php`, `template-parts/article-body.php` |
| Header, menus, footer | `header.php`, `footer.php`, `inc/header-footer-helpers.php` |
| Contact page and forms | `page-templates/template-contact.php`, `inc/forms.php` |
| Colours, type and spacing | `design-system/MASTER.md`, `assets/css/design-system.css` |

## Checks

`bin/qa.sh` runs PHP syntax, the homepage copy test, the design audit, internal links and old-site redirects against the local preview. The GitHub workflow runs the same script, only when started by hand. There are no PHPUnit or browser tests, and no PHPCS rules. A full screen reader pass is still to do (`docs/LAUNCH-CHECKLIST.md`).
