import { Link } from 'react-router-dom'
import type { ProductDto } from '../types'
import ProductCard from './ProductCard'

interface Props {
  title: string
  products: ProductDto[]
  storeLink?: string
}

/** A titled horizontal rail of product cards, the homepage building block. */
export default function ProductRail({ title, products, storeLink }: Props) {
  if (products.length === 0) return null
  return (
    <section className="mx-auto w-full max-w-[1240px] px-5 py-4">
      <div className="mb-3 flex items-center justify-between">
        <h2 className="text-xl font-extrabold text-ink">{title}</h2>
        {storeLink && (
          <Link to={storeLink} className="text-sm font-semibold text-accent hover:text-accent-hover">
            See all
          </Link>
        )}
      </div>
      <div className="rail-scroll flex gap-4 overflow-x-auto pb-2">
        {products.map((p) => (
          <ProductCard key={p.id} product={p} />
        ))}
      </div>
    </section>
  )
}
