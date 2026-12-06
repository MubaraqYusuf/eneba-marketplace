import { useMemo, useState } from 'react'
import { useSearchParams } from 'react-router-dom'
import EmptyState from '../components/EmptyState'
import ErrorState from '../components/ErrorState'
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

export default function StorePage() {
  const [params] = useSearchParams()
  const [filters, setFilters] = useState<ProductFilters>(() => ({
    platform: params.get('platform') ? [params.get('platform') as string] : [],
    region: [],
    genre: params.get('genre') ? [params.get('genre') as string] : [],
    maxPrice: null,
    sort: params.get('sort') ?? 'popular',
    page: 1,
  }))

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
            <div className="h-64 animate-pulse rounded-xl bg-panel" />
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
                className="rounded-lg bg-panel px-3 py-2 text-sm font-semibold text-ink focus:outline-none focus:ring-2 focus:ring-accent"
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
              {data && data.meta.last_page > 1 && (
                <div className="mt-6 flex items-center justify-center gap-3">
                  <button
                    type="button"
                    disabled={filters.page <= 1}
                    onClick={() => setFilters({ ...filters, page: filters.page - 1 })}
                    className="rounded-lg bg-panel px-4 py-2 text-sm font-bold text-ink disabled:opacity-40"
                  >
                    Previous
                  </button>
                  <span className="text-sm text-secondary">
                    Page {data.meta.current_page} of {data.meta.last_page}
                  </span>
                  <button
                    type="button"
                    disabled={filters.page >= data.meta.last_page}
                    onClick={() => setFilters({ ...filters, page: filters.page + 1 })}
                    className="rounded-lg bg-panel px-4 py-2 text-sm font-bold text-ink disabled:opacity-40"
                  >
                    Next
                  </button>
                </div>
              )}
            </>
          )}
        </section>
      </div>
    </main>
  )
}
