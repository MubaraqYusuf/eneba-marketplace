# eneba-marketplace

A game key marketplace in the style of Eneba, built for the Eneba Intern
Assignment 2027. Visitors browse a catalogue of games, compare offers from
different sellers, buy with a simulated payment, and get a real digital key
from stock the moment they pay. Built with a React TypeScript frontend and a
Laravel API on PostgreSQL.

| Thing | Link |
|---|---|
| Live app (Vercel) | https://eneba-marketplace-mubaraqyusuf.vercel.app |
| Backend API (Railway) | https://eneba-marketplace-api-production.up.railway.app/api |
| GitHub repo | https://github.com/MubaraqYusuf/eneba-marketplace |

Note on the live URL: the plain eneba-marketplace.vercel.app address is
taken by an unrelated project, so the app runs on the team alias above.
Correction: eneba-marketplace-beryl.vercel.app is not a stale preview
build. It is an alias on the same current production deployment as the
team alias above, with the same code. It failed earlier only because
the Railway API allowed just the main origin, and that CORS setting
now lists both origins. Both addresses work. The submission lists only
the team alias above as the live site.

## Screenshots

Desktop home (1440px):

![Home page on desktop](docs/screenshots/home-1440.png)

Mobile home (360px):

![Home page on mobile](docs/screenshots/home-360.png)

Store (desktop):

![Store page](docs/screenshots/store-1440.png)

Product page with seller offers (desktop):

![Product page](docs/screenshots/product-1440.png)

## What works

- Homepage built from separate backend blocks: hero, best sellers, deals,
  trending, new releases. One API endpoint per block, block titles and order
  come from the database. Nothing about products is hardcoded in the frontend.
- Store with sidebar filters (platform, region, genre, max price), sorting
  (popularity, price, discount, newest, name), pagination, skeleton loading
  and an empty state when nothing matches.
- Fuzzy search in the header on every page, with a live suggestion
  dropdown showing covers and prices as you type. Partial names and
  typos work, for example "withcer" finds The Witcher 3, and a hand
  kept alias list covers the short names people type: "gta" finds
  Grand Theft Auto V, "fifa" finds EA Sports FC 25. Powered by
  PostgreSQL trigram similarity in the database.
- Product page with real cover art, a full description, a details block
  (platform, region, release date, genre, delivery), an offers table
  sorted by price with the cheapest in stock offer marked Best price,
  and a related games rail from the same genre, served by the products
  endpoint genre filter.
- Cart drawer, with the cart saved in the browser.
- Accounts: register and sign in with Laravel Sanctum tokens. Checkout and
  order history are signed in only.
- Checkout with a simulated payment. On success one key per item is locked
  from stock inside a database transaction and shown on screen, and saved
  in order history. A key can never be sold twice.
- Order history with the keys for every past order.
- A proper 404 page, and clear error states when the API is down.

## Tech stack

| Layer | Choice | Why in one line |
|---|---|---|
| Frontend | React, TypeScript, Vite, Tailwind CSS v4 | Type safety across many API shapes, fast builds, tokens from DESIGN.md |
| State | TanStack Query plus React context | Server state is cached and shared by Query, only cart and auth are global |
| Backend | PHP 8.3, Laravel 13 | Migrations, Eloquent and Sanctum built in, standard and explainable |
| Database | PostgreSQL 16 (Neon in production) | Transactions and row locks for key allocation, pg_trgm for fuzzy search |
| Auth | Laravel Sanctum tokens | Frontend and API live on different domains, Bearer tokens are simple there |
| Frontend hosting | Vercel, from this GitHub repo | Auto deploys the frontend folder on every push to main |
| Backend hosting | Railway, Docker from this GitHub repo, trial plan | Runs a long lived PHP app, which Vercel does not do properly, trial plan and no card |
| Cover art | Steam CDN | Real art at 600x900 for the games sold on Steam, checked link by link |

## Architecture

```text
Browser (React app on Vercel)
  |  JSON over HTTPS
  v
Laravel API on Railway: routes -> thin controllers -> services -> PostgreSQL (Neon)
                                Form Requests validate, API Resources shape replies
```

Full version, with the entity diagram, the trade offs and the reasons:
[ARCHITECTURE.md](ARCHITECTURE.md). Design tokens and how they were taken
from the real Eneba site: [DESIGN.md](DESIGN.md). Every big decision:
[DECISIONS.md](DECISIONS.md). Full agent conversation log:
[AGENT_LOG.md](AGENT_LOG.md).

## Data model

- products: one row per game. Title, unique slug, genre, base price, sales
  count, cover image URL.
- product_platforms: which platforms a game is listed for.
- sellers: name, rating, sales count, verified flag.
- offers: the marketplace heart. One product has many offers, each with its
  own seller, price, region and stock.
- digital_keys: one row per key, with a status of available, reserved or
  sold. A sold key points at the order item that bought it.
- users: name, unique email, hashed password.
- orders and order_items: who bought what, at what price, and which key
  they received.
- homepage_blocks: which homepage blocks exist, their titles, order and
  limits. The homepage is assembled from this table at run time.

The database enforces the rules itself: unique slug, email and key value,
check constraints on status fields, stock never below zero, a trigram index
on product titles, and indexes where the app actually queries.

## API endpoints

| Method and path | What it does | Auth |
|---|---|---|
| GET /api/health | Service and database status | No |
| GET /api/home | All five home blocks plus facets, one request | No |
| GET /api/home/hero | Hero block products | No |
| GET /api/home/best-sellers | Best sellers block | No |
| GET /api/home/deals | Deals block | No |
| GET /api/home/trending | Trending block | No |
| GET /api/home/new-releases | New releases block | No |
| GET /api/products | Store listing, filters, sorting, pagination, facets | No |
| GET /api/products/{slug} | One product | No |
| GET /api/products/{slug}/offers | Seller offers for a product, cheapest first | No |
| GET /api/search?q= | Fuzzy search by name | No |
| POST /api/auth/register | Create an account, returns a token | No |
| POST /api/auth/login | Sign in, returns a token | No |
| GET /api/auth/me | Current user | Yes |
| POST /api/auth/logout | Revoke the current token | Yes |
| POST /api/checkout | Simulated payment, creates an order, returns keys | Yes |
| GET /api/orders | Order history of the signed in user | Yes |
| GET /api/orders/{id} | One of your own orders | Yes |

Errors share one shape across the API: a JSON message, plus an errors map
on validation failures. Status codes: 200 reads, 201 created, 401 signed
out, 404 missing or not yours, 422 validation, payment or stock problems.

## Run it local

You need PHP 8.3 with Composer, PostgreSQL 16, and Node 20 or newer.

Backend:

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
# set the DB_ values in .env to your local PostgreSQL
php artisan migrate --seed
php artisan serve
```

Frontend, in a second terminal:

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

Open http://localhost:5173. Demo login, created by the seeder:
demo@eneba.local with password demo1234.

Test card for checkout: 4242424242424242 passes. A card number ending in
0002 is declined, on purpose, so the failure path can be shown.

## Env vars

Names only. Real values live in the hosting dashboards, never in git.

| Name | Where | What it is for |
|---|---|---|
| VITE_API_BASE_URL | Vercel, frontend build | Base URL of the Laravel API the frontend calls |
| APP_ENV, APP_DEBUG, APP_KEY, APP_URL | Railway service settings, backend | Laravel runtime settings, APP_KEY signs sessions and tokens |
| DB_CONNECTION | Railway service settings, backend | Set to pgsql |
| DATABASE_URL | Railway service settings, backend | Pooled Neon connection string for the app |
| DATABASE_URL_UNPOOLED | Railway service settings, backend | Direct Neon connection, used for migrations |
| DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD | Railway service settings, backend | Split form of the Neon connection, Laravel reads these |
| FRONTEND_URL | Railway service settings, backend | The Vercel site URL |
| CORS_ALLOWED_ORIGINS | Railway service settings, backend | Which frontend origins may call the API |

## Deployment

GitHub is the single source of truth. Vercel deploys the frontend
from this repo, branch main, and Railway deploys the backend from the
same repo. Nobody uploads builds by hand.

- Vercel: the project eneba-marketplace is linked to this repo, root
  directory frontend, production branch main. A push to main deploys the
  frontend on its own.
- Neon: the live database is the original Neon project created
  through Vercel (project snowy-dew-94354895, free plan). Its pooled
  and direct connection strings are shown openly in the Neon console
  Connect panel, so deploy values are read from there and set in the
  Railway service settings only, never in git. Scripted deploys read
  the values from the Neon console because the Vercel reveal gate
  expires codes mid task. A plan to create a fresh Neon project was
  dropped: this project is the database, and the New project button
  is disabled in the Vercel linked org anyway. Neon free does not
  expire, which is why it was picked over Render Postgres.
- Railway: the service eneba-marketplace-api in project
  energetic-smile is created from this repo (GitHub sign up,
  trial plan, no card), builder Docker, root directory backend, so it
  builds the backend Dockerfile. Env vars from the table above are
  set in the Railway service settings only, values read from the
  Neon console. The start command in the Dockerfile runs config
  cache, migrations and the idempotent seed against Neon, then
  serves on the PORT Railway sets. Three hosts were dropped to get
  here: Render wanted a card to create the first free service,
  Hugging Face Docker Spaces on free CPU now need a paid PRO plan,
  and the Koyeb console is gutted after the Mistral takeover, only
  an announcement page, no service creation possible. Full story in
  DECISIONS.md.

## Testing

Backend feature tests (PHPUnit, against a local PostgreSQL test database,
using factories, not seed data):

```bash
cd backend
php artisan test
```

They cover: typo, partial and alias search cases (gta finds Grand Theft Auto V), checkout success with key and
stock drop, failed payment with no key and no order, two buyers racing
for the last key (only one gets it), checkout blocked when signed out,
and one user being unable to read another user order.

Frontend checks:

```bash
cd frontend
npm run build
npm run lint
npm run test:e2e
```

The end to end test (Playwright) walks the full purchase path on the
local stack: home loads, search for a game, open the product, add to
cart, sign in as the demo user, check out, and a key is shown.

## Scope

In, done properly: the purchase path. Homepage blocks, store, fuzzy
search, product page with seller offers, cart, auth, checkout with key
delivery, order history.

| Out | Reason |
|---|---|
| Admin panel | Does not prove the purchase path works |
| Seller portal | Sellers are seeded data in this scope |
| Reviews | Extra tables and pages, proves nothing about buying |
| Wishlist | A second cart in effect, time went to checkout depth |
| Refunds | Needs payment states a simulated payment does not have |
| Real payments | The brief allows simulated payment, no real money on purpose |
| Multi currency | EUR only, one clear price story |

## Known limits, stated honest

- Railway runs on a trial plan: 30 days or $5 of usage, no card.
  When the trial ends the backend stops until the project moves to a
  paid plan. That is a hosting limit of this demo, not an app limit,
  and it is stated here instead of hidden.
- The plain eneba-marketplace.vercel.app URL is taken by an unrelated
  project. The app uses the team alias listed at the top.
- API latency: the API serves with OPcache and parallel workers, and
  parallel page requests no longer queue behind each other. A single
  call still pays a per request database connection to the Neon
  pooler, so individual responses land in about 1 to 3 seconds from
  the checks in AGENT_LOG.md. Same region hosting for the API and the
  database is the fix if this grows past a demo.
- Search understands partial names, typos and the seeded alias list
  (gta, rdr2, fifa, cod and friends). It does not understand synonyms
  or meaning beyond that list. "Football game" will not find a
  football title.
- Cover art is hotlinked from the Steam CDN. Every URL was checked when
  seeded. Three games are not on Steam (Minecraft, Zelda, Gran Turismo 7)
  and show a designed fallback tile instead.
- This build machine cannot open a direct TCP connection to Neon (its
  network proxy blocks port 5432), so the Neon link is proven by the
  Railway service start command running migrations and seed against it,
  not from local.
