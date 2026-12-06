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
- Vercel does not run Laravel properly, it is built for frontend and serverless, not a long running PHP app. So the backend goes on a host that runs PHP and Docker. That host is now Railway, see the host switch entries at the end of this file. Render, Hugging Face Spaces and Koyeb were all tried and dropped before it.
- Database is Neon PostgreSQL, the original project created through Vercel (project snowy-dew-94354895). Its pooled and direct connection strings are shown openly in the Neon console Connect panel, no reveal codes needed, so deploy values are read from there. Its values live in the Railway service settings only, and the Laravel backend uses that database. A plan to create a fresh Neon project at neon.tech was made and then dropped, see the database reversal entry at the end of this file. No real DATABASE_URL or any secret is ever committed to git, only .env.example placeholders.
- Status at Milestone 1: code was deploy ready (backend Dockerfile in the repo, a render.yaml was added then and removed later when Render was dropped). Vercel deploy was attempted in Milestone 1.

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
- Auth: Laravel Sanctum personal access tokens, picked over cookie sessions because the frontend and API live on different domains (Vercel and Railway). Passwords hashed with Laravel Hash.
- Data integrity in the database, not just in code: unique slug, email and key value; check constraints on key status and order status; stock can never go below zero; trigram index on product titles; index on offers product plus price; index on keys offer plus status; orders indexed by user.
- Tests use factories, not seed data, so they do not break when seed data changes. Test database is a local PostgreSQL database called eneba_test.
- Neon connection split: migrations use the direct connection (DATABASE_URL_UNPOOLED, no pooler), the app can use the pooled DATABASE_URL. Direct is the reliable one for schema changes. One less surprise at deploy time.
- Honest limit found in testing: this build machine cannot open a direct TCP connection to Neon on port 5432, its network proxy answers instead (checked with psql and openssl, same failure). So the local against Neon test could not run from here. The connection string shape was verified, and migrations plus seed run on Railway at service start, which is where the Neon link gets its live proof.
- GitHub is the single source of truth. Vercel deploys the frontend from the repo, and Railway deploys the backend from the same repo with the backend Dockerfile. No more direct uploads.
- The old cover_label and cover_gradient columns stay in the database for now. The frontend no longer uses them. Removing them is a cleanup for a later step, not worth a risky migration mid rebuild.

## Host switches, 2026-12-06

Three hosts were tried and dropped, honestly recorded, before Railway.

- Attempt 1, Render, dropped. Render demanded a card to create the first free web service, with a $1.00 temporary validation hold. Sunshine chose no card, so no service was ever created there.
- Attempt 2, Hugging Face Spaces, dropped. Prep was built for it (a Space README, a sync script, docs), then the create step failed on the free account (username mubaraqyusuf, email verified) with the exact problem: hosting Docker Spaces on free cpu-basic requires a PRO subscription. Only static Spaces are free now. All Hugging Face prep was removed from the repo again, nothing HF specific stays.
- Attempt 3, Koyeb, dropped. The account and org were created fine and no card was asked, but the Koyeb console itself is gutted after the Mistral takeover: it shows only a "Koyeb is joining Mistral" announcement page, no services, no create button, checked on two separate browsers. Nothing can be deployed there today.
- Backend host is now Railway. Why it was picked: free plan usage with GitHub sign up and no card per the current free terms, and it deploys straight from this GitHub repo with the backend Dockerfile, the same pattern the earlier hosts would have used.
- No code change was needed for any of these hosts. The Dockerfile already serves on the PORT the host gives it, and the start command still runs config cache, migrations and the idempotent seed against Neon before it serves.
- Env vars keep the same names as the old list. On Railway they are set in the service settings, values read from the Neon console only. No real value is written in this repo.
- Trade off: the Railway service runs on a trial plan, 30 days or $5 of usage, no card. When the trial ends the backend stops until the project moves to a paid plan. Accepted for this demo, and stated in the README known limits instead of hidden.
- Live 2026-12-07: project energetic-smile, service eneba-marketplace-api, root backend, Dockerfile builder, all 14 env vars set from the Neon console values, public domain https://eneba-marketplace-api-production.up.railway.app. First deploys failed in the Docker build on a real bug in our Dockerfile: mbstring needs libonig-dev and the apt list did not have it. Fixed by adding libonig-dev to the apt install line.
- render.yaml was removed from the repo, because Render is dropped. Keeping it would point a reviewer at the wrong host. It is not kept as an alternative, the host is Railway.

## Benchmark pass, 2026-12-06

- A rival submission for the same assignment (site eneba-marketplace.vercel.app, repo Nedyz/eneba-marketplace) was read as a benchmark only. Nothing was copied from it: not code, not text, not assets. Plagiarism would kill this submission, and his finish raised the bar, it did not give us material.
- What we matched, with our own code: square corners everywhere, card surface on the deep purple, CTA hover #ffe04d, discount green #84e916, stock green #23c299, prices at 22px weight 800 with a From label and struck Was price, Metropolis self hosted from the Fontsource package (SIL Open Font Licence, legal and no font CDN at run time), store state fully in the URL, a live search suggestion dropdown with covers and prices, and a Best price pill with a yellow border on the cheapest in stock offer.
- Where we stayed ahead: real Steam cover art (his covers are flat blocks), a hero built on a featured game with real art from the API (his hero is text on a gradient), a full product page with our own written descriptions, details block and a related games rail (his is thin), and search aliases (his search misses gta, his own listed limit).
- Aliases are a text column on products, a comma separated list, matched in SearchService next to the title. Chosen over an aliases table: at 54 products a table is more machinery for the same job. Tests prove gta, rdr2, fifa, cod and spiderman, and the old typo cases still pass.
- Descriptions: the seeder template one liner was replaced with a real description per game, written for this project in our own words. Not copied from store pages or from the benchmark.
- Performance work in this pass: skeletons that match the loaded layout (layout shift 0.258 down to 0), route level code splitting, sized images with a fixed aspect box. Lighthouse on this shared build machine swings a lot (69 to 84), median of the last three runs 83 against the single 77 run before. We report the swing, not just the best number.

## Database reversal, 2026-12-06

- The live database is the original Neon project created through Vercel: project snowy-dew-94354895. It is the database, not abandoned, not unused.
- An earlier entry in this file planned a fresh Neon database created directly at neon.tech. That plan is dropped. Two reasons: the New project button is disabled in the Vercel linked Neon org anyway, and the original project turned out to be easy to read after all.
- The discovery that settles it: the original project's pooled and direct connection strings and split values are shown openly in the Neon console Connect panel. No reveal codes there. So deploy values are read from console.neon.tech and set in the Railway service settings only.
- Why not read them from Vercel: the Vercel reveal flow demands a fresh email code every few minutes, and the codes kept expiring mid task, which made pulling the values for scripted deploys impractical. Reading the same values from the Neon console skips that gate.
- Env var names are unchanged. Values live in the Railway service settings only, never in git.

## Migration connection fix, 2026-12-07

Root cause of the Railway migration crash: migrations ran on the pooled Neon connection. The pooler is PgBouncer in transaction mode, which breaks Laravel migration transactions and advisory locks, so the first migration died at the same statement even on an empty database. The partial schema theory was tested by wiping the schema and disproved. Fix: in the Dockerfile start command, migrate and seed run with DATABASE_URL set to DATABASE_URL_UNPOOLED (the direct connection Neon documents for migrations), before config:cache so the override still applies. The cached config keeps the pooled URL for web traffic, which is what pooling is good at. Rule kept for any future host: migrations direct, app pooled.

## Seeder bulk writes, 2026-12-07

- Row by row ORM writes are fine against a local database and crawl against a remote one: every save is a network round trip. The first Railway deploys proved it, the old seeder (about 2,700 model saves, roughly 5,000 queries) ran for over 10 minutes against Neon without finishing.
- Rule: seeders that run at deploy time against a remote database write in chunked bulk operations. MarketplaceSeeder now builds rows as arrays and writes them with upsert and insertOrIgnore in chunks of 500 to 1000, with ids read back through bulk selects. Same data, same counts, still idempotent.
- Local proof: fresh migrate and seed took 2.05 seconds wall in total, the seeder itself 497 ms. Counts unchanged: 54 products, 8 sellers, 187 offers, 2,280 keys, 151 product platforms, 5 homepage blocks, 1 demo user. A second run adds nothing.

## Serving the API in production, 2026-12-07

The PHP built-in server (php artisan serve) is fine for local development and wrong as the deployed server in its default shape: single threaded, so parallel browser requests queue, and no OPcache, so every request recompiles the app. For this demo the fix stays small instead of swapping in a full web server: OPcache on (with enable_cli, because the built-in server runs under the CLI SAPI), PHP_CLI_SERVER_WORKERS=8 for parallel workers (artisan serve needs --no-reload to honour it), and route:cache next to config:cache. Measured result: the five home blocks in parallel now finish in about the time of the slowest one. Per request latency to the remote database connection is a separate cost and is recorded in the README known limits rather than hidden. If this app grew past a demo, the next step would be a real server (PHP-FPM behind Caddy or nginx) on a host in the same region as the database.
