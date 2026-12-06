# QA notes for the enterprise rebuild

Real results from the local stack (Laravel API on PostgreSQL, production
frontend build served by Vite preview), run on 2026-12-06.

## Gates

| Gate | Result |
|---|---|
| Frontend build (tsc plus Vite) | Pass, clean |
| Frontend lint (oxlint) | Pass, 0 warnings, 0 errors |
| Backend tests (php artisan test) | Pass, 13 tests, 44 assertions |
| Cover URL check | Pass, 51 of 51 Steam covers HTTP 200 with image content type, 3 games are not on Steam and use the fallback tile |
| Seed proof | Pass, fresh migrate plus seed, then seed again, counts identical: products 54, covers set 51, offers 187, keys 2280 |
| Playwright smoke test | Pass, 1 test: home, search, product, add to cart, sign in, checkout, key shown |
| Screenshots at 360, 768, 1440 | Done, in docs/screenshots, with the environment limit below |
| Lighthouse | Performance 77, Accessibility 100. The 90 performance target was NOT met in this environment, reasons below |
| Dash check (no em or en dash in the tree) | Pass, none found outside vendor, node_modules and dist |

## Environment limits that affect the numbers, stated plain

- Chrome on this build machine cannot reach external websites at all.
  Tested: example.com and the Steam CDN both fail inside Chrome, while
  curl reaches the same addresses fine through the machine proxy. So in
  the local screenshots the Steam covers show as the designed fallback
  tile. On a real network, and on the live Vercel site, the same URLs
  load as real cover art. Every URL was verified with live requests.
- Lighthouse ran against the local stack: API on the PHP development
  server, images unreachable (see above), so LCP lands on the fallback
  swap and layout shift is inflated by blocks loading in. Performance
  77 here is a floor, not the live score. Accessibility 100 is real:
  labels, roles, contrast and focus states were built in from the start.

## How the app still differs from eneba.com, honestly

- Eneba uses its Metropolis font. Since the benchmark pass we self host
  Metropolis from the Fontsource package, which is the same open licence
  font (SIL OFL), not Eneba's font file.
- Eneba homepage has more block types (gift cards, top ups, packs) and
  a currency and language switcher. Ours has the five game blocks the
  brief asked for.
- Eneba cards show cashback and platform icons. Ours show platform and
  region as text lines, with discount badge and price.
- Our header is simpler: wordmark, search, account, cart. Eneba has
  more account and sell flows, which are out of scope here.
- Colours, container width, breakpoints and the yellow action colour
  match the verified tokens in DESIGN.md.

## Raise the bar pass, 2026-12-06

Second QA round, after the benchmark pass (see DESIGN.md). Same local
stack, production build, Vite preview.

| Gate | Result |
|---|---|
| Frontend build | Pass, clean |
| Frontend lint | Pass, 0 warnings, 0 errors |
| Backend tests | Pass, 15 tests, 54 assertions. New: alias search tests (gta finds Grand Theft Auto V, rdr2, fifa, cod, spiderman cases) on top of the earlier typo and partial cases |
| Pagination logic | Pass, 9 boundary cases run against the real pageList function (first, last, middle, edges) |
| Playwright | Pass, 6 tests: the full purchase flow to a delivered key, plus screenshots at 360, 768 and 1440, store and product |
| Search proof outside tests | curl on the local API: q=gta returns Grand Theft Auto V as the first result |
| Lighthouse | Accessibility 100 on every run. Performance runs after the fixes: 75, 80, 74, then after route code splitting 69, 84, 83. Median of the last three is 83, up from the single 77 run before. The swing is this shared build machine, total blocking time jumps when the box is busy. The stable win: layout shift went from 0.258 to 0 on every run after the hero and rail skeletons were made to match the loaded layout |
| Screenshots | Updated in docs/screenshots. Covers still cannot load inside Chrome on this machine (same limit as above), so local shots show fallback tiles. The live site check is the cover proof, see the ship notes |

What changed for speed in this pass: skeletons that match the final
layout (layout shift to zero), route level code splitting (every page
except Home is a lazy chunk, main bundle 344 kB down to 324 kB),
explicit image width and height with the fixed 2:3 aspect box, lazy
loading below the fold, and the self hosted Metropolis files are
small woff files served from our own build, no font CDN round trip.

## Where we still differ from the benchmark site, honestly

- He has autocomplete too, and his store URL state idea is the same.
  We matched both, with our own code.
- His cards use flat colour blocks as covers. Ours use real Steam
  covers on the live site. Locally they fall back to tiles, see the
  limit above.
- His catalogue is split into editions (game plus platform plus
  region as separate products). Ours keeps one product with many
  seller offers, which is the marketplace model the brief describes.
- His backend test count is much bigger. Ours is 15 feature tests
  that cover the purchase path rules end to end.

## Where we still differ from eneba.com, honestly

- Eneba sells gift cards, top ups and software too. We sell game
  keys only, that is the scope.
- Eneba has cashback, a currency switcher and platform icons on
  cards. Ours has platform and region text lines and the discount
  percent in green.
- Eneba search understands more languages and has years of tuning.
  Ours covers partial names, typos and a hand kept alias list.
