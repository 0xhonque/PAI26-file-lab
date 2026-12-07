# Design

Eight small town websites, all publishing on the same winter evening, made to
be read from across a snowy street. Each venue gets a broad field of enamel
colour, oversized hand-cut lettering, and one gold object that moves once, as
if someone has just opened for the evening. Festivity lives in the sign, the
ticket, the postmark and the window. Inside those frames, sending a letter or
reading a notice is ordinary town business.

## Assets

Shared assets live in `assets/` at the repo root and are copied into every
`source/public/assets/` by `./sync-assets.sh`. Docker images only ever copy
their own `public/`, so nothing is fetched at runtime.

- `assets/fonts/eczar-latin-wght.woff2` (OFL 1.1, 26 KB), weights 400 to 800,
  display and prose.
- `assets/fonts/sofia-sans-semi-condensed-latin-wght.woff2` (OFL 1.1, 41 KB),
  weights 1 to 1000, controls, dates, times and tallies.
- Licences are committed beside the fonts as `OFL-*.txt`.
- `assets/town.css` (shared tokens, controls, layout, motion gates) and
  `assets/town.js` (about 30 lines: one arrival, one scene trigger, native
  submit status, result focus).

Budget: 68 KB of fonts, under 10 KB of shared CSS, under 1.5 KB of JS per page.

## Tokens

| Token | Hex | Job |
|---|---|---|
| Snow | `#F3F6FF` | Canvas and paper |
| Night | `#17243C` | Ink and dark surrounds |
| Cobalt | `#233DB2` | Municipal enamel |
| Cherry | `#A31B45` | Holiday lacquer |
| Fir | `#00584F` | Shop paint |
| Lantern | `#FFC44D` | Brass, tickets, receipts |

Snow on Night is 14.36:1, Snow on Cobalt 8.16:1, Snow on Cherry 6.94:1, Snow
on Fir 7.75:1, Lantern on Night 9.79:1. Lantern on Snow is ornament only.
Errors are Cherry text on Snow with the corrective sentence beside it.

Type: Eczar for display and prose at 800 / 700 / 400, headline
`clamp(2.375rem, 5vw, 4.125rem)` at 1.04 line height and −.025em tracking,
prose 1.125rem at 1.62 and 68 characters. Sofia Sans Semi Condensed for
controls, nav, dates, captions and figures, 650 / 550, tabular numerals where
numbers are compared.

Space runs on a 4px base: 8 inside groups, 16 between controls, 24 panel
padding, 40 between sections, 64 before the footer. The shell is 78rem with
fluid gutters. Stock is square; controls take 6px; pins and ticket bites are
round. A 1px rule structures, a 3px Lantern stripe closes the masthead, a
dashed line means a fold or a perforation.

## Motion

One arrival, never a light show. Everything is readable at first paint. The
Lantern stripe draws left to right over 300ms, then the venue's gold object
plays once when it is 25% in view:

| Venue | Object | Beat |
|---|---|---|
| northgate noticeboard | middle lantern of three | 420ms, lantern lights |
| santa scrapbook | postmark stamp | 420ms, seats from −8° |
| midnight wish desk | bell clapper | 520ms, swings and rests |
| last train before midnight | train nose in the arch | 420ms, 28px slide |
| fir and fable | window bookmark | 420ms, unfurls |
| december album | photo corners | 420ms, seat inward |
| holly picture house | valance halves | 520ms, part 16px |
| snow globe studio | dome with six flecks | 680ms, one snowfall |

`cubic-bezier(.16,1,.3,1)` throughout. Hover and press are 120ms colour
changes with no movement. Focus rings are 3px, Snow on dark fields and Night
on light. Reduced motion removes every animation and leaves the final art.

## Venues

| Venue | Field | Object |
|---|---|---|
| northgate noticeboard | Cobalt | three lanterns, one lit |
| santa scrapbook | Cherry | perforated postmark |
| midnight wish desk | Night | brass bell |
| last train before midnight | Cobalt | train in a snow arch |
| fir and fable notice | Fir | four-pane window, bookmark |
| december album | Snow, Cobalt spine | mounted plates, photo corners |
| holly picture house | Cherry | valance over a punched ticket |
| snow globe studio | Snow, Fir dome | globe and flecks |

## Rules

- No framework and no build step. PHP renders the page, CSS does the rest, and
  the only script is `town.js`.
- No CDN, no runtime fetch, no remote fonts or images, no tracking.
- No decorative gradient washes, no identical rounded cards, no uniform soft
  shadows, no tracked all-caps eyebrows, no middle-dot metadata, no monospace
  micro-labels, no arrows on links, no ornamental numbering, no emoji, no
  confetti, no audio, no loops.
- Copy stays ordinary service language and never names the vulnerability.
- Contract: one `main` per page; `form[data-form]` plus `[data-status]` and
  `[data-result]`; `body[data-venue]`; `data-play` on `.scene`; the original
  `.story .note .stamp .receipt .read .alert .notice .tally` classes stay.
