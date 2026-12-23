# Service pages: where the wording came from

Kept from the old `inc/service-copy.php` and `inc/service-guides.php` when the wording moved into WordPress (23 Dec 2026). Edit the wording in WordPress: Services → edit.

## The wording on the pages

Service page copy (Nov 2026), from the client's copy pack
("home_care_website_copy.md"), one entry per service: the page's heading,
opening paragraphs, its sections (a heading with paragraphs and items, an
item being a lead-in and a line, or a line alone) and its questions.

Generated from the pack, with these changes only: the company name, area
and phone number filled in; dashes turned into commas (house style);
every line that mentions live-in care removed (the client does not provide
it); and paragraphs that quote another organisation word for word, or give
a funding figure, left out until someone has checked them against the
source.

Sources (24 Nov 2026, client: "how could you have missed where Macmillan
Cancer Support actually says this?"). Six sentences credited another
organisation with no link to where it says so. Each was checked against the
organisation's own page and now links to it; a paragraph may hold a plain
<a href> for this (the templates print these strings through wp_kses).
- Overnight care: Macmillan's page on taking a break from caring does not
  say what the sentence credited it with, so the sentence now stands as our
  own and points to that page as further advice.
- Cancer care: Macmillan's page names the professionals but not "home care
  teams working hand-in-hand", so the sentence now says what the page says
  and what our carers do as two separate things.
- Elderly care: Age UK and the NHS both say a free council needs assessment
  is the first step; both linked.
- Cerebral palsy care: Regulation 9 links to the regulation itself.
- Not linked, because cqc.org.uk refused every attempt to read it: "As the
  CQC outlines" (domiciliary care) and "CQC guidance on person-centred care"
  (disability care). Add the links once someone has opened those pages.

## The earlier questions and answers (no longer in the theme)

These were a stand-in for services with no questions of their own. All 20 now have their own, so they were not shown.

The client supplied sixteen pages to read (Age UK, the WHO, Home Instead,
Trinity Homecare and others) "so you know what to put on the services
pages". What those pages share is a short set of answers a family needs
before they ring: what this kind of care is, who it is for, how it differs
from the care it is confused with, and how it can be paid for. These are
written fresh from that reading, not copied from any of them.

Two kinds of sentence, kept apart on purpose:
- general facts about a kind of care, or about how care is funded in
  England, which are true of any provider;
- what Continuity of Care Services does, which is taken only from what the
  site already says (its service pages and published rates). Nothing new
  is claimed about the company here.
