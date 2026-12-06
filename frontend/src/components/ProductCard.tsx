import { Link } from 'react-router-dom'
import type { ProductDto } from '../types'
import CoverImage from './CoverImage'
import PriceBlock from './PriceBlock'

/** One product card. Props in, render out. It knows nothing about the API. */
export default function ProductCard({ product }: { product: ProductDto }) {
  return (
    <Link
      to={`/product/${product.slug}`}
      className="group block min-w-[160px] max-w-[220px] shrink-0 overflow-hidden rounded-none bg-deep transition duration-200 hover:-translate-y-1 hover:bg-elevated tablet:min-w-[180px]"
    >
      <CoverImage url={product.cover_image_url} title={product.title} />
      <div className="space-y-2 p-3">
        <p className="text-xs text-muted">
          {product.platforms.join(', ')} | {product.regions.join(', ')}
        </p>
        <h3 className="line-clamp-2 min-h-10 text-sm font-semibold leading-snug text-ink">
          {product.title}
        </h3>
        <PriceBlock
          fromPrice={product.from_price}
          basePrice={product.base_price}
          discountPercent={product.discount_percent}
        />
      </div>
    </Link>
  )
}
