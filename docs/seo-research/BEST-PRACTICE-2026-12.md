# SEO best practice for copy and development (2 December 2026)

What Google and Bing ask for, how the CCS site compares, and what to do next.
It adds to `NOTES.md`, `../SEO-MAP.md` and `../SEO-PLUGIN-PLAN.md`.

**How far to trust each part**

- **[G]** Google's own documentation. **[B]** Bing's. **[UK]** GOV.UK's
  content guidance, written for GOV.UK, so good practice rather than SEO rules.
- **[S]** secondary: a study, survey or search summary. Direction only.
- **[CCS]** checked on the local preview on 2 December 2026, or in the code.
- Nothing here predicts a ranking. Google says page experience and many small
  details don't by themselves raise rankings, and that tools have no access to
  its ranking data.

## The short version

1. **The technical base is sound.** The checks found one bug and a few small
   improvements, listed in part 4.
2. **Copy is where there is most to gain.** Google asks for original,
   first-hand, non-commodity content. The area pages mostly have it. The 20
   service pages share their closing sections. The monthly articles are
   careful but lean heavily on NHS, GOV.UK and CQC sources.
3. **The biggest gap is outside the website.** For local searches, Google says
   reviews and prominence matter. The Business Profile showed 3.4 stars from 5
   reviews on 30 November (`NOTES.md`).
4. **No special AI work is needed.** Google says the same fundamentals apply.

## 1. Copy

| Practice | Source | CCS now |
| --- | --- | --- |
| Original information, first-hand experience and a substantial answer; not mainly a summary of other sources | [G] | Mixed (see part 4, item 2) |
| On health, money and safety topics, accuracy and trust count most, in line with expert consensus | [G] | Good: sources are linked and were corrected on 2 December |
| Show who wrote it and why they know; bylines lead to author information; never invent an author | [G] | "By Continuity of Care Services" on articles, linked to About since 2 December. Named, reviewed authorship is a decision for CCS |
| Tell readers how content was made where they would reasonably wonder, including AI help | [G] | Not stated. A decision for CCS |
| Fact-check AI-assisted work, including titles, descriptions and alt text | [G] | Sources checked article by article. The published pages weren't re-read for this report |
| One clear, unique, accurate title; no stuffing. Google sets no length limit but cuts long ones | [G] | All unique and 65 characters or fewer (66 pages) |
| Unique, specific descriptions. Google sets no length limit; GOV.UK suggests 160 characters | [G] [UK] | All unique, 70 to 165 characters |
| Use the words readers use. Exact repeated phrases aren't needed | [G] | Matches the SEO map; June's phrase follows it |
| Put the main answer first; descriptive headings that start with the key words | [UK] [B] | Good on areas and articles |
| Short, plain, objective sentences. In a 1997 study, concise, scannable, objective text together was 124% more usable | [S] NN/g | Good; matches the copy rules |
| Link text that makes sense alone, in a sentence that explains it; cite sources by linking out | [G] [UK] | No "click here" or "read more" links found |
| Don't change dates without a real change; show a labelled date | [G] | Article dates show; "Last updated" appears only after a day's gap |
| No fixed word count, keyword density or meta keywords | [G] | Nothing to do. Ignore tools that ask for these |
| Headings as questions: GOV.UK advises against them | [UK] | FAQs are questions on purpose. This is a style rule for GOV.UK, so no change |
| Don't use negative contractions such as "can't" | [UK] | The site uses them. They are part of the warm voice; worth knowing, not a fault |

### What to avoid

From Google's spam policies [G]:

- **Doorway pages:** near-identical town pages that funnel to one page.
- **Scaled content:** many pages with little added value, however they are made.
- **Lists of towns** written for search engines.
- **Links** that are bought, excessively exchanged, or in widely distributed
  footers and templates. Paid links need `sponsored` or `nofollow`.

## 2. Development

| Practice | Source | CCS now |
| --- | --- | --- |
| Words in the HTML the server sends, not added later by script | [G] [B] | Yes: launch audit, and the pages read here as plain HTML |
| Canonicals to itself, one h1, crawlable `<a href>` links | [G] | All 66 sitemap pages pass; no heading skips found |
| Every important page linked from another | [G] | Yes, counting the menu and footer. In page content, About and three policy pages had none; About now has three (part 4, item 6) |
| Core Web Vitals: LCP 2.5s, INP 200ms, CLS 0.1 at the 75th percentile | [G] | Not measurable on the preview: they need real visitors. Lighthouse on launch day |
| Don't lazy-load what is seen on opening; mark the main image as high priority | [G] | On a 375px phone size the largest element was text on both pages tested (homepage h1, Palliative intro), so it doesn't wait for a photo |
| Width and height on images, so the page doesn't jump | [G] | Were missing on some theme photos; added 2 Dec (part 4, item 5) |
| Phone and desktop pages have the same content | [G] | One responsive theme |
| Accordions and tabs are acceptable. Answers hidden in them may not get a "Read more" deep link | [G] | 114 FAQ accordions: no penalty, and no change suggested |
| Real alt text; photos as `<img>`, not CSS backgrounds | [G] | No image lacks an alt attribute in the pages read |
| Favicon: square, larger than 48px recommended, and not SVG | [G] | PNG at 32, 192 and 512: fine |
| Permanent 301 redirects, old address to the matching new page | [G] [B] | 16 old addresses, checked in QA on 2 December before the last two edits |
| 404 or 410 for pages with no successor; never all to the homepage | [G] | 410 in place |
| Correct lastmod; IndexNow for Bing | [B] | IndexNow is built in. Lastmod accuracy was not checked |
| Language of the page correct | accessibility | Was wrong on the preview; fixed 2 Dec (part 4, item 1) |

### At launch [G]

Change one thing at a time, pick a quiet period, verify every version of the
site in Search Console, move images and PDFs as well as pages, and check no
noindex or robots rule came across. Expect some movement for a few weeks. Wait
a full week after a core update finishes before judging anything. A December
2026 core update was announced on 24 November (`NOTES.md`).

## 3. Local search and AI search

**Local.** Google's published factors are relevance, distance and popularity
(`NOTES.md`). Whitespark's 2026 survey of practitioners [S] puts the primary
Business Profile category, distance and ratings high. I could only get a search
summary and the report's landing page, so treat that as unread.

**AI answers [G].**

- Pages must be indexed and allowed to show snippets.
- Unique, expert-led content matters most.
- Google says llms.txt, "chunking", special schema and rewriting for AI are
  not needed. Separate pages for each way of asking are scaled content abuse.
- **Search generative AI control** (Search Console > Settings): rolled out to
  all websites on 31 August 2026. The default is **included**. It isn't a
  ranking signal. The launch domain needs no action unless CCS wants to opt out.
- **Google-Extended** (robots.txt) is separate. It covers AI training and
  some non-Search use, and doesn't affect Search. CCS's open decision about
  training crawlers is about this and similar bots.
- **Measure it:** Search Console's generative AI performance report. Google
  adds `googsrc=ai-uk` to UK clicks from AI features, so GA4 can separate them.

**Do AI answers cost clicks?** A preregistered US experiment (1,100 people,
arXiv 2608.18352, 18 August 2026) found removing AI Overviews and AI Mode
raised clicks to publishers. I read the abstract only. No UK study of care
websites was found. Informational articles may therefore earn fewer clicks
than Keyword Planner suggests. Judge them after launch on enquiries and
Search Console, not page views.

## 4. What I'd do at CCS, in order

Items 1, 5 and 6, and the byline in item 3, were done on 2 December at the client's request.
Nothing else has been changed; each needs your go-ahead.

1. **Language bug: fixed (code).** The preview said `en-US` in the page and
   sharing tags. The theme asks for English (UK) on activation, but WordPress
   refuses a language that isn't installed and the request fails quietly. Public
   pages now say `en-GB` when no language has been chosen
   (`ccs_default_locale()`); any other choice in Settings > General wins. It
   helps screen reader pronunciation, not rankings (Google ignores the tag).
2. **Put CCS's own experience into the articles (copy).** Each article quotes
   the NHS, UKHSA, CQC or others 6 to 22 times (a text count of named sources,
   across the eight article drafts). That makes them accurate, but a
   reader could get much of it from the source. One short, true paragraph in
   each from Mags, Keelie, Amanda or a carer would make it CCS's own. It must
   be theirs: nothing can be written for them. Ask for one example per article.
3. **Make authorship clear: byline linked (2 December).** The client kept the
   organisation byline and linked it to About. Naming a real reviewer stays an
   option, only if they actually review it. Still to decide: whether to say how
   articles are made.
4. **Service pages: keep the shared blocks, deepen the unique part (copy).**
   Pairs of service pages share about 45% of their wording (median; highest
   52%), in the closing sections: how care starts, costs, the call-back note. The
   introductions and FAQs are unique. That is not a doorway pattern, because
   each covers a different need, but the thinner pages (Continuous, Personal,
   Dementia, at 600 to 620 words in all) have most to gain from real
   examples. Area pages overlap about 24% (highest 29%), and I'd leave them.
5. **Image sizes: added (code, 2 December).** Service lead and card photos and
   the Getting started and Resources photos now carry width and height
   (`ccs_theme_image_dims()`). Checked at 375px first: the frames already held
   the space, so the pages didn't jump before either.
6. **Links to About and Switch to us: added (2 December, client approved all
   five).** About is linked from Careers, Maidstone and Victoria's profile;
   Switch to us from the FAQs and the March article.
7. **Launch day:** Lighthouse, Search Console, the generative AI report, and a
   GA4 segment for `googsrc=ai-uk`.
8. **Business Profile and reviews (Ellie).** Likely worth more to local
   visibility than anything above. This is my judgement, based on Google's
   stated factors.

**Safe to ignore:** word counts, keyword density, llms.txt, special AI schema,
perfect Lighthouse scores, FAQ rich results (gone since May 2026), keywords in
web addresses.

## 5. What was not checked

- Live speed, Core Web Vitals, indexing and Search Console (needs launch).
- `/careers/current-vacancies/` (its job portal must only load from the
  registered domain).
- The scheduled 2027 articles as rendered pages; their drafts were counted only.
- Layout shift, and phone-size LCP beyond the two pages named.
- Google's Quality Rater Guidelines in full; Whitespark's report.
- Word overlap is measured on runs of five words in the main content. It is a
  comparison between CCS pages, not a Google measure.

## Sources

Read in the browser on 2 December 2026:

- Google Search Central (`developers.google.com/search/docs/`):
  - content: helpful content, SEO Starter Guide, title links, snippets, links,
    generative AI content, spam policies, publication dates, third-party advice;
  - technical: page experience, Core Web Vitals, mobile-first, JavaScript, lazy loading,
    URLs, redirects, 404s, canonicals, site moves, images, favicon, developer
    guide, sitelinks, core updates, ranking systems, changelog;
  - AI: AI optimisation guide, AI controls, AI attribution, AI traffic.
- [Search Console Help: Search generative AI control](https://support.google.com/webmasters/answer/16908024?hl=en-GB)
  (opening sections)
- web.dev: LCP, CLS, INP. Bing Webmaster Guidelines.
- [GOV.UK writing guidelines](https://guidance.publishing.service.gov.uk/writing-to-gov-uk-standards/writing-guidelines/)
  (seven pages, the first few thousand characters of each)
- Nielsen Norman Group, how users read on the web (1997)
- [arXiv 2608.18352](https://arxiv.org/abs/2608.18352) (abstract)
