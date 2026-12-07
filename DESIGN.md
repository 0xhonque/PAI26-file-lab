# Northgate, an illustrated winter town

The pages borrow the scale and warmth of Christmas railway posters, printed
postcards and neighbourhood shop signs. The scenes are original drawings, not
stock icons. Look for warm windows, paper ornaments and snow against darker
ink. The working parts of the pages stay plain: a readable timetable, an
address-side postcard, a wish ledger and a ticket-shaped programme.

| Venue | Material and composition | BetterWright preview |
|---|---|---|
| Northgate Noticeboard | Lanterns above the square and a posting pinned beside the notice rail | [Preview](northgate-noticeboard/poc/images/venue-preview.png) |
| Santa's Postcard Scrapbook | An illustrated posting desk and a two-sided fold trimmed like an envelope | [Preview](santa-scrapbook/poc/images/venue-preview.png) |
| The Midnight Wish Desk | Fireworks around the clock tower, with two counters below | [Preview](midnight-wish-desk/poc/images/venue-preview.png) |
| Northgate Station | A steam train and an enamel services board | [Preview](last-train-before-midnight/poc/images/venue-preview.png) |
| Fir & Fable Bookshop | A warm shop window beside the current notice | [Preview](fir-and-fable-notice/poc/images/venue-preview.png) |
| The December Album | Three mounted prints on warm paper, with the gingerbread house at the centre | [Preview](december-album/poc/images/06a-album.png) |
| The Holly Picture House | An Art Deco theatre façade across from a gold programme ticket | [Preview](holly-picture-house/poc/images/venue-preview.png) |
| The Snow Globe Studio | A glass globe full of miniature houses, with a ledger beside the intake | [Preview](snow-globe-studio/poc/images/venue-preview.png) |

## Assets and type

- `assets/town.css` defines the layout, focus styles and controls. `assets/town.js`
  draws the masthead rule once and announces native form submission. Run
  `./sync-assets.sh` after changing shared assets so all eight apps stay standalone.
- Each venue owns `source/public/assets/venue.css` and, where used, an original
  `scene.svg`. Album plate sources are in `december-album/art/`. Export plates at
  480 × 320 and preserve the original PNG text fields if re-exporting.
- Eczar sets the display and print text; Sofia Sans Semi Condensed sets labels,
  dates, and navigation. Both are self-hosted under the bundled OFL licences.
- No framework, build dependency or external request is needed to render a page.

## Colour and motion

Warm paper (`#F3EAD9`), dark ink (`#20282C`) and lantern gold (`#F5D28B`)
connect the venues. The dark fields vary with the subject. Gold trims prints,
illustrations and dates without carrying meaning on its own. Forms use native
controls with visible labels and keyboard focus.

Motion is confined to the masthead rule, album mounting corners, and a few
illustrated details that settle once. The pages stay usable without JavaScript
and all animation is disabled for reduced motion. On small screens the art
and the service controls stack, and navigation wraps rather than hiding links.
