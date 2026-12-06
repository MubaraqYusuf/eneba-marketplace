import { useParams } from 'react-router-dom'
import { ApiError } from '../api/client'
import CoverImage from '../components/CoverImage'
import ErrorState from '../components/ErrorState'
import PriceBlock from '../components/PriceBlock'
import ProductRail from '../components/ProductRail'
import { useProduct, useProducts } from '../features/catalog/hooks'
import OffersTable from '../features/product/components/OffersTable'
import { useOffers } from '../features/product/hooks'

function RelatedGames({ genre, currentSlug }: { genre: string; currentSlug: string }) {
  const { data } = useProducts({
    platform: [],
    region: [],
    genre: [genre],
    maxPrice: null,
    sort: 'popular',
    page: 1,
  })
  const related = (data?.data ?? []).filter((p) => p.slug !== currentSlug).slice(0, 10)
  if (related.length === 0) return null
  return (
    <div className="mt-6">
      <ProductRail title={`More ${genre} games`} products={related} storeLink={`/store?genre=${encodeURIComponent(genre)}`} />
    </div>
  )
}

export default function ProductPage() {
  const { slug = '' } = useParams()
  const productQuery = useProduct(slug)
  const offersQuery = useOffers(slug)

  if (productQuery.isLoading) {
    return (
      <main className="mx-auto w-full max-w-[1240px] px-5 py-6">
        <div className="h-96 animate-pulse rounded-none bg-panel" />
      </main>
    )
  }

  if (productQuery.isError) {
    return (
      <main className="mx-auto w-full max-w-[1240px] px-5 py-10">
        <ErrorState
          message={
            productQuery.error instanceof ApiError && productQuery.error.status === 404
              ? 'That game is not in the shop. It may have been removed.'
              : productQuery.error.message
          }
          onRetry={() => void productQuery.refetch()}
        />
      </main>
    )
  }

  const product = productQuery.data?.data
  if (!product) return null

  return (
    <main className="mx-auto w-full max-w-[1240px] px-5 py-6">
      <div className="grid gap-6 tablet:grid-cols-[240px_1fr]">
        <div className="overflow-hidden rounded-none">
          <CoverImage url={product.cover_image_url} title={product.title} />
        </div>
        <div>
          <p className="text-sm text-muted">
            {product.genre}
            {product.release_date ? ` | Released ${product.release_date}` : ''}
          </p>
          <h1 className="mt-1 text-3xl font-extrabold leading-tight text-ink">{product.title}</h1>
          <p className="mt-3 max-w-2xl text-sm leading-relaxed text-secondary">{product.description}</p>
          <dl className="mt-4 grid max-w-lg grid-cols-2 gap-3 text-sm">
            <div className="rounded-none bg-panel p-3">
              <dt className="text-xs uppercase tracking-wide text-muted">Platforms</dt>
              <dd className="mt-1 font-semibold text-ink">{product.platforms.join(', ')}</dd>
            </div>
            <div className="rounded-none bg-panel p-3">
              <dt className="text-xs uppercase tracking-wide text-muted">Regions</dt>
              <dd className="mt-1 font-semibold text-ink">{product.regions.join(', ')}</dd>
            </div>
            <div className="rounded-none bg-panel p-3">
              <dt className="text-xs uppercase tracking-wide text-muted">Genre</dt>
              <dd className="mt-1 font-semibold text-ink">{product.genre}</dd>
            </div>
            <div className="rounded-none bg-panel p-3">
              <dt className="text-xs uppercase tracking-wide text-muted">Delivery</dt>
              <dd className="mt-1 font-semibold text-ink">Instant, key shown right after payment</dd>
            </div>
          </dl>
          <div className="mt-4">
            <p className="mb-1 text-xs uppercase tracking-wide text-muted">Best price</p>
            <PriceBlock
              fromPrice={product.from_price}
              basePrice={product.base_price}
              discountPercent={product.discount_percent}
            />
          </div>
        </div>
      </div>

      <section className="mt-8">
        <h2 className="mb-3 text-xl font-extrabold text-ink">Offers from sellers</h2>
        {offersQuery.isLoading && <div className="h-48 animate-pulse rounded-none bg-panel" />}
        {offersQuery.isError && (
          <ErrorState message={offersQuery.error.message} onRetry={() => void offersQuery.refetch()} />
        )}
        {offersQuery.data && <OffersTable product={product} offers={offersQuery.data.offers} />}
      </section>

      <RelatedGames genre={product.genre} currentSlug={product.slug} />
    </main>
  )
}
