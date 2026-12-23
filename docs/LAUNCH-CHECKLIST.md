# Launch checklist

Pre-launch audit, 25 November 2026. Checked against the launch checklist and the Gemini pre-launch checklist. QA rerun and this list updated 23 December 2026.

## To sort before launch (23 December 2026)

- **Commit the current work** in the theme and the SEO plugin. The QA below ran on uncommitted files.
- **Rebuild both zips** and test them as a fresh install (launch day, step 0).
- **Approvals still marked as open in their own notes:** the care finder's urgent-help wording (`SAFEGUARDING-WORDING-FOR-APPROVAL.md`, which also needs the Kent and Medway council numbers), the service and area questions (`FAQ-DRAFTS-FOR-APPROVAL.md`), and bios for Amanda, Shayna-Rae and Jacqueline (`TEAM-BIOS-NEEDED.md`).

## Done and checked

- **Crawl:** all 66 sitemap URLs return 200. None is noindex, canonicals are correct, titles are unique, and each page has one h1.
- **Meta descriptions:** the 5 pages that were missing one now get one, taken from the page intro, the News page or the category.
- **robots.txt:** blocks /wp-admin/ only and lists the sitemap. The users sitemap is off.
- **Old-site redirects:** the old site's addresses reach their new page in one hop. Two with no successor, plus unknown `/home/...` addresses, answer 410 (gone) rather than sending people to the homepage. All of them are listed and editable under SEO → Redirects.
- **Structured data:** the JSON-LD is valid. The service and area schema now point at one shared organisation (@id), so Google no longer sees duplicates.
- **Rendering:** all content is in the HTML the server sends. Nothing depends on JavaScript.
- **QA (23 December 2026, on the local preview):** PHP syntax, the homepage copy test and all 93 internal links pass. Old-site redirects: 15 of 16 pass. The other, the old care guides address, now goes straight to Resources in the theme, but the SEO plugin saves its list once, so a site set up before 23 December keeps the old two-step version until it is edited under SEO → Redirects. A new install gets the right one. The design audit ran on 22 pages at 4 widths and only Maidstone is flagged. That is a false alarm: white service names on darkened photos, which the audit can't see. The vacancies page isn't in the audit.
- **Short addresses:** About us is at `/about-us/` and Our services at `/services/`. The long addresses redirect to them.
- **Care guides:** off the site. The page redirects to Resources and is out of the menus, search and the sitemap.
- **Analytics:** the site uses GA4 (G-9HNPQDC6QG) and nothing loads until the visitor accepts cookies. Form sends are recorded as generate_lead and thank-you visits as thank_you_page, each counted once.
- **Google Tag Manager:** the theme supports a container ID, set in Customizer → Analytics. It is consent-gated, and while it is on the theme does not load GA4 itself, so nothing is counted twice.

## GA4 settings (checked, not changed)

| Setting | Now | Recommended |
|---|---|---|
| Event data retention | 14 months (changed 27 Nov 2026) | Done |
| Internal traffic filter | Exists, but in **Testing** | Set it to **Active** once the office IP is defined in the data stream |
| Search Console link | None | Link it after Search Console is verified |

## Added before launch (now in the CCS SEO plugin)

- **AI search crawlers in robots.txt:** OAI-SearchBot, Claude-SearchBot and PerplexityBot are named and allowed, so AI answers can cite the site and link to it. The training bots (GPTBot, ClaudeBot, CCBot, Google-Extended) are left alone because blocking them is a business decision. To block any of them, tick them under SEO → Settings → AI crawlers.
- **IndexNow:** when a page or article is published, updated or taken down, Bing, Yandex, Seznam, Naver and Yep are told straight away. Google doesn't take part. It runs only on the live domain, never locally, on staging or when an SEO plugin is on. The key file is served at `/{key}.txt`.
- **llms.txt:** added in plugin 0.14.0, with plain-text copies of the pages for AI tools. Google says it doesn't use it, so it is an extra. The switch is in SEO → Settings.

## Launch day (your jobs)

0. Upload two zips, both built by `python3 bin/build-release.py` into the folder beside the theme: **ccs-theme-1.0.0.zip** (Appearance → Themes → Add new → Upload) and **ccs-seo-0.14.0.zip** (Plugins → Add new → Upload). Activating the theme switches the plugin on (without it: no descriptions, schema or old-site redirects). The zips of 27 Nov 2026 (plugin 0.5.1) were tested as a fresh install; the current ones, rebuilt since (theme 2 Dec, plugin 30 Nov), haven't been, and both are now out of date. What the 27 Nov test covered:
   - **Setup:** the plugin switched on, and every one-time update ran.
   - **No duplicates:** none, even with requests sent six at a time.
   - **Checks:** QA passed at all four widths; all 302 images and files load; links and old-site redirects pass.
   - **Validators:** schema.org reports 0 errors and 0 warnings; Google's Rich Results Test passes Local business and Organisation.
   - **Rebuild first:** both have changed since they were built, so rebuild and test again before uploading. Since 23 Dec 2026 there are no one-time updates: setup writes the final text straight from `inc/site-content/`.
1. In the Customizer, enter **GTM-TGWL555X**. Publish the GTM container first.
2. Send one test enquiry, then mark **generate_lead** as a key event in GA4.
3. Verify Search Console as a Domain property (a DNS TXT record), submit `/wp-sitemap.xml` and `/sitemap-images.xml`, then link it to GA4. Run SEO > SEO check once on the live site first: its page read fills the image sitemap with the photos the theme places. Then connect it in SEO > Search performance on the live site (about ten minutes: the steps are on that screen; publish the Google Cloud sign-in app so the connection doesn't lapse after 7 days). Figures appear a few days after Google starts showing the site.
   - In Search Console, open Settings > Search generative AI and check it says the site is **included** (the default). If it's excluded, the site can't appear in Google's AI answers.
4. Add the site to Bing Webmaster Tools (it can import from Search Console). After the first page update, check its IndexNow report to confirm pings are arriving.
5. Event data retention is set to 14 months (done 27 Nov 2026). From the office: search "what is my IP", add that address under the data stream's internal traffic rules, then set the Internal Traffic filter to Active. Check whether the office broadband keeps a fixed IP address.
6. Server: turn WP_DEBUG off, force HTTPS, and check HSTS.
   - Ask the host (and Cloudflare, if it's used) whether AI search crawlers are blocked. robots.txt allows OAI-SearchBot, Claude-SearchBot and PerplexityBot, but a firewall or bot protection can still turn them away.
7. Run Lighthouse on the live homepage, an area page and the contact page. Do a quick VoiceOver pass.
8. The site now uses "Continuity of Care Services" everywhere (25 Nov 2026). Make the Google Business Profile, social profiles and directory listings match. Web and email addresses stay as they are.
