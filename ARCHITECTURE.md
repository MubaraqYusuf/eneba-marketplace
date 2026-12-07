# Architecture

How the app is built, and why. Written so the choices can be explained
and defended, not just listed.

## Diagram

```mermaid
flowchart LR
    Browser["Browser, React app"] -->|JSON over HTTPS| API["Laravel API, routes"]
    API --> Controllers["Thin controllers"]
    Controllers --> Services["Services, one per area"]
    Services --> DB[("PostgreSQL, Neon in production")]
    Services --> Resources["API Resources, response shapes"]
    Resources --> Browser
```

In plain words: the browser only talks to the API. Routes map a URL to
a controller. Controllers call one service. Services run the logic and
the queries. API Resources shape every response, so the JSON shape is
the same everywhere.

## Backend layers

- Routes (routes/api.php): map requests to controllers, nothing else.
  Protected routes sit behind the auth:sanctum middleware group.
- Controllers: thin. No business logic, no database queries. Read the
  request, call a service, return a resource.
- Form Requests: all validation lives here (RegisterRequest,
  LoginRequest, CheckoutRequest, ProductIndexRequest). A bad request
  fails with the standard Laravel error shape before any logic runs.
- Services, one per area, all logic lives here:
  - HomeBlockService: homepage blocks, driven by the homepage_blocks table
  - CatalogService: store listing, filters, sorting, pagination, facets
  - SearchService: fuzzy search with pg_trgm
  - OfferService: seller offers for a product, live stock from keys
  - AuthService: register, login, logout, Sanctum tokens
  - CheckoutService: simulated payment, order, key allocation
  - OrderService: order history, always scoped to the signed in user
- API Resources: ProductResource, OfferResource, OrderResource,
  UserResource. Every endpoint returns through a resource, same shape,
  same error format: a JSON object with a message, plus an errors map
  for validation failures. Status codes are proper: 200 reads, 201
  created, 401 signed out, 404 not found or not yours, 422 validation
  or payment and stock failures.
- No repository layer. Eloquent plus the services is enough at this
  size. A repository would be one more layer to explain with no payoff.
  The one place a query is complex, fuzzy search, it is hidden inside
  SearchService, which is the same idea applied only where it earns it.

## Response cache, public reads only

The public read endpoints cache their full JSON response for one
hour: GET /api/home, the five single home block endpoints,
GET /api/products (list) and GET /api/products/{slug} (detail).
The helper is App\Support\PublicCache, file driver, picked
explicitly, so it needs no new infrastructure, no new env vars and
no new services. The file cache lives inside the container, so a
redeploy starts empty and can never serve entries from an older
build.

Why one hour is safe: the catalogue is seeded demo data. Nothing in
the app writes to products, offers or homepage blocks, so a cached
read cannot go stale from app traffic. The products list key carries
every parameter that changes the response (filters, sort, search
term, page, page size), so two different listings never share an
entry. Offer stock is not cached: the offers endpoint counts
available keys live on every call, so the product page can never
show stock that is not really there.

One rule the cache obeys: plain arrays and scalars only. Laravel
does not unserialize objects from cache storage by default, so the
controllers resolve API Resources to arrays before writing an
entry. Nothing behind auth is cached, and neither are checkout,
orders, login, register or search.

Why it exists: on Railway every request pays about 1.2 seconds for
PHP boot plus a database connection to Neon, then about 1 second
per query, so GET /api/home took over 7 seconds live. A cached call
skips the database entirely, so the live wait drops to boot time
plus a file read. Local proof: first /api/home call 0.84s, cached
calls 0.008 to 0.010s.

## Why Sanctum

Laravel Sanctum personal access tokens. The frontend is a separate
site (Vercel) from the API (Railway), so cookie sessions across domains
are pain. A Bearer token in the Authorization header is simple, works
cross domain, and can be explained in one sentence. Passwords are
hashed with bcrypt through Laravel Hash. Tokens are stored hashed in
the database by Sanctum.

## Checkout, the part that must be right

One database transaction does everything: check the simulated payment,
create the order, and for each item lock one available key row with
SELECT FOR UPDATE, mark it sold, write the order item, drop the stock
counter. If anything fails, the whole thing rolls back, no half orders.
The row lock means two buyers racing for the last key cannot both get
it. There is a feature test that proves exactly that, with two buyers
and one key. The loser gets a clear 422, out of stock.

Simulated payment rule: a card number ending in 0002 is declined. No
order, no key, nothing changes. That also has a test.

## Data model

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ OFFERS : "sold through"
    SELLERS ||--o{ OFFERS : makes
    OFFERS ||--o{ DIGITAL_KEYS : "stocked with"
    ORDER_ITEMS }o--|| OFFERS : buys
    ORDER_ITEMS }o--o| DIGITAL_KEYS : receives
    PRODUCTS ||--o{ PRODUCT_PLATFORMS : "listed for"
    HOMEPAGE_BLOCKS }o--o{ PRODUCTS : "picks at run time"
```

Tables and the rules that keep them honest:

- products: title, slug (unique), genre, base price, sales count,
  cover image URL, active flag.
- product_platforms: product plus platform, unique together, platform
  indexed for the store filter.
- sellers: name (unique), rating, sales count, verified flag.
- offers: product and seller foreign keys, price, region, stock count.
  Index on product plus price (the offers list is cheapest first).
  Check constraint: stock count never below zero.
- digital_keys: offer foreign key, key value (unique), status with a
  check constraint: available, reserved or sold. Index on offer plus
  status, because checkout looks up available keys per offer.
- users: name, email (unique), password hash.
- orders: user foreign key (indexed), status with a check constraint:
  pending, paid, failed or cancelled. Total, payment reference.
- order_items: order, offer and key foreign keys, price paid at the time.
- homepage_blocks: block key (unique), title, JSON config, position,
  enabled flag. The homepage is built from this table at run time.
- products.title has a trigram GIN index, that is what makes the fuzzy
  search fast enough to be honest about.

## Frontend structure

Feature based folders under src:

- api: the one typed API client. Only this file calls fetch.
- types: DTO types that match the API Resources field for field.
- features/catalog: store, search and homepage data hooks.
- features/product: product page offers hook and the offers table.
- features/cart: cart context, cart hook, cart drawer.
- features/auth: auth context, auth hook, sign in state.
- features/orders: order history hook.
- components: shared presentational components (Header, Footer,
  ProductCard, ProductRail, PriceBlock, SkeletonCard, EmptyState,
  ErrorState, CoverImage). Props in, render out, no API knowledge.
- pages: one file per route, they compose hooks and components.

State rule: cart and auth are the only global client state, in React
context. Everything else is server state in TanStack Query. Why: server
data goes stale, gets refetched and is shared between pages, Query
handles all of that. Cart and auth never come from the server as lists,
they are the user session, so context is the right tool and the smaller
one.

No fetch calls inside page components. Pages call hooks, hooks call the
API client. That is the rule that keeps the frontend explainable.

## Scope

In, done properly: homepage blocks from the API, store with filters,
sorting and pagination, fuzzy search, product page with competing
seller offers, cart, auth, checkout with simulated payment and key
delivery, order history.

Out, and why:

| Cut | Reason |
|---|---|
| Admin panel | Back office tooling does not prove the purchase path works |
| Seller portal | Same, sellers are seeded data in this scope |
| Reviews | Nice to have, adds tables and pages, proves nothing about buying |
| Wishlist | A second cart in effect, time went to checkout depth instead |
| Refunds | Needs payment states we do not have with simulated payment |
| Real payments | The brief allows simulated payment, real money is out of scope on purpose |
| Multi currency | Prices are EUR only, one clear price story everywhere |

## Trade offs

- Laravel over plain PHP: Sunshine picked it. Migrations, Eloquent and
  Sanctum save days. The cost is framework magic, answered by keeping
  controllers thin and logic in plain services.
- PostgreSQL over SQLite or MySQL: pg_trgm gives real fuzzy search in
  the database, and Neon free tier does not expire.
- Steam CDN cover art: real art, fast, free. Risk: it is hotlinked, if
  Steam changes a URL the image breaks. Mitigated by checking every URL
  at seed time and a designed fallback tile in the frontend. Three
  games are not on Steam at all (Minecraft, Zelda, Gran Turismo 7) and
  use the fallback tile by design.
- Simulated payment over Stripe test mode: fewer moving parts, the
  interesting logic (key allocation) is ours either way.
- Railway free plan: the backend runs on free plan usage, no card.
  Trade off: the free plan has usage limits, and heavy use could
  exhaust the free allowance and pause the backend until the
  allowance resets. No exact numbers are claimed here, the Railway
  dashboard shows the live allowance. Three hosts were dropped to
  get here: Render wanted a card to create the first free service,
  Hugging Face Docker Spaces on free CPU now need a paid PRO plan,
  and the Koyeb console is gutted after the Mistral takeover, only
  an announcement page, no service creation possible. The service
  serves on the PORT the host sets.
