# Sitemap & Build Tracker

> **Superseded, Nov 2026.** The redirects are built: see `inc/old-site-redirects.php`, which
> maps the old site's twenty addresses to the pages that exist on the new site
> (its addresses differ from the plan below). `bin/qa.sh` tests every one.

URL map for the rebuild. Live inventory below is the complete redirect source list from [page-sitemap.xml](https://www.continuitycareservices.co.uk/page-sitemap.xml) and [post-sitemap.xml](https://www.continuitycareservices.co.uk/post-sitemap.xml). Image counts are from Rank Math sitemap metadata (embedded images per URL).

**At launch vs final target:** `At launch` is the 301 destination on go-live day — always a P1 page that exists. `New URL` is the final destination once that page ships; update the redirect when the page goes live. Never 301 to a URL that does not exist yet.

## Live site inventory — every URL to redirect

| Old URL | Images | Last modified | At launch | New URL | Notes |
| --- | --- | --- | --- | --- | --- |
| `/` | 6 | 2025-08-04 | `/` | `/` | Homepage — slug unchanged |
| `/home/about-home-care-maidstone/` | 3 | 2025-08-04 | `/about-us/` | `/about-us/` | About hub (P1) |
| `/home/who-youll-meet/` | 5 | 2025-08-14 | `/about-us/` | `/about-us/our-story-and-values/` | Team content — `/about-us/` until story page ships (P2) |
| `/home/home-care-services-kent/` | 9 | 2025-08-14 | `/care-services/` | `/care-services/` | Only old services URL (P1) |
| `/home/care-careers-maidstone-kent/` | 2 | 2025-08-01 | `/careers/` | `/careers/` | Careers hub (P1) |
| `/home/contact-us/` | 0 | 2025-07-31 | `/contact/` | `/contact/` | Primary conversion page (P1) |
| `/home/resources/` | 0 | 2025-07-31 | `/` | `/advice-and-resources/` | P2 hub — no live parent; switch when advice hub ships |
| `/home/resources/faqs/` | 0 | 2025-07-31 | `/` | `/advice-and-resources/faqs/` | P2 — switch when FAQs page ships |
| `/home/resources/care-guides/` | 0 | 2025-07-31 | `/` | `/advice-and-resources/guides/` | P3 — switch when guides hub ships |
| `/home/resources/referral-information/` | 0 | 2025-07-31 | `/contact/` | `/contact/` | Nearest live P1 page (P1) |
| `/home/news-and-updates/` | 1 | 2025-10-09 | `/` | `/advice-and-resources/guides/` | Freshest old page (Oct 2025) — `/` at launch so it never dead-ends; switch when guides hub ships |
| `/home/privacy-policy/` | 0 | — | `/` | `/privacy-policy/` | P3 utility — switch when page ships |
| `/home/cookie-policy/` | 0 | 2025-08-04 | `/` | `/cookie-policy/` | P3 utility — switch when page ships |
| `/home/accessibility-statement/` | 0 | 2025-07-31 | `/` | `/accessibility-statement/` | P3 utility — switch when page ships |
| `/sitemap/` | 0 | 2025-07-31 | `/` | `/sitemap/` | P3 utility — switch if HTML sitemap kept |
| `/home/under-construction/` | 0 | 2025-08-01 | `/` | `/` | Placeholder — 410 acceptable alternative |
| `/proud-to-be-a-nurse-maidstone/` | 0 | 2025-08-23 | `/` | `/advice-and-resources/guides/` | P3 target — switch when guides hub ships |
| `/the-right-person-makes-the-difference/` | 0 | 2025-07-31 | `/about-us/our-care-philosophy/` | `/about-us/our-care-philosophy/` | Care philosophy (P1) |
| `/stay-safe-online-shopping-tips/` | 0 | 2025-07-28 | `/` | `/advice-and-resources/guides/` | P3 target — switch when guides hub ships |
| `/end-of-life-care-experience/` | 0 | 2025-07-28 | `/care-services/` | `/care-services/complex-and-continuing-care/` | P3 target — switch when complex care page ships |

**Total: 20 live URLs** (16 pages + 4 posts). Pages with embedded images (`home-care-services-kent` = 9, homepage = 6) will need media audit during migration.

---

## New site build tracker

Pages to build. Old URL column references the live inventory above; `—` means net-new with no legacy URL.

| Page | Section | Priority | Old URL | New URL |
| --- | --- | --- | --- | --- |
| Home | Home | P1 — Launch | `/` | `/` |
| About Us | About Us | P1 — Launch | `/home/about-home-care-maidstone/` | `/about-us/` |
| Quality & Safety | About Us | P1 — Launch | — | `/about-us/quality-and-safety/` |
| Our Story & Values | About Us | P2 — Phase 2 | `/home/who-youll-meet/` | `/about-us/our-story-and-values/` |
| Our Care Philosophy | About Us | P1 — Launch | — | `/about-us/our-care-philosophy/` |
| Our Care Services | Our Care Services | P1 — Launch | `/home/home-care-services-kent/` | `/care-services/` |
| Personal Care | Our Care Services | P1 — Launch | *(via services hub)* | `/care-services/personal-care/` |
| Home Help & Daily Care Visits | Our Care Services | P1 — Launch | *(via services hub)* | `/care-services/home-help-and-daily-care-visits/` |
| Companionship Care | Our Care Services | P1 — Launch | *(via services hub)* | `/care-services/companionship-care/` |
| Respite Care | Our Care Services | P2 — Phase 2 | *(via services hub)* | `/care-services/respite-care/` |
| Live-in Care | Our Care Services | P2 — Phase 2 | *(via services hub)* | `/care-services/live-in-care/` |
| Dementia Care | Our Care Services | P2 — Phase 2 | *(via services hub)* | `/care-services/dementia-care/` |
| Complex & Continuing Care | Our Care Services | P1 — Launch | *(via services hub)* | `/care-services/complex-and-continuing-care/` |
| How It Works | How It Works | P1 — Launch | — | `/how-it-works/` |
| Step 1 — Free Care Consultation | How It Works | P1 — Launch | — | `/how-it-works/free-care-consultation/` |
| Step 2 — Assessment & Carer Matching | How It Works | P2 — Phase 2 | — | `/how-it-works/assessment-and-carer-matching/` |
| Step 3 — Your Personalised Care Plan | How It Works | P2 — Phase 2 | — | `/how-it-works/personalised-care-plan/` |
| Areas We Cover | Areas We Cover | P1 — Launch | — | `/areas/` |
| Home Care in Maidstone | Areas We Cover | P1 — Launch | — | `/areas/maidstone/` |
| Home Care in West Malling | Areas We Cover | P1 — Launch | — | `/areas/west-malling/` |
| Home Care in Aylesford | Areas We Cover | P1 — Launch | — | `/areas/aylesford/` |
| Home Care in Snodland | Areas We Cover | P1 — Launch | — | `/areas/snodland/` |
| Home Care in Tonbridge | Areas We Cover | P1 — Launch | — | `/areas/tonbridge/` |
| Home Care in Tunbridge Wells | Areas We Cover | P1 — Launch | — | `/areas/tunbridge-wells/` |
| Home Care in Sevenoaks | Areas We Cover | P2 — Phase 2 | — | `/areas/sevenoaks/` |
| Home Care in Ashford | Areas We Cover | P2 — Phase 2 | — | `/areas/ashford/` |
| Home Care in Staplehurst | Areas We Cover | P2 — Phase 2 | — | `/areas/staplehurst/` |
| Home Care in Headcorn | Areas We Cover | P2 — Phase 2 | — | `/areas/headcorn/` |
| Home Care in Thanet (Margate & Ramsgate) | Areas We Cover | P2 — Phase 2 | — | `/areas/thanet/` |
| Home Care in Whitstable | Areas We Cover | P3 — Later | — | `/areas/whitstable/` |
| Home Care in Hythe | Areas We Cover | P3 — Later | — | `/areas/hythe/` |
| Home Care in Rye | Areas We Cover | P3 — Later | — | `/areas/rye/` |
| Surrounding Kent Towns (catch-all) | Areas We Cover | P2 — Phase 2 | — | `/areas/kent/` |
| Costs & Funding | Costs & Funding | P1 — Launch | — | `/costs-and-funding/` |
| Advice & Resources | Advice & Resources | P2 — Phase 2 | `/home/resources/` | `/advice-and-resources/` |
| FAQs | Advice & Resources | P2 — Phase 2 | `/home/resources/faqs/` | `/advice-and-resources/faqs/` |
| Guides & Articles | Advice & Resources | P3 — Later | `/home/resources/care-guides/` | `/advice-and-resources/guides/` |
| Careers / Join the Team | Careers | P1 — Launch | `/home/care-careers-maidstone-kent/` | `/careers/` |
| Why Work for CCS | Careers | P2 — Phase 2 | — | `/careers/why-work-for-ccs/` |
| Current Vacancies | Careers | P3 — Later | — | `/careers/vacancies/` |
| Training & Development | Careers | P3 — Later | — | `/careers/training-and-development/` |
| Contact | Contact | P1 — Launch | `/home/contact-us/` | `/contact/` |
| Footer / Utility Pages | Footer / Utility | P3 — Later | see inventory | `/privacy-policy/`, `/cookie-policy/`, `/accessibility-statement/` |

## Redirect rules at launch

1. **One 301 per old URL** — never chain. Use the `At launch` column on go-live day; the inventory table is the complete list.
2. **Never 301 to a URL that does not exist yet** — if `New URL` is P2 or P3, point `At launch` at the nearest live P1 ancestor (e.g. `/about-us/` for about children, `/care-services/` for service children) or `/` when no P1 parent exists (advice cluster, utility pages).
3. **Update redirects when pages ship** — when a P2/P3 page goes live, change its old URLs from the `At launch` target to the `New URL` column value.
4. **Services split** — `/home/home-care-services-kent/` → `/care-services/` only. Eight new service child URLs are net-new; link them internally, do not redirect the old URL to each one.
5. **Drop the `/home/` prefix** on all utility and content pages in new URLs.
6. **Under construction** — 410 Gone or 301 to `/`. Do not recreate.
