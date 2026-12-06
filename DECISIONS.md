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
