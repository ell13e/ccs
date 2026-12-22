# Finding what fits: follow-up emails (draft, 22 Dec 2026)

For Ellie to approve before anything is built. Nothing here is on the site.

## Who gets them

Only people who ticked "It's OK for Continuity of Care Services to get in
touch about home care" after emailing themselves their results. Not sent
when care is needed within days or the result is about end of life: the
office phones those families instead.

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
  personal sign-off: "Keelie and the team at Continuity of Care Services".
  A small footer still carries the address, phone and unsubscribe link,
  because every marketing email needs them.

Words in [brackets] are filled in from their result.

---

## Email 1: day 3, "any questions?"

**Subject:** Any questions about your results, [first name]? (up to 49 characters with a long name; drops the name if it would go over 50)
**Preview line:** Reply to this email and I'll answer it myself.

> Hi [first name],
>
> A few days ago you used Finding what fits on our website, and it suggested
> [first kind of care] as a place to start.
>
> Results like these often raise more questions than they answer. What would
> a normal visit look like? Could we work around the help family already
> give? What would it really cost?
>
> If anything is on your mind, just reply to this email and I, or someone
> else in our office, will get back to you. There's no question too small.
>
> Best wishes,
> Keelie and the team at Continuity of Care Services
> [phone] · Mon to Fri, 9am to 5pm
> [phone] · Mon to Fri, 9am to 5pm

Signed with the name from Customize > Page wording (the same as the results
email): Keelie Varney, Care Manager (Ellie, 22 Dec 2026: "probably Keelie").
Zoe Commons has left CCS.

---

## Email 2: day 10, one guide that fits them

Plain, like the others. The heading lines below are for us, not shown: the
email opens with "Hi [first name]". Which version depends on their answers,
in this order. Each ends with the same sign-off as email 1.

### 2a. A health need was ticked (feeding tube, nursing tasks, end of life)

**Subject:** Could the NHS pay for some of this care? (39)
**Heading:** Care for health needs can be NHS-funded

> Hi [first name],
>
> When someone has complex health needs, the NHS may pay for some or all of
> their care at home. It's called NHS Continuing Healthcare, and it's decided
> by an assessment, not by income or savings.
>
> Not everyone qualifies, and the process can take time. We can help you
> check whether it's worth asking for, and talk through what happens either
> way.
>
> If you'd like to talk it through, you can book a free consultation here: [link]
>
> More on paying for care: [Costs and funding]

### 2b. Coming home from hospital

**Subject:** After a hospital stay: what's free, what isn't (45)
**Heading:** Care after hospital, and what comes next

> Hi [first name],
>
> Short-term care to help someone recover after leaving hospital is free,
> usually for up to 6 weeks. It's arranged by the hospital discharge team, a
> GP surgery or the council, not by us.
>
> If help is still needed after that, that's where we come in. It's worth
> talking about before those weeks run out, so nobody is left without
> support when they end.
>
> If you'd like to talk it through, you can book a free consultation here: [link]

### 2c. A family carer needs a break

**Subject:** A break for you, too (21)
**Heading:** Looking after the person who looks after them

> Hi [first name],
>
> If you help look after someone, you can ask the council for a free carer's
> assessment. It looks at what support you need, not just them.
>
> Respite care means someone you both trust steps in, for a few hours, a day
> or longer, so you can rest, see friends or simply sleep.
>
> If you'd like to talk it through, you can book a free consultation here: [link]
>
> More about respite care: [Respite care]

### 2d. Everyone else

**Subject:** What happens at a free consultation (35)
**Heading:** Your first conversation with us

> Hi [first name],
>
> The first step is a conversation with someone in our Maidstone office. We
> ask what's happening, what a normal day looks like now and what has
> changed.
>
> It's free, takes about twenty minutes, and there's nothing to sign. If we're
> not the right fit, we'll say so and point you somewhere better.
>
> If you'd like to talk it through, you can book a free consultation here: [link]
>
> The steps after that: [Getting started]

Facts used are the site's own: Getting started page, costs page, the
finder's notes (nhs.uk, read 7 Dec 2026).

---

## Email 3: day 21, the last one

**Subject:** Your results are here when you need them (40)
**Heading:** We'll leave it there for now

> Hi [first name],
>
> This is the last email we'll send about your results. Whenever you're
> ready, now or months from now, they're still in your inbox, and you can
> run Finding what fits again if things change.
>
> When you'd like to talk it through, we're here.
>
> If you'd like to talk it through, you can book a free consultation here: [link]
>
> Best wishes,
> Keelie and the team at Continuity of Care Services

---

## Questions for Ellie

**Sign-off for now (22 Dec 2026):** "The care team", on the results email and
all follow-ups, until Keelie agrees to sign (Ellie emailed to ask, 22 Dec).
To switch: the `finder_email_from` default in `inc/home-content.php`.

1. Keelie signs ("probably"): confirm with her before these go live.
2. Should replies go to Keelie or the main office inbox? Email 1 says "I, or
   someone else in our office, will get back to you", which holds either way.

## Built (22 Dec 2026)

Built in `inc/care-finder-followups.php` and tested on the Local site: all five emails, each stop rule, the 9am to 6pm window, and unsubscribing from a follow-up. Replies go to the office inbox (`ccs_contact_email()`). Signed by name, role and phone on their own lines (client found the run-on "Keelie and the team at…" line ugly). Every send and stop is written in the enquiry's notes. To switch the emails off without a code change: `add_filter( 'ccs_finder_followups_enabled', '__return_false' );`. Enquiries from before this went live get no follow-ups.
