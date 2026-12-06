import { useMemo } from 'react'
import { useSearchParams } from 'react-router-dom'
import EmptyState from '../components/EmptyState'
import ErrorState from '../components/ErrorState'
import Pagination from '../components/Pagination'
import ProductCard from '../components/ProductCard'
import SkeletonCard from '../components/SkeletonCard'
import FilterPanel from '../features/catalog/components/FilterPanel'
import { useProducts, type ProductFilters } from '../features/catalog/hooks'

const SORTS = [
  { value: 'popular', label: 'Most popular' },
  { value: 'price_asc', label: 'Price, low to high' },
  { value: 'price_desc', label: 'Price, high to low' },
  { value: 'discount', label: 'Biggest discount' },
  { value: 'newest', label: 'Newest first' },
  { value: 'name', label: 'Name, A to Z' },
]

/**
 * Store state lives in the URL. Filters, sort and page are read from
 * the query params and every change writes back to them, so links
 * are shareable and the back button works. There is no local copy
 * of the filters to drift out of sync.
 */
export default function StorePage() {
  const [params, setParams] = useSearchParams()

  const filters: ProductFilters = {
    platform: params.getAll('platform'),
    region: params.getAll('region'),
    genre: params.getAll('genre'),
    maxPrice: params.get('max_price') ? Number(params.get('max_price')) : null,
    sort: params.get('sort') ?? 'popular',
    page: Math.max(1, Number(params.get('page') ?? '1') || 1),
  }

  function setFilters(next: ProductFilters) {
    const out = new URLSearchParams()
    next.platform.forEach((v) => out.append('platform', v))
    next.region.forEach((v) => out.append('region', v))
    next.genre.forEach((v) => out.append('genre', v))
    if (next.maxPrice !== null) out.set('max_price', String(next.maxPrice))
    if (next.sort !== 'popular') out.set('sort', next.sort)
    if (next.page > 1) out.set('page', String(next.page))
    setParams(out)
  }

  const { data, isLoading, isError, error, refetch } = useProducts(filters)
  const facets = data?.facets
  const products = useMemo(() => data?.data ?? [], [data])

  return (
    <main className="mx-auto w-full max-w-[1240px] px-5 py-6">
      <h1 className="mb-4 text-2xl font-extrabold text-ink">Store</h1>
      <div className="grid gap-5 laptop:grid-cols-[240px_1fr]">
        <aside>
          {facets ? (
            <FilterPanel facets={facets} filters={filters} onChange={setFilters} />
          ) : (
            <div className="h-64 animate-pulse rounded-none bg-panel" />
          )}
        </aside>

        <section>
          <div className="mb-4 flex flex-wrap items-center justify-between gap-3">
            <p className="text-sm text-secondary" aria-live="polite">
              {data ? `${data.meta.total} games` : 'Loading games'}
            </p>
            <label className="flex items-center gap-2 text-sm text-secondary">
              Sort by
              <select
                value={filters.sort}
                onChange={(e) => setFilters({ ...filters, sort: e.target.value, page: 1 })}
                className="rounded-none bg-panel px-3 py-2 text-sm font-semibold text-ink focus:outline-none focus:ring-2 focus:ring-accent"
              >
                {SORTS.map((s) => (
                  <option key={s.value} value={s.value}>
                    {s.label}
                  </option>
                ))}
              </select>
            </label>
          </div>

          {isLoading && (
            <div className="flex flex-wrap gap-4">
              {Array.from({ length: 8 }).map((_, i) => (
                <SkeletonCard key={i} />
              ))}
            </div>
          )}

          {isError && <ErrorState message={error.message} onRetry={() => void refetch()} />}

          {!isLoading && !isError && products.length === 0 && (
            <EmptyState
              title="No games match those filters"
              message="Try removing a filter or two, or search for the game by name instead."
            />
          )}

          {!isLoading && !isError && products.length > 0 && (
            <>
              <div className="grid grid-cols-2 gap-4 tablet:grid-cols-3 desktop:grid-cols-4">
                {products.map((p) => (
                  <div key={p.id} className="[&>a]:min-w-0 [&>a]:max-w-none">
                    <ProductCard product={p} />
                  </div>
                ))}
              </div>
              {data && (
                <Pagination
                  current={data.meta.current_page}
                  last={data.meta.last_page}
                  onChange={(page) => setFilters({ ...filters, page })}
                />
              )}
            </>
          )}
        </section>
      </div>
    </main>
  )
}
