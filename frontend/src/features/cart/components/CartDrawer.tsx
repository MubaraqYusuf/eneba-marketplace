import { Trash2, X } from 'lucide-react'
import { Link } from 'react-router-dom'
import CoverImage from '../../../components/CoverImage'
import { useCart } from '../useCart'

/** Slide in cart. Checkout itself lives on its own page. */
export default function CartDrawer() {
  const { items, isOpen, closeCart, remove, total } = useCart()

  if (!isOpen) return null

  return (
    <div className="fixed inset-0 z-50" role="dialog" aria-label="Shopping cart">
      <button type="button" aria-label="Close cart" onClick={closeCart} className="absolute inset-0 bg-deep/70" />
      <aside className="absolute right-0 top-0 flex h-full w-full max-w-sm flex-col bg-drawer shadow-xl">
        <div className="flex items-center justify-between border-b border-elevated px-5 py-4">
          <h2 className="text-lg font-extrabold text-ink">Your cart</h2>
          <button type="button" onClick={closeCart} aria-label="Close" className="rounded-none bg-elevated p-2 text-ink">
            <X className="h-5 w-5" aria-hidden />
          </button>
        </div>

        <div className="flex-1 space-y-3 overflow-y-auto px-5 py-4">
          {items.length === 0 && (
            <p className="text-sm text-secondary">Your cart is empty. Games you add will show up here.</p>
          )}
          {items.map((item) => (
            <div key={item.offerId} className="flex gap-3 rounded-none bg-panel p-3">
              <div className="w-12 shrink-0 overflow-hidden rounded-none">
                <CoverImage url={item.coverImageUrl} title={item.title} />
              </div>
              <div className="min-w-0 flex-1">
                <p className="truncate text-sm font-semibold text-ink">{item.title}</p>
                <p className="text-xs text-muted">
                  {item.sellerName} | {item.region}
                </p>
                <p className="mt-1 text-sm font-extrabold text-accent">EUR {item.price.toFixed(2)}</p>
              </div>
              <button
                type="button"
                onClick={() => remove(item.offerId)}
                aria-label={`Remove ${item.title} from cart`}
                className="self-start rounded-none bg-elevated p-2 text-secondary hover:text-sale"
              >
                <Trash2 className="h-4 w-4" aria-hidden />
              </button>
            </div>
          ))}
        </div>

        {items.length > 0 && (
          <div className="border-t border-elevated px-5 py-4">
            <p className="mb-3 flex justify-between text-base font-bold text-ink">
              <span>Total</span>
              <span className="text-accent">EUR {total.toFixed(2)}</span>
            </p>
            <Link
              to="/checkout"
              onClick={closeCart}
              className="block rounded-none bg-accent py-3 text-center text-base font-extrabold text-deep hover:bg-accent-hover"
            >
              Go to checkout
            </Link>
          </div>
        )}
      </aside>
    </div>
  )
}
