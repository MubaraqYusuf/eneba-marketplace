# Decisions

Short notes on every big call in this project, and why. Sunshine has to be able to explain all of this, so the reasons are plain.

## Stack

- Backend: PHP with Laravel. Sunshine chose Laravel over plain PHP. Reasons: migrations, Eloquent models, routing and auth tools come built in, so we build faster and the code stays standard. Risk: framework magic can hide how things work. Fix: controllers stay thin, one job each, and real logic goes in small, readable places we can point at.
- Frontend: React with TypeScript and Vite. Type safety helps because the frontend uses many API response shapes. A type error fails the build instead of breaking in the browser.
- Database: PostgreSQL. Reasons: free hosting is easy, local and production behave the same, transactions and row locks help us never sell the same digital key twice, and the pg_trgm extension gives fuzzy search for typos later.
- Repo: public GitHub repo called eneba-marketplace, monorepo layout. Frontend in frontend/, backend in backend/, docs in the root.

## Scope

Done properly, in this order: store with filters, sorting and search; homepage built from separate backend blocks; fuzzy search; product page with competing seller offers; auth; checkout with simulated payment that issues a real digital key from stock; order history.

Cut, and why:
- Real payments: cut. The brief allows simulated payment and no real money should touch this project.
- Admin panel and seller onboarding: cut. Not required, and it would take time away from the buying flow.
- Reviews, wishlist, refunds: cut. Nice extras, not part of the core marketplace path.
- Multi currency: cut. Region is a filter on offers, prices stay in EUR. Simpler data, same lesson.

## Hosting split

- Frontend goes on Vercel, project name eneba-marketplace. The public link we submit is the Vercel link.
- Vercel does not run Laravel properly, it is built for frontend and serverless, not a long running PHP app. So the backend goes on Render or a similar host that runs PHP and Docker.
- Database is Neon PostgreSQL, created through Vercel (Storage, Create Database, Neon). Neon gives one DATABASE_URL. The Vercel project gets it injected for the frontend project, and the same Neon database is used by the Laravel backend on Render through its DB settings. No real DATABASE_URL or any secret is ever committed to git, only .env.example placeholders.
- Status at Milestone 1: code is deploy ready (backend Dockerfile and render.yaml are in the repo). Vercel deploy is attempted in Milestone 1. Render signup is done by Sunshine in the browser, the backend deploy follows once that account is ready.

## Data model calls

- One product, many offers. Offers hold price, region, stock and seller. That is what makes this a marketplace and not a simple shop.
- Digital keys are their own table with a status (available, reserved, sold). Checkout will lock a key row inside a transaction so two buyers cannot get the same key.
- digital_keys.order_item_id has no foreign key on purpose, order_items.digital_key_id already points the other way and two foreign keys would be circular.
- Homepage blocks are rows in the database with position and is_enabled, plus one API endpoint per block later, so the frontend hardcodes nothing.
- Cover art: no copied assets, no Eneba logos, no scraped covers. Each product has a cover_label and a cover_gradient, we draw our own tiles. Game titles are just names.

## Style rule for this repo

- No em dashes or en dashes anywhere, in docs or code. Plain hyphens and commas only.
- Docs are short, direct and simple. If Sunshine cannot explain it, it does not go in.

## Enterprise rebuild, December 2026

- The Milestone 1 placeholder frontend was scrapped, not patched. Sunshine rated it 0 out of 10: gradient boxes as fake covers, hardcoded cards, a disabled search bar, milestone text in the hero, and a logo that said eneba clone. None of that is a real shop. It was replaced in full.
- Design first: DESIGN.md was written before any page code. Tokens were pulled from the real Eneba CSS files served on their static domain. Verified: page purple #4618ac, panel #351183, deep #1f0a4d, elevated #5825cc, yellow accent #fad318, hover #f0a613, text white, secondary #dcd8e6, muted #b3aac9, Metropolis font, 1200px container, breakpoints 600, 930 and 1200. Labelled guesses: card radius, card ratio, grid columns, exact price colour. We do not use the Metropolis font file, it is theirs. We use a system sans stack.
- Card ratio is portrait 2:3. Support: one cover rule in their CSS uses padding top 140 percent (a tall portrait box), and Steam library art is 600x900, which is exactly 2:3.
- Cover art: real Steam CDN covers. App ids were checked one by one against the Steam store search API and app details API, and every cover URL was checked with a live request. 51 of 54 games have a Steam cover. Minecraft, The Legend of Zelda: Tears of the Kingdom and Gran Turismo 7 are not sold on Steam, so they use the designed fallback tile: solid panel colour, full title in strong type. No gradients, no initials.
- Frontend stack: Tailwind CSS v4 (tokens live in CSS variables from DESIGN.md), React Router, TanStack Query, lucide icons. TypeScript strict was already on and stays on.
- Frontend structure is feature based: features/catalog, features/product, features/cart, features/auth, features/orders, plus shared components, one typed API client, DTO types in one place. No fetch calls in page components. Cart and auth are the only global state, everything else is server state in TanStack Query. Reason: server data is shared and goes stale, Query handles that. Cart and auth are session data, context is enough.
- Backend structure: routes only map, controllers stay thin, Form Requests do all validation, services hold the logic (HomeBlockService, CatalogService, SearchService, OfferService, AuthService, CheckoutService, OrderService), API Resources shape every response. No repository layer for show. The only complex query, fuzzy search, hides inside SearchService.
- Auth: Laravel Sanctum personal access tokens, picked over cookie sessions because the frontend and API live on different domains (Vercel and Render). Passwords hashed with Laravel Hash.
- Data integrity in the database, not just in code: unique slug, email and key value; check constraints on key status and order status; stock can never go below zero; trigram index on product titles; index on offers product plus price; index on keys offer plus status; orders indexed by user.
- Tests use factories, not seed data, so they do not break when seed data changes. Test database is a local PostgreSQL database called eneba_test.
- Neon connection split: migrations use the direct connection (DATABASE_URL_UNPOOLED, no pooler), the app can use the pooled DATABASE_URL. Direct is the reliable one for schema changes. One less surprise at deploy time.
- Honest limit found in testing: this build machine cannot open a direct TCP connection to Neon on port 5432, its network proxy answers instead (checked with psql and openssl, same failure). So the local against Neon test could not run from here. The connection string shape was verified, and migrations plus seed run on Render at service start, which is where the Neon link gets its live proof.
- GitHub is the single source of truth. Vercel deploys the frontend from the repo, Render deploys the backend from the same repo. No more direct uploads.
- The old cover_label and cover_gradient columns stay in the database for now. The frontend no longer uses them. Removing them is a cleanup for a later step, not worth a risky migration mid rebuild.
