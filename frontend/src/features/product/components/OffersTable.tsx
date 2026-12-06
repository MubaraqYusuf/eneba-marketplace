import { BadgeCheck, ShoppingCart, Star, Zap } from 'lucide-react'
import type { OfferDto, ProductDto } from '../../../types'
import { useCart } from '../../cart/useCart'

interface Props {
  product: ProductDto
  offers: OfferDto[]
}

/**
 * Competing seller offers for one product, cheapest first (the API
 * already sorts them). Add to cart picks that exact offer.
 */
export default function OffersTable({ product, offers }: Props) {
  const { add, has } = useCart()

  if (offers.length === 0) {
    return <p className="rounded-none bg-panel p-5 text-sm text-secondary">No sellers are offering this game right now.</p>
  }

  const bestOfferId = offers.find((o) => o.stock > 0)?.id

  return (
    <div className="overflow-hidden rounded-none bg-panel">
      <table className="w-full text-left text-sm">
        <thead>
          <tr className="border-b border-elevated text-xs uppercase tracking-wide text-muted">
            <th scope="col" className="px-4 py-3 font-semibold">Seller</th>
            <th scope="col" className="hidden px-4 py-3 font-semibold tablet:table-cell">Region</th>
            <th scope="col" className="hidden px-4 py-3 font-semibold tablet:table-cell">Stock</th>
            <th scope="col" className="px-4 py-3 font-semibold">Price</th>
            <th scope="col" className="px-4 py-3"><span className="sr-only">Buy</span></th>
          </tr>
        </thead>
        <tbody>
          {offers.map((offer) => {
            const inCart = has(offer.id)
            const soldOut = offer.stock <= 0
            const isBest = offer.id === bestOfferId
            return (
              <tr
                key={offer.id}
                className={`border-b border-elevated/60 last:border-0 hover:bg-elevated/40 ${
                  isBest ? 'border-l-4 border-l-accent bg-elevated/30' : 'border-l-4 border-l-transparent'
                } ${soldOut ? 'opacity-50' : ''}`}
              >
                <td className="px-4 py-3">
                  <span className="flex items-center gap-1.5 font-semibold text-ink">
                    {offer.seller.name}
                    {offer.seller.is_verified && <BadgeCheck className="h-4 w-4 text-deal" aria-label="Verified seller" />}
                  </span>
                  <span className="mt-0.5 flex items-center gap-1 text-xs text-muted">
                    <Star className="h-3.5 w-3.5 text-accent" aria-hidden />
                    {offer.seller.rating.toFixed(1)} | {offer.seller.sales_count.toLocaleString()} sales
                  </span>
                  {isBest && (
                    <span className="mt-1 inline-block rounded-full bg-accent px-2 py-0.5 text-[11px] font-extrabold uppercase tracking-wide text-deep">
                      Best price
                    </span>
                  )}
                </td>
                <td className="hidden px-4 py-3 text-secondary tablet:table-cell">{offer.region}</td>
                <td className="hidden px-4 py-3 tablet:table-cell">
                  {soldOut ? (
                    <span className="font-semibold text-sale">Sold out</span>
                  ) : (
                    <span className="flex items-center gap-1 text-secondary">
                      <Zap className="h-4 w-4 text-deal" aria-hidden /> {offer.stock} keys, instant
                    </span>
                  )}
                </td>
                <td className="px-4 py-3 text-[22px] font-extrabold text-ink">EUR {offer.price.toFixed(2)}</td>
                <td className="px-4 py-3 text-right">
                  <button
                    type="button"
                    disabled={soldOut || inCart}
                    onClick={() =>
                      add({
                        offerId: offer.id,
                        productSlug: product.slug,
                        title: product.title,
                        coverImageUrl: product.cover_image_url,
                        price: offer.price,
                        region: offer.region,
                        sellerName: offer.seller.name,
                      })
                    }
                    className="inline-flex items-center gap-1.5 rounded-none bg-accent px-3 py-2 text-sm font-bold text-deep hover:bg-accent-hover disabled:cursor-not-allowed disabled:bg-elevated disabled:text-muted"
                  >
                    <ShoppingCart className="h-4 w-4" aria-hidden />
                    {soldOut ? 'Sold out' : inCart ? 'In cart' : 'Add'}
                  </button>
                </td>
              </tr>
            )
          })}
        </tbody>
      </table>
    </div>
  )
}
