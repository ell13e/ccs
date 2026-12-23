# CCS theme and content guide

What is on the site, where its words live, and the facts to keep the same everywhere. Rewritten 23 December 2026. The February 2026 version was a setup list, and the theme now does that setup itself.

Launch steps are in `docs/LAUNCH-CHECKLIST.md`. Writing and design rules are in `CLAUDE.md`.

## Contact details

| Item | Value |
|---|---|
| Phone | 01622 809 881 |
| Email | office@continuitycareservices.co.uk |
| Address | The Maidstone Studios, New Cut Road, Maidstone, Kent ME14 5NZ |
| Office hours | Monday to Friday, 9am to 5pm |
| CQC | Location 1-2624556588, rated Good (report published 6 December 2023) |
| Name | Continuity of Care Services |
| Tagline | Your team. Your time. Your life. |

The theme reads the phone and email from `inc/header-footer-helpers.php`; both can be changed in the Customizer.

## Pages

| Page | Address |
|---|---|
| Home | `/` |
| Our services | `/services/`, with 20 service pages under it |
| Areas | `/areas/`, with 12 town pages under it |
| Costs and funding | `/costs-and-funding/` |
| Getting started | `/getting-started/` |
| Switch to us | `/switch-to-us/` |
| About us | `/about-us/` |
| Who you'll meet | `/who-youll-meet/`, with a page for each person |
| CQC and our care | `/cqc-and-our-care/` |
| Resources | `/resources/` |
| Finding what fits | `/resources/which-care/` |
| FAQs | `/resources/faqs/` |
| Referral information | `/resources/referral-information/` |
| News and updates | `/news-and-updates/` |
| Careers | `/careers/`, with professional development, current vacancies and working with us under it |
| Contact us | `/contact-us/` |
| Policies | `/privacy-policy/`, `/terms-and-conditions/`, `/accessibility-statement/`, `/cookies/` |

About us and Our services keep their original page names inside WordPress (`about-home-care-maidstone`, `home-care-services-kent`): see `inc/short-addresses.php`. The old site's addresses are in `inc/old-site-redirects.php`.

**Care guides** are off the site (`inc/care-guides-off.php`).

## Where the words live

| Words | Where to change them |
|---|---|
| Page, service, area and article text | WordPress, in each page's editor |
| Headings, buttons and short lines in the design | Customizer; the full list is in `inc/home-content.php` |
| Service pages' questions | Services → edit → FAQs box |
| Finding what fits: questions and results | `inc/care-finder.php` |
| Finding what fits: emails | `inc/care-finder-email.php`, `inc/care-finder-followups.php` (follow-ups are on hold) |
| Titles and descriptions for search | The SEO box on each page (CCS SEO plugin) |

### Starting text, and new versions of the theme

Every page, service, area and article starts from its own file in `inc/site-content/` (for example `page/faqs.php`). Titles, search descriptions, photos and the menus are in `inc/site-content/index.php`. A new site is filled in from those files once, when the theme is switched on.

After that the words, photos and menus belong to WordPress. Uploading a new version of the theme never changes them, and neither does switching the theme off and on. So:

- **On a site that is already running,** change words in WordPress. Editing a file in `inc/site-content/` does nothing there.
- **Before launch,** a wording change that should also be on a new site goes in its file too.
- **Something deleted by mistake** can be brought back in Appearance → CCS Theme Setup with the matching "Populate" button. It adds what is missing and leaves existing pages alone. "Populate menus & settings" puts the menus back to the starting ones, and "Reset Demo Content" deletes and recreates everything, so don't use either on the live site without a backup.

Don't write one-time update code to change wording: that grew to thousands of lines by Dec 2026 and was removed. The setup code is `inc/class-theme-activation.php`.

### Service pages

Edit the page in Services. The theme lays the text out like this:

- the first heading and the text under it open the page, beside the photo;
- a heading with a bulleted list becomes a panel (bold words at the start of a bullet become its title);
- a heading with only text goes under "Good to know".

The questions are in the FAQs box on the same screen.

## Team

The list on Who you'll meet comes from `inc/team.php`, which is the one to keep up to date. It also records who has left, or isn't featured, and must not appear on the site.

| Name | Role |
|---|---|
| Victoria Walker | Registered Manager |
| Amanda Carter | General Manager |
| Nikki Mackay | Senior Clinical Manager |
| Keelie Varney | Care Manager |
| Shayna-Rae Fuller | Field Care Supervisor |
| Jacqueline Ellis | Field Care Supervisor |
| Magdalena Zoledz | Recruitment Coordinator |

Bios still needed are in `docs/TEAM-BIOS-NEEDED.md`.

## Forms

Every form on the site saves to **Enquiries** in WordPress and sends an email (`inc/api/class-ccs-form-handlers.php`, `inc/integrations/class-email-notifications.php`). No form plugin is needed. Job applications go through the CV Minder portal on Current vacancies.

## Social accounts

- Facebook Messenger: https://m.me/821174384562849
- Instagram: http://instagram.com/continuityofcareservices/
- LinkedIn: http://linkedin.com/company/continuitycareservices
- Threads: https://www.threads.com/@continuityofcareservices

## Installing

Build both zips with `python3 bin/build-release.py`, then follow launch day in `docs/LAUNCH-CHECKLIST.md`. Activating the theme creates the pages, services, areas and menus. The CCS SEO plugin is needed too.
