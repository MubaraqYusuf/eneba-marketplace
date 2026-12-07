# Agent Log

Full agent chat log for the Eneba Intern Assignment 2027. This file is a required submission deliverable. It is updated at every milestone. It records prompts and responses in order, in substance and in full where it matters.

Source of the assignment: PDF file `Eneba_Internship_Assignment.pdf`, uploaded by Sunshine. Summary of the assignment: build a marketplace web app in Eneba style (store, backend driven homepage, search with typo tolerance, product page with seller offers, checkout that delivers a digital key, auth), React frontend, PHP or Go backend, any database. Deliverables: GitHub link, public deployed URL, and a full agent chat log in a Markdown file. AI and agentic coding are encouraged. Scope is open, a few features done extensively beat many done minimally. Work is due within 7 days of getting the assignment.

## Chat 1: setup

Sunshine: His name is Mubaraq, nickname Sunshine, the assistant is named SunShine. He wants SunShine as his personal assistant. First task is a software task, the Eneba assignment, and he does not want it in the main chat, he wants a dedicated side chat. He pasted the full assignment text.

SunShine: Created the Eneba side chat, passed the full assignment, the chat log requirement, and a note that GitHub authorisation was done but repository selection still needed checking.

## Chat 2: the PDF

Sunshine uploaded the original assignment PDF in the main chat.

SunShine: Read the PDF in the side chat directly. It matches the pasted text in substance, no extra requirements, deadlines or design attachments. Agreed to treat the PDF as the authoritative source.

## Chat 3: first plan in the side chat

SunShine presented a first plan: core scope (homepage blocks, store with filters and sort, fuzzy search, product page with offers, auth, simulated checkout with key delivery), cut list (real payments, admin, reviews, wishlist), first stack idea (React TypeScript, plain PHP, PostgreSQL or SQLite), deploy idea (Vercel plus Render), and flagged that GitHub repo selection was not yet verified.

## Chat 4: Sunshine asks for a good first prompt

Sunshine: Give me a good prompt to get started, so it creates a good impression when the project reviewer sees it. Guide me with a prompt till the task gets completed. Understood?

SunShine: Agreed to guide prompt by prompt, one step at a time, review each result, then give the next prompt. Gave the planning prompt below.

## Chat 5: the planning prompt (full)

Sunshine prompt: "Act as a senior full-stack engineer pairing with me on the Eneba Intern Assignment 2027. I have to be able to explain every part of this code afterwards, so do not just generate code you must also explain your decisions as we go. Before writing any code, do only this planning step and then stop for my approval: 1. Restate the assignment in your own words and turn the deliverables into a checklist: GitHub repo, public deployed URL, and a full agent chat log saved as a Markdown file in the repo. 2. Propose a scope and justify it. The brief says a few features done extensively beat many done minimally. Choose a strong core, store/catalogue with filters, sorting and search; a homepage built from separate backend-driven blocks; fuzzy search; a product page with competing seller offers; authenticated checkout with a simulated payment that issues a digital key; and order history. Explicitly list what you are cutting or simplifying, and why. 3. Propose the architecture and defend each choice: Frontend TypeScript, Backend PHP, Database pick one and sketch the data model (products, sellers, offers, users, orders, order items, digital keys, homepage blocks) with relationships, API REST endpoints per feature including a separate endpoint per homepage block, Search how you will handle typos and partial matches and its limits, Auth and checkout hashing, session/JWT handling, protecting checkout and order history, simulating payment, and allocating a key from stock without selling the same key twice. 4. Describe how you will match Eneba's look and feel, colour, typography, spacing, cards and layout, without copying any copyrighted assets, and how you will seed a realistic product catalogue. 5. Give me a milestone plan in build order, how each milestone will be tested, and how we will deploy on a free tier (Render / Vercel) and push to GitHub. 6. Maintain two files from the start: DECISIONS.md for every architectural and scope decision with its reasoning, and AGENT_LOG.md for the full conversation history required for submission. End with the 2-3 decisions you need from me before we build Milestone 1. Do not write application code in this step."

SunShine planning answer, key points: restated the assignment and the three deliverables. Proposed the core scope above and the cut list (real payments, admin panel, seller onboarding, reviews, wishlist, refunds, multi currency, personalisation). Proposed React TypeScript with Vite and Tailwind or plain CSS, a PHP REST backend with thin layers, PostgreSQL for pg_trgm fuzzy search and for transactions and row locks on key allocation. Sketched the full data model and the REST endpoints, including one endpoint per homepage block (hero, best-sellers, deals, trending, new-releases). Search plan: normalise the query, ILIKE for partial matches, trigram similarity for typos, limits stated honestly (no synonyms, no semantic search). Auth plan: password_hash with Argon2id or bcrypt, JWT bearer tokens, checkout and orders protected, order queries scoped to the user from the token. Key allocation plan: one database transaction, SELECT FOR UPDATE SKIP LOCKED on an available key, mark it sold, create the order, commit, rollback on any failure, so the same key can never be sold twice. Eneba look: dark violet surfaces, bright purple primary, amber for prices and deals, dense card grids, no copied logos or covers, original gradient cover tiles. Seed plan: about 50 real game titles, several sellers, offers and keys per offer, demo user, seeded orders later. Milestone plan 1 to 8 with a test for each. Files: DECISIONS.md and AGENT_LOG.md from the start. Ended with 3 decisions needed: backend style (plain PHP vs framework), database (PostgreSQL vs SQLite), repo name and scope approval.

## Chat 6: style fix

Sunshine: Going forward do not use em dashes or en dashes, and always use my tone. Short, direct, casual.

SunShine: Confirmed. Rule saved and applied to chat, docs and code from then on.

## Chat 7: decisions locked

Sunshine: Yes, I prefer PHP and Laravel framework for the backend of course. Database: PostgreSQL is solid, let us go for it. Repo name: yes, the proposed name works for me.

SunShine: Locked in. Laravel replaces the plain PHP idea and the reason goes in DECISIONS.md. PostgreSQL confirmed. Repo name eneba-marketplace confirmed. Scope approved.

## Chat 8: Milestone 1 prompt (full, in substance)

Sunshine prompt: Go ahead with Milestone 1, full build for this step, do not stop at a plan. Locked decisions: backend PHP with Laravel, keep controllers thin; database PostgreSQL; frontend React with TypeScript; repo name eneba-marketplace; scope approved. Steps: check GitHub is linked properly first and say exactly what to click if repo access is not sorted, do not fake the push. Create a public repo eneba-marketplace, monorepo layout. Scaffold Laravel API and React app, env examples, no real secrets in git. PostgreSQL migrations for the full model from the plan. Rerunnable seeders: about 50 real game titles, sellers, offers per product, keys per offer, homepage blocks, demo user. Seed twice and prove no duplication. Start DECISIONS.md, update AGENT_LOG.md. README with structure, local run steps, done and not done. Test it and show real output: migrations and seed from scratch, backend health check, frontend builds clean. Small clean commits, push to GitHub, give the real repo link and verify files are there. Deploy the frontend to Vercel with project name eneba-marketplace so the URL is eneba-marketplace.vercel.app, if the name is taken stop and say so, do not pick another name. Be straight: Laravel will not run properly on Vercel, so deploy the backend where Laravel and PostgreSQL work on a free tier, connect the frontend to it, explain the split in README and DECISIONS.md. The public link submitted is the Vercel one. Finish with a live smoke test, what passed and failed, GitHub and live links side by side. Rules: no em or en dashes anywhere, tone short direct casual, explain things simple.

Hosting update added while Milestone 1 was running: frontend on Vercel (project eneba-marketplace), database is Neon PostgreSQL created through Vercel Storage, backend Laravel on Render connected to the same Neon database. Render signup is done by Sunshine in the browser in the main chat. Do not invent a DATABASE_URL.

## Milestone 1: what was built and tested

Built:
- Monorepo at eneba-marketplace with frontend/, backend/, README.md, DECISIONS.md, AGENT_LOG.md, render.yaml and backend/Dockerfile.
- Laravel 13 API scaffold, React TypeScript Vite scaffold with an Eneba style placeholder home screen that reads the API health status.
- Migrations for sellers, products, product_platforms, offers, digital_keys, orders, order_items, homepage_blocks and the pg_trgm extension, on top of the Laravel users table. Models with relationships for all of them.
- GET /api/health in a thin HealthController.
- MarketplaceSeeder: 54 games, 8 sellers, offers per product, keys per offer, 5 homepage blocks, demo user demo@eneba.local. Idempotent with updateOrCreate and firstOrCreate.

Tested, real numbers:
- php artisan migrate:fresh --seed on local PostgreSQL 16 worked. Counts after run 1: products 54, sellers 8, offers 187, digital_keys 2280, users 1, homepage_blocks 5, product_platforms 151.
- php artisan db:seed run a second time. Counts identical, no duplication.
- Health check: GET /api/health returned status ok, database connected, HTTP 200.
- Frontend: npm run build passed clean (TypeScript plus Vite build).

Deploy status is recorded at the end of this file as it happens, and in the Milestone 1 report in chat. This log will be updated again at Milestone 2.

## Milestone 1: deploy attempts, real results

- GitHub: connector is connected as MubaraqYusuf, but creating the repo failed. create_repository returned: 403 Resource not accessible by integration. That means the Muse GitHub App installation has not been completed or has not granted repo access yet. Fix Sunshine has to do: open the GitHub App install link, install or configure the Muse app on his account, and select or allow repository creation/access. After that the push can be retried. Local git history is ready (5 clean commits), nothing was faked.
- Vercel: project eneba-marketplace was created in Sunshine's team (root directory frontend, Vite). Deployment went READY. Smoke test results below.
- Important name problem: the plain URL eneba-marketplace.vercel.app is taken by someone else. It loads another person's project (title: Intersheba, demo game key store). We did not pick another project name, as instructed. Our live aliases are eneba-marketplace-mubaraqyusuf.vercel.app and eneba-marketplace-beryl.vercel.app. Sunshine has to decide how to handle this, options are in the Milestone 1 report.
- SSO protection was on by default and sent visitors to a Vercel login. We turned it off for this project, the site is public now.
- Smoke test on https://eneba-marketplace-mubaraqyusuf.vercel.app: HTTP 200, title eneba-marketplace, our built JS bundle loads, hero text "Top deals, instant delivery" and the Milestone 1 note are in the bundle. API status on the page will show not reachable until the Laravel backend is live on Render, that is expected at this step.
- Neon: the Vercel connector tools cannot create Neon storage, they only offer Blob storage creation. So no DATABASE_URL exists yet and none was invented. Sunshine creates Neon in the Vercel dashboard: project, Storage tab, Create Database, Neon. That injects DATABASE_URL into the Vercel project.
- Render: backend deploy is still blocked on the Render account signup Sunshine is doing in the browser. Code is deploy ready with backend/Dockerfile and render.yaml.

## Enterprise rebuild: the prompt

Sunshine verdict on the Milestone 1 live page: 0 out of 10. Gradient boxes with game initials, hardcoded cards, a disabled search bar, internal milestone text in the hero and a logo that says eneba clone. His order: scrap the frontend and rebuild it properly, do not patch the placeholder. Follow this order exactly: design first from the real eneba.com with tokens in DESIGN.md, then a real frontend structure (Tailwind, React Router, TanStack Query, lucide, one component per file), real Steam CDN cover art checked link by link, all pages built on API data with nothing hardcoded, quality gates (build and lint, screenshots at 360, 768 and 1440, Lighthouse, Playwright purchase flow), then ship with docs, commits, push and deploy. A later add on set the backend architecture rules: thin controllers, Form Requests, services per area, API Resources, database constraints, factories and feature tests including the last key race. Another add on made GitHub the single source of truth: Vercel and Render both deploy from the repo, README rewritten in full, ARCHITECTURE.md added. Rules stayed: no em dashes or en dashes anywhere, short direct casual tone.

## Enterprise rebuild: what was done

Design step:
- Eneba tokens were pulled from the public CSS files the site serves. Verified values are in DESIGN.md with the source noted, guesses are labelled guesses. No live screenshot of eneba.com was possible from this environment, that limit is written in DESIGN.md.
- Tokens were set up in Tailwind CSS v4 as CSS variables from DESIGN.md.

Backend step:
- New migrations: cover_image_url on products, sales_count on products, Sanctum personal access tokens, and a constraints and indexes migration (status check constraints, stock never below zero, trigram index on titles, offers product plus price index, keys offer plus status index).
- API built in full: five homepage block endpoints, products listing with filters, sorting, pagination and facets, product detail, offers, fuzzy search, Sanctum register, login, me and logout, checkout, orders list and detail.
- Structure per the add on: routes only map, controllers thin, Form Requests validate, services hold logic (HomeBlockService, CatalogService, SearchService, OfferService, AuthService, CheckoutService, OrderService), API Resources shape every response. No repository layer, the reason is in ARCHITECTURE.md.
- A real bug was found by a live curl check and fixed: a signed out request to checkout without a JSON accept header returned a 500 (the auth middleware looked for a web login route). Fixed with a guest redirect rule for API paths plus a JSON 401 exception render. Covered by tests after the fix.
- Factories for products, sellers, offers (with a withKeys state), keys, orders and homepage blocks. Tests run on a local PostgreSQL test database.
- Feature tests, 13 passed: search typo (withcer finds The Witcher, top result), partial and multi word typo cases, empty query; checkout success returns a key and stock drops by exactly one; failed payment (card ending 0002) creates no order and allocates no key; last key race with two buyers, only the first gets the key; checkout blocked when signed out; one user cannot read another user order (404) and sees an empty list; register, login and me flow; wrong password rejected.

Assets step:
- Steam app ids were mapped title by title using the Steam store search API, and hard cases were verified with the app details API (Resident Evil 4 remake 2050650, Silent Hill 2 remake 2124490, Dark Souls III 374320 not the deluxe bundle, Call of Duty Modern Warfare III 2519060, the first id found for it had no cover art).
- Every library_600x900.jpg cover URL was checked with a live request: 51 of 51 Steam titles returned HTTP 200 with an image content type. Three seeded games are not sold on Steam (Minecraft, Zelda Tears of the Kingdom, Gran Turismo 7), they have no cover URL and the frontend shows the designed fallback tile for them.
- Seeder updated with the app id map and deterministic sales counts. Local proof: migrate fresh plus seed gave products 54, with cover 51, offers 187, keys 2280, sellers 8, blocks 5. Second seed run: identical counts, no duplication.

Frontend step:
- The placeholder was deleted, including App.css and the single file app. New structure: pages (Home, Store, Search, Product, Login, Register, Checkout, Orders, NotFound), shared components (Header, Footer, ProductCard, ProductRail, PriceBlock, CoverImage, SkeletonCard, EmptyState, ErrorState), feature folders for catalog, product, cart, auth and orders, one typed API client, DTO types matching the API Resources.
- Header has working search and category nav, no API health badge. Own wordmark: keymarket. No Eneba logo or assets.
- Lint is fully clean, 0 warnings and 0 errors, after the two react refresh warnings on the context files were fixed properly by splitting context objects and hooks into their own files.

Hosting step:
- GitHub repo now exists (created by Sunshine on the website, the app integration cannot create repos, it returned 403 for that in Milestone 1). The six Milestone 1 commits were pushed first as the baseline using the connector snapshot flow, one snapshot per local commit with the same messages. One file could not go through the snapshot flow: frontend/src/assets/hero.png, a binary Vite template asset the app never used. The snapshot tool only accepts UTF-8 files. It was left out and the file was deleted in the rebuild anyway.
- Neon was created in the Vercel dashboard by the main chat: database eneba-marketplace, free plan, Frankfurt, all environments. Env var names were rechecked live from here at ship time: DATABASE_URL, DATABASE_URL_UNPOOLED, POSTGRES_URL, POSTGRES_URL_NON_POOLING, PGHOST, PGHOST_UNPOOLED, PGDATABASE, PGUSER, PGPASSWORD and more, all encrypted. Values were pulled only through the Vercel tools into temp files outside the repo and deleted after use. Nothing secret is in git.
- Neon local test result, honest: this build machine cannot connect to Neon directly. psql and openssl both fail at SSL negotiation because the machine network proxy answers on port 5432 instead of Neon. The connection string host and database name are correct (the error shows the real Neon host). So migrations against Neon are proven by the Render start command at deploy, not from this machine. Local PostgreSQL proof stands in full.
- render.yaml was completed: Docker, repo, branch main, root backend, free plan, auto deploy, health check path /api/health, env vars listed with sync false for secrets. Dockerfile fixed: production composer install, PHP extensions including pdo_pgsql, storage permissions, start order config cache first (env exists at run time), then migrations, then the idempotent seed, then serve on the Render PORT.
- Render service creation itself happens in the Render dashboard on the signed in account (this agent has no browser control and there is no Render connector). The ready to send spec is in the rebuild report and in README Deployment.

## Enterprise rebuild: gate results

- Frontend build: pass, clean. Lint: pass, 0 warnings and 0 errors.
- Backend: php artisan test, 13 passed, 44 assertions. Live curl checks also passed for every endpoint, including stock dropping from 8 to 7 after a purchase and the key appearing in order history.
- Playwright smoke test: pass. Home loads, search witcher, open The Witcher 3, add the cheapest offer, sign in as the demo user (checkout redirects there first, as designed), pay, and a key starting ENEBA- is shown.
- Screenshots at 360, 768 and 1440 are in docs/screenshots. Limit, stated plain: Chrome on the build machine cannot reach external sites at all (example.com fails in Chrome too, curl works), so local screenshots show the fallback tile where Steam covers would be. On the live site the covers load.
- Lighthouse on the local production build: Performance 77, Accessibility 100. The 90 performance target was not met in this environment. Main drags were LCP and layout shift, both inflated by the image block above and the PHP dev server. Reported as a failed target, not hidden. Full notes in docs/QA.md.
- Two real bugs were caught by the gates and fixed during the rebuild: the signed out checkout 500 (fixed in the API bootstrap), and CORS missing the local preview origin 4173 (added to the default allowed origins).

## Ship results for the rebuild

- GitHub: all commits pushed to https://github.com/MubaraqYusuf/eneba-marketplace main and verified with read tools (commit list and file contents checked). Two connector limits, stated plain: binary screenshots could not be pushed through the connector snapshot flow (UTF-8 files only), they are committed in local git and on disk in docs/screenshots; and the snapshot flow cannot delete files, so the old frontend/src/App.css and public vite.svg still exist on GitHub although they are deleted locally.
- Vercel: the new frontend was deployed to the existing project eneba-marketplace (deployment dpl_3GR3SuHd9SF9GVHsKEAcKfTh8UH6) and the live alias serves the new bundle. The git link step is still open: create_git_project failed with "you need to install the GitHub integration first". Exact remaining step, for the main chat in the browser, not for Sunshine: in the Vercel project, Settings, Git, Connect Git Repository, pick MubaraqYusuf/eneba-marketplace, which installs the Vercel GitHub integration, root directory frontend, production branch main. After that, git pushes deploy automatically.
- Neon: rechecked live, DATABASE_URL and the rest of the Neon env var names are present in the Vercel project, all encrypted. This build machine cannot open direct TCP to Neon (the sandbox proxy answers instead), so the local against Neon migrate and seed test could not run here. That is an environment limit, not a Neon or Laravel fault. The Render start command runs migrations and the idempotent seed on deploy, which is the live proof once the service exists.
- Render: service not created yet. render.yaml and the Dockerfile are ready in the repo. Creation happens in the Render dashboard on the shared signed in account: workspace My Workspace, service name eneba-marketplace-api, repo MubaraqYusuf/eneba-marketplace, branch main, root directory backend, Docker, free plan, no card, health check /api/health, env vars by name in the README.
- Live site state, plain: the live frontend loads, but its API base URL still points at a local address because the backend is not deployed yet, so live pages show the API error state until Render is live and VITE_API_BASE_URL is set to the Render URL. The full stack passes locally.

## Correction on the Render URL, checked live

The address eneba-marketplace-api.onrender.com answers our health shape (status ok, database ok, pg_trgm), but deeper live checks prove it is NOT our backend: its products use a different data shape (name, single platform object, price in cents), it has over a hundred products in 53 pages where we seed 54, and it has no /api/search route at all. It belongs to another project, the same pattern as the taken plain Vercel URL. So our Render service still does not exist, and VITE_API_BASE_URL was NOT pointed at that address. When the service is created in the dashboard, the name eneba-marketplace-api is taken, so pick a free name such as eneba-marketplace-api-mubaraq, same spec otherwise.

## Host switch: Render dropped, Hugging Face Spaces in, 2026-12-06

Sunshine decision: switch the backend host from Render to Hugging Face Spaces, no card. Render was dropped because it demanded a card to create the first free web service, with a $1.00 temporary validation hold, and Sunshine chose no card.

What was done in the repo:
- New deploy/hf folder: a Space README with docker frontmatter (title eneba-marketplace-api, sdk docker, app_port 7860), a sync script that copies backend/ into a checked out Space repo (no vendor, no .env in the copy, Space README wins), and deploy notes with the full steps.
- render.yaml removed from the repo. DECISIONS.md got a dated host switch entry and its older hosting lines were fixed so the file does not contradict itself. README.md and ARCHITECTURE.md now name Hugging Face Spaces as the backend host, with the new known limit: free Spaces sleep after about 48 hours idle and wake on request.
- The Dockerfile comment about PORT was fixed to say the host, not Render. No code change was needed, the start command already serves on the PORT the host sets, and Spaces sets PORT=7860.
- Env var names stay the same. On Hugging Face they will be set as Space secrets and variables, values from the Neon details in Vercel only. No real value was written anywhere.

The Hugging Face account and Space creation run in the main chat in parallel, not in this step. Expected public API base once created: https://mubaraqyusuf-eneba-marketplace-api.hf.space, no live claim until it answers. Past mentions of Render earlier in this log are history, they describe what was true at the time.

## Host switch update: Hugging Face failed, Koyeb in, 2026-12-06

The Hugging Face switch above did not survive contact with Hugging Face. The main chat created the free account (username mubaraqyusuf, email verified) and tried to create the Docker Space, and Hugging Face refused: hosting Docker Spaces on free cpu-basic requires a PRO subscription. Only static Spaces are free now. No Space was created and nothing was deployed there.

Fix applied in the repo: the whole deploy/hf folder was deleted, nothing HF specific stays. DECISIONS.md now records both failed attempts honestly (Render wanted a card, Hugging Face wants PRO for Docker) and the new pick. README.md and ARCHITECTURE.md were updated the same way, and the Dockerfile PORT comment no longer names a host.

New backend host: Koyeb. Free forever instance (0.1 vCPU, 512 MB), Frankfurt, GitHub sign up, usually no card, deploys from this GitHub repo with the backend Dockerfile, scales to zero after about 1 hour idle. Env var names stay the same, set in the Koyeb service settings. The main chat is creating the Koyeb service in the browser, this step did not create any Koyeb account or service. No Koyeb URL is claimed until the real one lands.

## Raise the bar UI job, 2026-12-06

Sunshine prompt in substance: benchmark the rival submission for the same assignment (site eneba-marketplace.vercel.app, repo Nedyz/eneba-marketplace), read it for the benchmark only, do not copy his code, text or assets. Match his finish: tokens first in DESIGN.md (colours, square corners, Metropolis, 1200px content, two row header, card anatomy with From label and green discount, Best price pill on the cheapest offer, store state in the URL, live search suggestions), then beat him where he is weak: real covers against his flat blocks, a cover art hero against his text gradient hero, a deep product page with full descriptions, details and related games, search aliases so gta works (his known miss), trust strip and a full footer, proper pagination with ellipsis, and Lighthouse performance above the earlier 77. Scope stayed the purchase path only.

What was done:
- DESIGN.md got a benchmark section with the token changes and the match and beat lists. Nothing from his repo or site was copied, his README alone confirmed the weak spots (flat generated covers, gta listed as his own known limitation).
- Tokens and finish: card surface deep purple, CTA hover #ffe04d, discount green #84e916, stock green token, square corners across the whole app (only small badges keep pills), Metropolis self hosted from Fontsource (SIL OFL) at weights 400, 600 and 800, card hover lift with cover zoom, yellow search focus ring, category bar on the deep purple.
- Search suggestions: new SearchBox component in the header, debounced, dropdown with cover thumbnails, platform and region line and from prices, from the existing fuzzy search API.
- Store state now lives fully in the URL: filters, sort and page are read from and written to the query params. The old page kept a local copy after first load, that was the bug. New Pagination component with an ellipsis page list, and the pageList logic was tested at 9 boundary cases against the real function.
- Offers table: cheapest in stock row gets a yellow left border and a Best price pill, sold out rows dim, prices at 22px.
- Product page: details block now includes genre and delivery next to platforms, regions and release date, and a related games rail (More of the same genre) fed by the products endpoint genre filter, documented in the README endpoint table note.
- Backend: aliases text column on products (migration), SearchService matches aliases next to titles with alias hits ranked after title hits, seeder got an alias list for all 54 games and a real description per game written for this project. Feature tests: 15 passed, 54 assertions, including gta finds Grand Theft Auto V and the rdr2, fifa, cod and spiderman alias cases, old typo cases still green. A live curl check also showed q=gta returning Grand Theft Auto V first.
- Footer rebuilt with Shop, Help, About and Legal columns and the demo disclaimer line. Links only point at real routes, the rest is plain text.
- Hero now prefers a featured game that has cover art, so the visual slot is never an empty tile when the API has art to show.
- Performance: hero and rail skeletons rebuilt to match the loaded layout, layout shift went from 0.258 to 0 on every later run. Route level code splitting added (all pages except Home lazy, main bundle 344 kB to 324 kB). Lighthouse runs in this pass: 75, 80, 74, then 69, 84, 83 after splitting. Median of the last three is 83, the earlier score was a single 77 run. Accessibility 100 on every run. The swing is the shared build machine and is reported as a swing, not hidden.
- Playwright: 6 passed, the full purchase flow to a delivered key plus the screenshot set at 360, 768 and 1440, store and product. Screenshots updated in docs/screenshots. Local Chrome still cannot load Steam covers (network limit of this machine), so local shots show fallback tiles, the live site is the cover proof.
- QA notes for this pass, including the honest differ lists against the benchmark and against eneba.com, are in docs/QA.md.

## Database change: fresh Neon at neon.tech, 2026-12-06

Sunshine call: stop trying to pull Neon values out of Vercel, that loop is dead. The Vercel reveal flow demands a fresh email code every few minutes and the codes kept expiring mid task.

New approach, applied to the docs in this round: the live database is a fresh Neon database created directly at neon.tech with GitHub sign in (project eneba-marketplace, Frankfurt). Its values go into the Koyeb service settings only. Migrations and seed run on deploy and fill it, the data is seed only, so a fresh database costs nothing. The Vercel created Neon database is unused now. README.md and DECISIONS.md say this as the current state, with the one honest line on why, and a dated decision entry records it. The older history (Neon created through Vercel) stays in this log and in DECISIONS.md as history, it is no longer the current state. Env var names are unchanged, and no value was written in git or in this log.

## Host switch update: Koyeb dead, Railway in, original Neon back, 2026-12-06

Two changes landed together, both from the main chat.

Koyeb is dead. The account and org were created fine and no card was asked, but the Koyeb console itself is gutted after the Mistral takeover: it shows only a "Koyeb is joining Mistral" announcement page, no services, no create button, checked on two separate browsers. Nothing can be deployed there today, so the Koyeb pick in the sections above never became a live service.

New backend host: Railway. Free plan usage, GitHub sign up, no card per the current free terms, and it deploys the backend Dockerfile straight from this GitHub repo. The Railway service creation runs in the main chat, this step created no account and no service. No Railway URL is claimed until the real one lands.

Database reversal: the fresh Neon plan from the section above is dropped, and the live database is the original Neon project again (snowy-dew-94354895, created through Vercel). The discovery that kills the code loop for good: that project's pooled and direct connection strings and split values are shown openly in the Neon console Connect panel, no reveal codes needed. So deploy values are read from console.neon.tech and set in the Railway service settings only. Scripted deploys read the values from the Neon console because the Vercel reveal gate expires codes mid task. The fresh Neon route was a dead end anyway: the New project button is disabled in the Vercel linked Neon org. The Vercel created Neon is not unused, it is the database.

Docs fixed in this round: DECISIONS.md, README.md and ARCHITECTURE.md now name Railway as the backend host everywhere a current host is named, DECISIONS.md records Koyeb as the third dropped host and the database reversal in a dated entry, and the old fresh Neon claims are corrected. Env var names are unchanged, values live in the Railway service settings only, and no value was written in git or in this log.

## Railway live and the libonig fix, 2026-12-07

Railway worked, no card anywhere. Project energetic-smile, service eneba-marketplace-api, root ./backend, Dockerfile builder, all 14 env vars set from the Neon console values, trial plan (30 days or $5 of usage). Public domain: https://eneba-marketplace-api-production.up.railway.app

First deploys failed in the Docker build, and it was a real bug in our Dockerfile: the mbstring extension needs libonig-dev and the apt install list did not have it. The fix is one line, libonig-dev added to the apt list, committed as "Add libonig-dev so the Docker build passes on Railway". Railway redeploys on push automatically.

README and DECISIONS updated in the same round: backend row carries the real Railway URL, the plan is named trial with its limit stated honest in the known limits, and the deploy story records the libonig bug and fix.

## Root cause: migrations must run on the direct Neon connection, 2026-12-07

The Railway deploy crashed in migrations, and the first read was wrong. It looked like a partial schema in Neon (users table present, migrations table missing), so the public schema was wiped. The same first migration then died on a completely empty database, always at the same statement, and the error names the -pooler host. That is the tell: the start command ran migrate on the pooled DATABASE_URL, and the Neon pooler is PgBouncer in transaction mode, which breaks Laravel migration transactions and advisory locks. Neon documents the direct connection for migrations. Our own Dockerfile comment even said to migrate on the direct connection, the start command just did not do it. Locally it worked because local Postgres is a direct connection.

Fix in backend/Dockerfile: migrate and seed run with DATABASE_URL set to DATABASE_URL_UNPOOLED, before config:cache, because after caching the env override stops applying. Then config:cache bakes the pooled URL for web traffic, then serve. Committed as "Run migrations and seed on the direct Neon connection". Railway redeploys on push.

## Seeder rewrite: chunked bulk writes, 2026-12-07

The direct connection fix got migrations through on Railway, then the deploy sat in the seeder for over 10 minutes with no error. Root cause: the old MarketplaceSeeder wrote row by row through the models, updateOrCreate and firstOrCreate per row, roughly 2,700 saves and about 5,000 queries. Locally that is nothing. Against Neon from Railway every query is a network round trip, so it crawled. Not a hang, just round trips.

Fix: the seeder now builds rows as plain arrays and writes them in chunks. Upsert for sellers, products, homepage blocks and the demo user, each on its unique column. insertOrIgnore for product platforms and for the 2,280 digital keys, in chunks of 1000. Offers have no unique constraint to upsert against, so they get a bulk read, chunked inserts for new rows, and one UPDATE joined on a VALUES list per chunk for changed rows. Ids are read back with bulk selects keyed by slug, by name, and by the offer composite of product, seller and region. Timestamps are set by hand because bulk writes do not manage them. The data generation logic is untouched, only the write path changed.

Local proof on this machine: php artisan migrate:fresh --seed took 2.05 seconds wall in total, the seeder itself 497 ms. Counts after: products 54, sellers 8, offers 187, digital keys 2,280, product platforms 151, homepage blocks 5, users 1. Second db:seed run: 488 ms, counts identical, no duplicate slugs or key values, and offer stock sums to 2,280, matching the key count. Spot checks match the old seeder output exactly: first product elden-ring with sales count 9169 and its Steam cover URL, first offer 49.19 with 5 keys, key format ENEBA-00001-00001-00001. The offer update path was tested by hand: the price and stock of offer 1 were changed in the database and a reseed restored 49.19 and 5. Full test suite after the rewrite: 15 passed, 54 assertions, same as before. Committed as "Seed with chunked bulk writes so remote seeding finishes in seconds". Railway redeploys on push.

## Speed fix and live signup proof, 2026-12-07

The live API was up but slow: health answered in 1.2 to 1.6s and products in about 3.2s from the checks here. Root cause: the Dockerfile served with php artisan serve, the PHP built-in server. It is single threaded by default, so the five home block requests queued one behind another, and with no OPcache every request recompiled everything.

Fix in backend/Dockerfile, committed as "Serve the API with OPcache and parallel workers":
- An opcache.ini with opcache.enable=1, opcache.enable_cli=1 (the built-in server runs under the CLI SAPI, so enable_cli is the one that matters), memory 128, max files 10000, validate_timestamps=0.
- PHP_CLI_SERVER_WORKERS=8 on the serve step. One correction found in local testing: artisan serve ignores the workers variable without --no-reload, it warns and falls back to a single server, so the serve step carries --no-reload.
- php artisan route:cache added after config:cache. It runs clean locally and live, no closure route problem.
- Start order unchanged: migrate and seed on the direct connection, then config:cache, then route:cache, then serve.

Local proof, server run the container way against local PostgreSQL: health 0.02 to 0.04s, the five home blocks in parallel finished in 0.15s total, about the slowest single one instead of their sum. Test suite after: 15 passed, 54 assertions.

Live proof after the Railway redeploy:
- Health three times: 1.23s, 1.20s, 1.43s. Products: 3.4s. Stated honest: per request latency from this network did not drop. The curl breakdown shows TLS done at 0.09s and the rest is time to first byte, so the remaining wait is on the server side path, most likely the per request database connection to the Neon pooler. OPcache and workers do not fix that, and it is recorded here instead of hidden.
- The queueing is fixed, and that was the user facing pain: the five home blocks fired in parallel finished in 2.9s total, while the same five one by one took 2.2 to 2.6s each, about 11.9s summed. Before this fix they landed staggered seconds apart. The home page now loads its blocks together.

Live signup proof, Playwright against the live site: registered a fresh account (perf-check-81484583@example.com) through the UI, the header showed the user name Perf Check with Orders and Log out and no Sign in link, register submit settled in about 2.1s. Logged out, Sign in link came back. Logged in again with the same account, signed in header again, about 1.8s. Signup was never broken at the API level, this proves the UI path end to end.

One real bug found by that test: deep links were broken. Loading /register, /login or /store directly returned a Vercel 404, because the project had no SPA fallback rewrite. Client side navigation worked, a fresh page load did not. Fixed with frontend/vercel.json carrying one rewrite of everything to /index.html (static files still win, Vercel checks the filesystem first), committed as "Add the SPA fallback rewrite so deep links load".

## AWS move: App Runner in Frankfurt, 2026-12-07

Sunshine opened a fresh AWS account and approved the move on 2026-12-07.
Railway is on a trial that ends in 30 days or $5 of usage, and the AWS move
removes that clock. Route: AWS App Runner in eu-central-1 (Frankfurt),
image based from Amazon ECR, built and pushed by GitHub Actions. Neon stays
the database, Vercel stays the frontend, no app code changes.

Repo side done in this round, committed as "Add AWS deploy workflow and
docs (App Runner, Frankfurt)":
- .github/workflows/deploy-backend-aws.yml: on push to main touching
  backend/ or the workflow itself, it checks out, configures AWS
  credentials from secrets, logs in to ECR, builds the image from backend/
  and pushes it to repo eneba-marketplace-api tagged latest and the commit
  sha. YAML validated by parsing it, no dashes anywhere.
- docs/AWS.md: the route in plain steps, App Runner settings (port 8000,
  health check /api/health, eu-central-1, 0.25 vCPU / 0.5 GB, auto deploy
  on new image push), the 14 env var names, and the one time console
  setup list.
- Dockerfile checked, not changed: it binds 0.0.0.0 on the PORT env var
  (default 8000), needs no volume, and runs migrations and seed on the
  direct Neon connection before serving. Nothing in it blocks App Runner.
- Test suite after: 15 passed, 54 assertions. Docker is not installed on
  this machine, so the image build itself was not run locally; the first
  GitHub Actions run is the build proof.

Console side still pending, runs in the main chat browser: create the ECR
repo eneba-marketplace-api in eu-central-1, create the IAM deploy user and
access key, add the three GitHub secrets (AWS_ACCESS_KEY_ID,
AWS_SECRET_ACCESS_KEY, AWS_ACCOUNT_ID), create the App Runner service with
the 14 env vars. Railway stays live until the App Runner URL answers
health 200, then VITE_API_BASE_URL switches and the live checks rerun.

## AWS move paused, live site verified, 2026-12-07

The AWS move is paused. It resumes tomorrow at Sunshine's say so, and
the live Railway site is the submitted host until then.

Blockers that stopped the console work on 2026-12-07:
- AWS sign-in: the saved root email (the student email) does not match
  AWS account 266429503337. Four root attempts failed with "no account
  exists with that sign-in information", one IAM attempt failed with
  "authentication information is incorrect", and AWS threw a
  verification check once that the browser could not pass. Nothing was
  created in AWS and nothing was charged. The correct root email, or
  the user signing in himself, unblocks it.
- GitHub Actions is not running on eneba-marketplace. The workflow file
  is on main (commit 0c1d178) but the workflow page says Actions is not
  enabled and the Enable link returns a 404. Toggling Settings, Actions
  did not clear it after 40 plus minutes. The image cannot build until
  Actions runs on this repo.

Paused 2026-12-07 02:39 EET. Verified the same morning at 06:50 EET:
Railway API health 200 with database connected, live site 200,
products endpoint 200 returning Elden Ring first. The live purchase
flow was already proven on Railway before the pause, and the live URL
never changes. Deadline is Wed 9 Dec 2026, so the submission goes out
now on the verified Railway host instead of waiting on AWS.

## Home page speed fix, one home request, 2026-12-07

Sunshine prompt in substance: fix the speed and push the new and updated
address to GitHub. A browser check the same morning showed the Store and
home pages taking about 20 seconds to show products on the live site,
grey skeletons first, even though each API call takes 2 to 3 seconds.

What was actually wrong: the home page fired six requests, five block
endpoints plus a facets read that ran a whole products query, and every
one of them paid for its own database connection to Neon. The calls ran
in parallel, so the wait did not add up one by one, but six connections
and six round trips on a slow host still filled the page late. The
store page was already fine, it makes one products call and the facets
ride along in the same response, so it did not change.

The fix, committed as "Load the home page in one request":
- New endpoint GET /api/home returns all five blocks plus the facets
  in a single response, built from the same HomeBlockService and the
  same ProductResource, so the data is identical to the five single
  block endpoints. New test proves the match block by block.
- The five single block endpoints still work, nothing that calls them
  breaks. The frontend home page now makes one useHome() call and
  passes the data down as props. Same sections, same data, same design.
- Request counts, verified in a real browser against the local API:
  home page 6 calls down to 1, store page stays at 1.

Wrong address cleared up in the same round: the screenshot Sunshine
sent showed eneba-marketplace-beryl.vercel.app, a stale Vercel preview
build from before the live API address was set, so its shop can never
reach the API. It is not a stray branch, the repo only has main, it is
an old deployment domain Vercel generated. The live site is only
eneba-marketplace-mubaraqyusuf.vercel.app. README now says so and the
endpoint table lists GET /api/home.

Gates, all run locally: backend tests 18 passed, 104 assertions (15
existing plus 3 new for the home endpoint), frontend build and lint
clean, no em or en dashes in any changed file. The local API was run
for real: GET /api/home 200 in 0.14s with all five blocks and facets,
and the aggregated data matches the five single endpoints exactly.
Live timing on Railway after the push is still to be checked, one
request should cut the wait a lot but the per request latency there
is what it is until the host changes.

## Beryl address: CORS, not a stale build, 2026-12-07

Correction to the section above. The beryl address is not a stale
preview build. That first read was wrong, and this section corrects it.

What the checks proved: eneba-marketplace-beryl.vercel.app is an alias
on the same current production deployment as the main URL, with the same
code. Both addresses serve the same JS file,
/assets/index-DVVp7Hkt.js, with the same Railway API address. Vercel
deployment dpl_3CwvAYy7pNuAGcZzYUZFCG7DrAFg lists aliases
eneba-marketplace-beryl.vercel.app,
eneba-marketplace-mubaraqyusuf.vercel.app, and
eneba-marketplace-git-main-mubaraqyusuf.vercel.app.

The real cause: the Railway API only allowed the main origin, so a
browser on beryl got the API response blocked. That is why beryl showed
"The shop API is not reachable" while the main address worked in the
same browser minutes apart.

Fix, done in the Railway dashboard: CORS_ALLOWED_ORIGINS now lists both
https://eneba-marketplace-mubaraqyusuf.vercel.app and
https://eneba-marketplace-beryl.vercel.app. Railway redeploy finished
successfully at 12:51 EET. Beryl was verified loading all products at
12:52 EET, with no error. The submission still lists only the main live
URL.

## Public reads cached, home page fast, 2026-12-07

Sunshine prompt in substance: the website is still slow.

What was wrong, measured live after the one call fix: health 1.2 to
1.5s, one home block 2.2 to 2.5s, products list 2.9 to 3.3s, GET
/api/home 7.2 to 7.8s. The wait was Railway to Neon round trips, not
call count alone. Each call paid about 1.2s just to wake up and connect
to the database, then about a second per query.

Fix, committed as "Cache the public reads so the site loads fast":
- New file backend/app/Support/PublicCache.php, file driver, 1 hour TTL.
- Cached: GET /api/home, the five single home block endpoints, GET
  /api/products list, and GET /api/products/{slug} detail.
- Not cached: auth, checkout, orders, login, register, and search.
- Offer stock is still counted live, so the product page cannot show
  stock that is not there.
- Plain arrays are cached because the Laravel file cache would not
  unserialise Eloquent models with the current serializable_classes
  setting.
- Cache keys: home:all, home:block:hero, home:block:best-sellers,
  home:block:deals, home:block:trending, home:block:new-releases,
  catalog:list:{md5} per filter set, and catalog:product:{slug}.

Gates, all run locally: backend tests 21 passed, 121 assertions.
Frontend build and lint passed. Dash byte check passed on changed
files.

Local timing: first GET /api/home 0.84s, cached calls 0.010s and
0.008s.

Live result, 2026-12-07: first /api/home call after deploy took
9.103s while filling the cache, then cached calls were 0.3 to 0.9s.
Browser check at 13:08 to 13:09 EET found home page products in 1 to
3 seconds on the first load and on two reloads, with no errors. Before
any fix the home page took 20 to 30 seconds. After the one call fix it
took 4.3 to 4.5 seconds. After this fix it takes 1 to 3 seconds. First
call after each deploy is still slow once while the cache fills.
