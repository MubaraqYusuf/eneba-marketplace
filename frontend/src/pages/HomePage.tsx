import { Gamepad2, KeyRound, ShieldCheck, Zap } from 'lucide-react'
import { Link } from 'react-router-dom'
import CoverImage from '../components/CoverImage'
import ErrorState from '../components/ErrorState'
import PriceBlock from '../components/PriceBlock'
import ProductRail from '../components/ProductRail'
import SkeletonCard from '../components/SkeletonCard'
import { useHome } from '../features/catalog/hooks'
import type { FacetsDto, HomeBlockDto } from '../types'

/*
  Home page, one request. The page used to fire six (one per block
  plus a facets read) and each one paid for its own database
  connection, so the page took up to 30 seconds to fill in. Now it
  makes one useHome() call and every section below gets its data as
  a prop, so everything lands together. Same sections, same data,
  same design, just one wait instead of six.
*/

function RailSkeleton() {
  return (
    <div className="mx-auto w-full max-w-[1240px] px-5 py-4">
      <div className="mb-3 h-7 w-44 animate-pulse bg-panel" />
      <div className="flex gap-4 overflow-hidden">
        {Array.from({ length: 5 }).map((_, i) => (
          <SkeletonCard key={i} />
        ))}
      </div>
    </div>
  )
}

function HeroSkeleton() {
  // Same box as the loaded hero, so the page does not jump when the
  // hero block arrives. This was the biggest layout shift in Lighthouse.
  return (
    <section className="mx-auto w-full max-w-[1240px] px-5 pt-6" aria-hidden>
      <div className="grid overflow-hidden bg-panel tablet:grid-cols-[300px_1fr]">
        <div className="aspect-[2/3] w-full animate-pulse bg-elevated tablet:aspect-auto tablet:min-h-[450px]" />
        <div className="flex flex-col justify-center gap-3 p-6 tablet:p-10">
          <div className="h-4 w-40 animate-pulse bg-elevated" />
          <div className="h-10 w-3/4 animate-pulse bg-elevated" />
          <div className="h-4 w-1/2 animate-pulse bg-elevated" />
          <div className="h-8 w-36 animate-pulse bg-elevated" />
          <div className="h-12 w-32 animate-pulse bg-elevated" />
        </div>
      </div>
    </section>
  )
}

function BlockRail({ data, storeLink }: { data: HomeBlockDto; storeLink: string }) {
  if (!data.block) return null
  return <ProductRail title={data.block.title} products={data.products} storeLink={storeLink} />
}

function Hero({ data }: { data: HomeBlockDto }) {
  // Prefer a featured game with real cover art, the hero is visual first.
  const featured = data.products.find((p) => p.cover_image_url) ?? data.products[0]
  if (!featured) return null
  return (
    <section className="mx-auto w-full max-w-[1240px] px-5 pt-6">
      <div className="grid overflow-hidden rounded-none bg-panel tablet:grid-cols-[300px_1fr]">
        <CoverImage url={featured.cover_image_url} title={featured.title} />
        <div className="flex flex-col justify-center gap-3 p-6 tablet:p-10">
          <p className="text-sm font-bold uppercase tracking-wide text-deal">{data.block?.title}</p>
          <h1 className="text-3xl font-extrabold leading-tight text-ink tablet:text-4xl">{featured.title}</h1>
          <p className="max-w-lg text-sm text-secondary">
            Compare sellers, pick the best price, and get your key the second you pay. No waiting, no
            hidden fees at checkout.
          </p>
          <div className="mt-1">
            <PriceBlock
              fromPrice={featured.from_price}
              basePrice={featured.base_price}
              discountPercent={featured.discount_percent}
            />
          </div>
          <div>
            <Link
              to={`/product/${featured.slug}`}
              className="inline-block rounded-none bg-accent px-6 py-3 text-base font-extrabold text-deep hover:bg-accent-hover"
            >
              View offers
            </Link>
          </div>
        </div>
      </div>
    </section>
  )
}

function CategoryTiles({ facets }: { facets: FacetsDto }) {
  const tiles = [
    ...facets.genres.slice(0, 4).map((g) => ({ label: g, to: `/store?genre=${encodeURIComponent(g)}` })),
    ...facets.platforms.slice(0, 2).map((p) => ({ label: p, to: `/store?platform=${encodeURIComponent(p)}` })),
  ]
  return (
    <section className="mx-auto w-full max-w-[1240px] px-5 py-4">
      <h2 className="mb-3 text-xl font-extrabold text-ink">Browse by category</h2>
      <div className="grid grid-cols-2 gap-3 tablet:grid-cols-3 laptop:grid-cols-6">
        {tiles.map((tile) => (
          <Link
            key={tile.label}
            to={tile.to}
            className="flex items-center gap-2 rounded-none bg-panel px-4 py-4 text-sm font-bold text-ink hover:bg-elevated"
          >
            <Gamepad2 className="h-5 w-5 shrink-0 text-accent" aria-hidden />
            {tile.label}
          </Link>
        ))}
      </div>
    </section>
  )
}

function TrustStrip() {
  const items = [
    { icon: Zap, title: 'Instant delivery', text: 'Keys land on screen and in your order history right after payment.' },
    { icon: ShieldCheck, title: 'Sellers compared', text: 'Every offer shows the seller, their rating and live stock.' },
    { icon: KeyRound, title: 'Keys from real stock', text: 'A key is locked to your order at checkout, it can never be sold twice.' },
  ]
  return (
    <section className="mx-auto w-full max-w-[1240px] px-5 py-6">
      <div className="grid gap-3 tablet:grid-cols-3">
        {items.map((item) => (
          <div key={item.title} className="rounded-none bg-panel p-5">
            <item.icon className="mb-2 h-7 w-7 text-accent" aria-hidden />
            <h3 className="font-bold text-ink">{item.title}</h3>
            <p className="mt-1 text-sm text-secondary">{item.text}</p>
          </div>
        ))}
      </div>
    </section>
  )
}

export default function HomePage() {
  const { data, isLoading, isError, error, refetch } = useHome()

  if (isLoading) {
    return (
      <main>
        <HeroSkeleton />
        <RailSkeleton />
        <RailSkeleton />
        <RailSkeleton />
        <RailSkeleton />
        <TrustStrip />
      </main>
    )
  }

  if (isError || !data) {
    return (
      <main>
        <div className="mx-auto w-full max-w-[1240px] px-5 py-6">
          <ErrorState
            message={error?.message ?? 'The home page did not load. Check your connection and try again.'}
            onRetry={() => void refetch()}
          />
        </div>
        <TrustStrip />
      </main>
    )
  }

  return (
    <main>
      <Hero data={data.hero} />
      <CategoryTiles facets={data.facets} />
      <BlockRail data={data['best-sellers']} storeLink="/store?sort=popular" />
      <BlockRail data={data.deals} storeLink="/store?sort=discount" />
      <BlockRail data={data.trending} storeLink="/store" />
      <BlockRail data={data['new-releases']} storeLink="/store?sort=newest" />
      <TrustStrip />
    </main>
  )
}
