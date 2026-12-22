# Finding what fits: every path, run (18 Dec 2026)

Ellie asked for every possible combination of answers to be worked out and
run, so we can see where someone is told they'll get something and gets
nothing.

## How it was done

1. **Counted every path from the code.** `bin/finder-paths/run.php` loads
   `inc/care-finder.php` and walks the question tree exactly as the step
   script does: each question only when its `when` rule holds, the early
   endings (professional, emergency, change provider, end of life, outside
   Kent), and every tick combination on the "choose as many" questions,
   with "Not sure" / "None of these" never ticked alongside anything else
   (the script clears the others).
2. **Ran all 25,281,565 paths** through the finder's own functions
   (`ccs_care_finder_services()`, `_estimate()`, `_notes()`, `_exit()`), with
   the template's decisions about heading, opening line, cost, email box and
   Book button copied alongside.
3. **Loaded every distinct result on the real page.** The 25.3 million paths
   come to 29,131 distinct results. Each one was posted to the Local site
   (`render.py`) and the page checked against the prediction: heading,
   opening line, which care tiles in which order, the cost fold, the email
   box and the Book button. **All 29,131 matched.**
4. **The condition box.** It takes free text, so it can't be counted. For
   each of the 119,310 situations where it is offered, it was run with each
   of the 21 listed conditions, a condition we have no page for (Glaucoma),
   a listed and an unlisted one together, and two listed ones together:
   2,863,440 runs, 324,144 distinct results, all loaded on the real page
   too (result below).

Rates used: the theme's default fee schedule. Office treated as open (the
"office closed" lines only add a sentence).

## Why the numbers are lopsided

The tick questions multiply. "Does any of this apply?" has 32 answers
(any mix of five, or none), 28 of which include a health need (feeding
tube, nursing tasks, end of life). "In a normal week" has 128. So 22 million
of the 25 million paths tick a health need. The path counts below are real,
but "how many distinct results" is the fairer measure of how often a
problem appears.

## What we found

| Problem | Paths | Distinct results |
| --- | ---: | ---: |
| Email box promises "the care, the estimate and how we worked it out" when there is no estimate | 22,122,082 | 22,741 |
| End of life ticked under health: "call us on…" replaced by the NHS funding line (when the office is shut, "Our office is closed" is then left with nothing before it) | 12,638,208 | 8,960 |
| Care needed within days: "We don't rush care into place… call us" replaced by the weekly figure, and "If we can't, your council's…" is left starting mid-thought | 3,751,920 | 8,948 |
| Planning ahead: "There's no rush" line replaced by the figure | 1,251,280 | — |
| Nothing at all: no care, no cost, no email, no links | 70 | 8 |
| No problem found | 2,369,573 | 4,154 |

A result can have more than one problem, so the rows add up to more than
25.3 million.

### The 8 results that give nothing (no condition typed)

All are "Not sure" for the normal week and "None of these" for health:

- Everyday life getting harder, care in weeks or within days.
- Coming home from hospital, care in weeks or within days (for "me", "a
  partner, parent or someone else", or "two people").
- A child, "Not sure" or "Everyday routines, school or getting out" (that
  answer points to no service), planning ahead or after hospital.

Each shows "Let's talk it through" and the Book button, with nothing to
take away: no care, no cost, and no email box, because the email box only
appears when care is suggested.

Typing a condition we have no page for (Glaucoma) adds 33 more paths of the
same kind.

### Results that look fine

The early endings (professional, change provider, emergency, outside Kent,
end of life chosen as "what's happening") each give their own links or
phone number and behaved as designed. The ordinary results with a weekly
figure and no health need, no "within days" and no planning, are the 4,154
results with no problem.

## Rerunning after changes

```
cd docs/research   # or any scratch folder
php -d memory_limit=6G ../../bin/finder-paths/run.php "$PWD/../.." 0 1 > shapes.json
python3 ../../bin/finder-paths/render.py shapes.json 12
```

Split the first step into shards (`run.php THEME SHARD NSHARDS`) to run it in
parallel; 8 shards take about two minutes. `render.py` posts to the Local
site (continuitycareservices.local). The classification in `run.php`
mirrors `page-templates/template-care-finder.php`: if the template's result
logic changes, change `classify()` to match, and the render step will show
any mismatch.
