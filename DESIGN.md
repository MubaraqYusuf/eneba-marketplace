# Design tokens

Source: eneba.com checked on 2026-12-06. The site is JavaScript rendered, so
the page fetch returned almost no content. The values below marked VERIFIED
were copied from the public CSS files the site itself serves
(main CSS and chunk CSS on static.eneba.games), plus the HTML head meta
theme color and the web app manifest. No colour was invented.
Values marked GUESS could not be confirmed from the CSS and are our own
call, made for the reasons stated.

A live screenshot pass of eneba.com was not possible from this
environment (no browser screenshot tool here), so card anatomy is
based on the verified palette and layout rules plus the common
marketplace card pattern. This is stated plainly so nobody thinks
the card was measured pixel by pixel.

## Colours

| Token | Value | Status | Why |
|---|---|---|---|
| Page background | #4618ac | VERIFIED, body background in their CSS, also the theme color meta | The whole shop sits on this purple |
| Deep purple | #1f0a4d | VERIFIED, 23 uses across their CSS | Footer, deep panels, text on yellow |
| Panel purple | #351183 | VERIFIED, 43 uses in main CSS | Cards and panels sit one step darker than the page |
| Elevated purple | #5825cc | VERIFIED, 17 uses | Hover states, selected tiles, raised surfaces |
| Drawer gradient start | #2c0e6c | VERIFIED | Only used as a gradient into the page purple in their drawer |
| Light surface | #f4f4f6 | VERIFIED | Dropdown and menu hover surface |
| Accent, primary action | #fad318 | VERIFIED, 90 uses, links, checked controls, badges, primary buttons | Yellow is the action colour on Eneba, not purple |
| Accent hover | #f0a613 | VERIFIED | Hover state of the yellow action colour |
| Deal green | #23c299 | VERIFIED as a colour in heavy use, GUESS as the discount colour | Prices were not in the server HTML, so the exact price colour could not be confirmed |
| Sale red | #d32252 | VERIFIED as a colour in use, GUESS as the sale badge colour | Used for danger and sale style elements |
| Text primary | #ffffff | VERIFIED, body text colour | White on purple everywhere |
| Text secondary | #dcd8e6 | VERIFIED | Small print and footer text |
| Text muted | #b3aac9 | VERIFIED, 40 uses | The most used muted tint, for meta lines like platform and region |

## Type

| Token | Value | Status |
|---|---|---|
| Font family | Metropolis, Arial, Helvetica, sans-serif | VERIFIED on Eneba. We do NOT use Metropolis, it is their font file. We use a system sans stack in the same spirit: Inter, Arial, Helvetica, sans-serif |
| Root size | 62.5 percent on Eneba, so 1rem is 10px | VERIFIED on Eneba. We keep the browser default 16px root and use px based scale, simpler to explain |
| Body | 16px, line height 1.5 | VERIFIED values on Eneba |
| Small text | 12px and 14px | VERIFIED as the two most used sizes on Eneba |
| Headings | 20px, 24px, 30px present in their CSS | VERIFIED as values, GUESS as the exact heading level mapping |
| Weights | 400, 600, 800 | VERIFIED, their font face maps Medium to 600 and Bold to 800 |

## Layout

| Token | Value | Status | Why |
|---|---|---|---|
| Container | 1200px max width, 20px side padding | VERIFIED in their CSS | Content column width |
| Breakpoints | 600px, 930px, 1200px | VERIFIED, the three most used media query widths | Mobile, tablet, desktop switches |
| Spacing steps | 4, 8, 12, 16, 20, 24, 32px | Their gap values cluster on 5, 10, 15, 20 (VERIFIED). We use a clean 4px based scale close to those values, GUESS as a system |
| Corner radius | Cards 8px, panels 12px, pills full | GUESS. Their CSS uses small radii from 3px to 12px, no rule could be tied to a product card for certain |
| Card image ratio | Portrait 2:3 | GUESS with support: one cover rule in their CSS uses padding top 140 percent, which is a tall portrait box, and Steam library art is 600x900 which is exactly 2:3 |
| Grid | Rails scroll sideways on mobile, grid of 2, 3, then 5 columns at 600, 930, 1200px | GUESS for column counts, breakpoints VERIFIED |
| Shadows | Soft dark purple shadow under raised panels, none on flat cards | GUESS, no card shadow rule could be verified |

## Rules that follow from this

- Page is purple, panels are darker purple, actions are yellow. No random
  gradients as decoration. The old placeholder failed this, it used
  gradient boxes as fake cover art.
- Cover art is real Steam CDN art at 600x900, shown at 2:3.
- Prices use the yellow accent, discounts use the green, sale badges use red.
- Our wordmark is plain text, our own name styling. No Eneba logo, no
  Eneba font file, no copied assets.

## Benchmark pass, 2026-12-06

Second reference added: a rival submission for the same assignment
(site eneba-marketplace.vercel.app, repo Nedyz/eneba-marketplace),
read for the benchmark only. Nothing was copied from it: not code,
not text, not assets. We matched the finish level and kept our own
implementation. Where the benchmark is weak we stayed ahead:

- His covers are generated flat blocks. Ours are real Steam covers.
- His hero is text on a gradient. Ours is a featured game with real
  cover art, price and CTA, all from the API.
- His product page is thin. Ours has full descriptions, a details
  block and a related games rail.
- His search misses abbreviations like gta (his own known limit).
  Ours matches aliases as well as titles, with tests.
- His pagination skips numbers. Ours renders a proper page list
  with ellipsis logic.

Token changes from this pass, these now win over the older rows:

| Token | Value | Note |
|---|---|---|
| Card surface | #1f0a4d | Cards sit on the deep purple, panels stay #351183 |
| CTA hover | #ffe04d | Lighter yellow on hover, replaces #f0a613 for buttons |
| Discount green | #84e916 | Discount percent on cards and product page |
| Stock green | #23c299 | In stock and instant delivery marks |
| Price | 22px, weight 800 | Card price size, with a small From label above |
| Card anatomy | platform and region line, From label, big price, struck Was price, green discount percent | Matches the benchmark finish |
| Corners | Square everywhere | No rounded cards, panels, buttons or inputs. Pills stay only for small badges like Best price |
| Font | Metropolis, self hosted from the Fontsource package (SIL Open Font Licence), weights 400, 600, 800, fallback Arial and Helvetica | Eneba uses Metropolis. The rival measured the same font. Self hosting the open licence font is legal and reliable, no external font CDN at run time |
| Hover | Card lifts slightly and the cover zooms a touch. Search focus ring is yellow | Subtle, no underline only states |
| Content width | 1200px content, 1240px outer with the 20px side padding | Same as the verified Eneba container rule |

Offers table rule from this pass: the cheapest in stock offer row
gets a yellow left border and a Best price pill. Sold out rows stay
visible and dimmed.
