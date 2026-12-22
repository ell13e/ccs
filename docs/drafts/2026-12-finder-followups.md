# Finding what fits: follow-up emails (22 Dec 2026)

**On hold (Ellie, 22 Dec 2026).** Built, but switched off: nothing sends. To
start them, set `CCS_FOLLOWUPS_ON` to `true` in `inc/care-finder-followups.php`.
Anyone who asks for their results during the hold never gets them. The results
email itself is not affected.

The wording below matches `inc/care-finder-followups.php`; change both together.

## Who gets them

Only people who ticked "It's OK for Continuity of Care Services to get in
touch about home care" after emailing themselves their results. Not sent
when care is needed within days (CCS can't start that soon) or someone has a
life-limiting illness (an automatic email could land at a terrible time).
Nobody phones them instead: the site doesn't say anyone will.

Planning ahead: the same three emails at day 7, 30 and 60 instead of 3, 10
and 21.

The series stops the moment someone books a consultation, unsubscribes, or
the office marks their enquiry contacted, won or lost. Replies go to the
office inbox.

## Checks each email passes

From the cheat sheets Ellie shared:

- Subject under 50 characters.
- One clear action. In emails 2 and 3 that's Book a free consultation. Email 1
  asks them to reply, so it has no button at all.
- Personal: their first name, and their own result (the first kind of care,
  or their situation).
- O.P.E.N.: outcome, personal touch, emotion, next step.
- No fear words, no promises we can't back ("guaranteed", "proven"), no
  hurry (CCS doesn't do fast care). Trust words only where they're true.
- No open tracking.
- Plain text look for all three (client, 22 Dec 2026, a plain email from a
  founder as the example): no banner, photo, logo header or button. Short
  paragraphs, the one action as a plain link written out in a sentence, and a
  personal sign-off: name, role and phone on their own lines.
  A small footer still carries the address, phone and unsubscribe link,
  because every marketing email needs them.

Words in [brackets] are filled in from their result.

---

## The emails

The first line of each is "Hi [first name]". Each ends with "Best wishes,"
then name, role and phone on their own lines, and a footer with the address
and unsubscribe link. Wording reviewed as one sequence and changed on 22 Dec
2026: each email has its own closing line, and 2d says why CCS.

### Email 1: day 3 (7), "any questions?"

**Subject:** Any questions about your results, [first name]? (drops the name over 50 characters)
**Preview:** Reply to this email and we'll answer it.

> You recently used Finding what fits on our website, and it suggested
> [first kind of care] as a place to start.
>
> You might be wondering what a normal visit looks like, or whether we could
> work around the help family already give.
>
> Whatever's on your mind, just reply to this email and someone in our office
> will get back to you.

### Email 2: day 10 (30), one guide that fits their answers

**2a. Feeding tube, nursing tasks and similar.**
**Subject:** Could Continuing Healthcare pay for this care?
**Preview:** CHC funding, in plain words.

> When someone has complex health needs, Continuing Healthcare (CHC) may pay
> for care at home. It's funding from the NHS, and it's decided by an
> assessment, not by income or savings.
>
> Not everyone qualifies, and the process can take time. We can help you
> check whether it's worth asking for, and talk through what happens either
> way.
>
> If you'd like help working out whether to ask for it, you can book a free
> consultation.
>
> There's more about paying for care on our costs and funding page.

**2b. Coming home from hospital.**
**Subject:** After a hospital stay: what's free, what isn't
**Preview:** Some short-term care is free. Here's what comes after.

> Short-term care to help someone recover after leaving hospital is free,
> usually for up to 6 weeks. It's arranged by the hospital discharge team, a
> GP surgery or the council, not by us.
>
> If care is still needed afterwards, we may be able to help. It's worth
> talking about before those weeks run out, so nobody is left without
> support when they end.
>
> To plan what happens next, you can book a free consultation.

**2c. A family carer needs a break.** Not when the care is for "Me": that
reader is the one being looked after, so they get 2d.
**Subject:** A break for you, too
**Preview:** Support for the person who does the looking after.

> If you help look after someone, you can ask the council for a free carer's
> assessment. It looks at what would help you.
>
> Respite care means someone you both trust steps in, for a few hours, a day
> or longer, so you can rest, see friends or simply sleep.
>
> If a break would help, you can book a free consultation.
>
> There's more about respite care on our website.

**2d. Everyone else.**
**Subject:** What happens at a free consultation
**Preview:** Twenty minutes, free, and nothing to sign.

> The first step is a conversation with someone in our Maidstone office. We
> ask what's happening, what a normal day looks like now and what has
> changed.
>
> It takes about twenty minutes and there's nothing to sign. If we're not
> the right fit, we'll say so and point you somewhere better.
>
> If you go ahead, we match you with a small team of carers, and you meet
> them before they start.
>
> When you're ready, you can book a free consultation.
>
> The steps after that are on our Getting started page.

Facts used are the site's own: Getting started page, costs page, the
finder's notes (nhs.uk, read 7 Dec 2026).

### Email 3: day 21 (60), the last one

**Subject:** Your results are here when you need them
**Preview:** This is the last email we'll send about them.

> This is the last email we'll send about your results. Whenever you're
> ready, now or months from now, they're still in your inbox, and you can
> run Finding what fits again if things change.
>
> And if you'd rather talk to someone, you can book a free consultation.

---

## Questions for Ellie

**Sign-off for now (22 Dec 2026):** "The care team", on the results email and
all follow-ups, until Keelie agrees to sign (Ellie emailed to ask, 22 Dec).
To switch: the `finder_email_from` default in `inc/home-content.php`.

1. Keelie signs ("probably"): confirm with her before these go live.
2. Should replies go to Keelie or the main office inbox? Email 1
   says "someone in our office will get back to you", which holds either way.

## Built (22 Dec 2026)

Built in `inc/care-finder-followups.php` and tested on the Local site: all five emails, each stop rule, the 9am to 6pm window, and unsubscribing from a follow-up. Replies go to the office inbox (`ccs_contact_email()`). Signed by name, role and phone on their own lines (client found the run-on "Keelie and the team at…" line ugly). Every send and stop is written in the enquiry's notes. The `ccs_finder_followups_enabled` filter also switches them on or off. Enquiries from before this went live get no follow-ups.
