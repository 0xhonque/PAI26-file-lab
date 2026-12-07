# Design

Eight small town websites, all publishing on the same winter evening. The
shared frame makes them one place; the material of each venue makes them
different. Everything is plain HTML and CSS in the page, with system fonts
only, so the labs work offline.

## Rules

- No external assets: no web fonts, icon packs or CDN. Type comes from two
  system stacks.
- No JavaScript. One `<main>` per page, real labels on every control.
- No decorative gradient washes, uniform soft shadows, repeated identical
  cards, tracked all-caps eyebrows, or numbers used as ornament.
- Colour carries one job per venue: an ink for names and rules, a stock for
  the working surface. Nothing else is tinted.
- Motion is left out rather than added for its own sake.

## Tokens

| Token | Hex | Job |
|---|---|---|
| Press ink | `#202C3B` | Body text |
| Pencil | `#4B5D70` | Secondary text, dates, notes |
| Frost | `#EFF4F8` | Neutral canvas |
| Slip | `#FFFFFF` | Paper surfaces |
| Dusk | `#202E49` | The counter in the wish desk |

Type: `"Palatino Linotype", Palatino, P052, "DejaVu Serif", Georgia, serif`
for everything printed; `"Trebuchet MS", Arial, "Liberation Sans",
"DejaVu Sans", sans-serif` for controls, labels, times and tallies. Titles are
700 and set tight; body is 400 at 1.6 to 1.7 line height; prose stays inside
68 characters.

Spacing runs on a 4px base with 24 to 32px between groups. Corners are square
everywhere except controls, which take 4px.

## Venues

| Venue | Ink | Stock | What it is made of |
|---|---|---|---|
| Northgate Noticeboard | `#254B65` | `#DCEAF2` | Posting rail, pinned sheet |
| Santa Scrapbook | `#733753` | `#F2DDE7` | Postcard reverse with a seam |
| Midnight Wish Desk | `#745021` | `#FAE2A9` | Counter, tear-off receipt |
| Northgate Station | `#233E79` | `#DCE6FA` | Enamel board with a cap rule |
| Fir & Fable | `#254A41` | `#DEEAE2` | Bookcloth and a window bill |
| December Album | `#39334E` | `#E9E2F2` | Mounted prints with photo corners |
| Holly Picture House | `#51253D` | `#F5D9B0` | Ticket with punched notches |
| Snow Globe Studio | `#225B66` | `#DCEFF0` | Press ledger with double rules |

Every masthead carries a printer's rule and a true-italic line naming the town
and the date. That line is the one repeated typographic quirk.

## Content rules

Copy stays ordinary service language. No page names the vulnerability or
winks at the reader. Seasonal detail lives in what the venues actually do:
mulled cordial, soup on board, cocoa at intermission, a lost mitten, cards
collected before the thaw.
