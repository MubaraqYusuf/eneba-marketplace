# eneba-marketplace

A game key marketplace in the style of Eneba, built for the Eneba Intern Assignment 2027.

Buyers can browse a store, filter and search, compare offers from different sellers on a product page, sign in, check out with a simulated payment, and get a digital key. Sellers, offers, keys, orders and homepage blocks are all real database data.

## Project structure

- `frontend/` React with TypeScript, built with Vite. Plain CSS for now, Eneba style colours (dark purple, bright purple buttons, amber prices).
- `backend/` Laravel API in PHP. Controllers stay thin. Eloquent models and migrations hold the data model.
- `DECISIONS.md` every architecture and scope call, with reasons.
- `AGENT_LOG.md` full agent chat log for this project, a required submission deliverable. Updated every milestone.
- `render.yaml` and `backend/Dockerfile` deploy setup for the backend.

## Data model in one line each

- products: the game itself, title, slug, genre, base price, cover label and gradient.
- product_platforms: which platforms a product is on (Steam, Xbox, PlayStation, Nintendo Switch, PC).
- sellers: marketplace sellers with rating and sales count.
- offers: one product sold by one seller at one price, region and stock level.
- digital_keys: the actual keys, one row per key, status available, reserved or sold.
- users: buyers. Demo user is seeded, see below.
- orders and order_items: what a user bought, at what price, and which key they got.
- homepage_blocks: which homepage blocks exist, their order and config. The frontend will only render what the API sends.

## Run it local

Backend (needs PHP 8.3+, Composer, PostgreSQL):

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
# set the DB_ values in .env to your local PostgreSQL
php artisan migrate:fresh --seed
php artisan serve
```

Health check: open http://localhost:8000/api/health and you should get JSON with status ok.

Frontend (needs Node 20+):

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

Frontend env: `VITE_API_BASE_URL` points at the backend API, local default is `http://localhost:8000/api`.

Demo login (after seeding): email `demo@eneba.local`, password `demo1234`. Seeded data: 54 games, 8 sellers, 187 offers, 2280 digital keys, 5 homepage blocks. The seeder is safe to rerun, it uses updateOrCreate and firstOrCreate, counts stay the same.

## Env vars

Backend: `APP_KEY`, `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. On Render these come from the Neon database (Neon gives a DATABASE_URL, we map its parts into the DB_ values in the Render dashboard, never in git).

Frontend: `VITE_API_BASE_URL`, set on Vercel to the public backend URL once the backend is live.

## What is done and not done

Done in Milestone 1:
- Monorepo scaffold, Laravel API, React TypeScript app.
- PostgreSQL migrations for all tables above, Eloquent models with relationships.
- Idempotent seeders with a realistic catalogue, sellers, offers, keys, homepage blocks and a demo user.
- GET /api/health endpoint. Frontend builds clean and shows API status.
- Deploy ready backend (Dockerfile, render.yaml).

Not done yet, planned next:
- Store API and UI with filters, sorting, pagination (Milestone 2).
- Homepage block endpoints, one per block, and the homepage UI (Milestone 3).
- Fuzzy search with pg_trgm (Milestone 4).
- Product page with seller offers (Milestone 5).
- Auth with JWT (Milestone 6).
- Checkout, simulated payment, key allocation, order history (Milestone 7).
- Final deploy and smoke test (Milestone 8).

## Deploy status at Milestone 1

- Frontend is live on Vercel: https://eneba-marketplace-mubaraqyusuf.vercel.app (project eneba-marketplace, team mubaraqyusuf). Heads up: the plain eneba-marketplace.vercel.app address belongs to someone else, Vercel gave us the team alias instead.
- Backend is not deployed yet. Render account setup comes first, then the Docker deploy from render.yaml.
- Neon database is not created yet. The Vercel connector cannot create Neon storage, so it is a manual step in the Vercel dashboard (Storage, Create Database, Neon). No DATABASE_URL is in this repo.

## Deploy plan

- Frontend: Vercel, project `eneba-marketplace`, root directory `frontend`. This is the public link we submit.
- Backend: Render, Docker, using `backend/Dockerfile` and `render.yaml`. Vercel cannot run Laravel properly, so the PHP app needs a host like Render.
- Database: Neon PostgreSQL created through Vercel Storage. The backend on Render connects to the same Neon database.
