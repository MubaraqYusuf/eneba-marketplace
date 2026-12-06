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

- Eneba uses its Metropolis font. We use a system sans stack on purpose,
  their font file is their asset.
- Eneba homepage has more block types (gift cards, top ups, packs) and
  a currency and language switcher. Ours has the five game blocks the
  brief asked for.
- Eneba cards show cashback and platform icons. Ours show platform and
  region as text lines, with discount badge and price.
- Our header is simpler: wordmark, search, account, cart. Eneba has
  more account and sell flows, which are out of scope here.
- Colours, container width, breakpoints and the yellow action colour
  match the verified tokens in DESIGN.md.
