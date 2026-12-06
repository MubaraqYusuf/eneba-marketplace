import { useSearchParams } from 'react-router-dom'
import EmptyState from '../components/EmptyState'
import ErrorState from '../components/ErrorState'
import ProductCard from '../components/ProductCard'
import SkeletonCard from '../components/SkeletonCard'
import { useSearch } from '../features/catalog/hooks'

export default function SearchPage() {
  const [params] = useSearchParams()
  const query = params.get('q') ?? ''
  const { data, isLoading, isError, error, refetch } = useSearch(query)

  return (
    <main className="mx-auto w-full max-w-[1240px] px-5 py-6">
      <h1 className="mb-1 text-2xl font-extrabold text-ink">Search results</h1>
      <p className="mb-5 text-sm text-secondary">
        {query ? `Showing matches for "${query}", typos included.` : 'Type a game name in the search bar.'}
      </p>

      {isLoading && (
        <div className="flex flex-wrap gap-4">
          {Array.from({ length: 6 }).map((_, i) => (
            <SkeletonCard key={i} />
          ))}
        </div>
      )}

      {isError && <ErrorState message={error.message} onRetry={() => void refetch()} />}

      {!isLoading && !isError && data && data.results.length === 0 && (
        <EmptyState
          title="No matches found"
          message="Check the spelling, or try a shorter part of the game name."
        />
      )}

      {!isLoading && !isError && data && data.results.length > 0 && (
        <div className="grid grid-cols-2 gap-4 tablet:grid-cols-3 laptop:grid-cols-4 desktop:grid-cols-5">
          {data.results.map((p) => (
            <div key={p.id} className="[&>a]:min-w-0 [&>a]:max-w-none">
              <ProductCard product={p} />
            </div>
          ))}
        </div>
      )}
    </main>
  )
}
