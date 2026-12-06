import { KeyRound } from 'lucide-react'
import { useEffect, useState, type FormEvent } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { api } from '../api/client'
import EmptyState from '../components/EmptyState'
import { useAuth } from '../features/auth/useAuth'
import { useCart } from '../features/cart/useCart'
import type { CheckoutResponseDto } from '../types'

/**
 * Checkout. Signed in users only. Payment is simulated: card
 * 4242 4242 4242 4242 passes, a number ending in 0002 fails, and
 * the page says so openly. On success the API returns the keys.
 */
export default function CheckoutPage() {
  const { user, loading } = useAuth()
  const { items, total, clear } = useCart()
  const navigate = useNavigate()
  const [card, setCard] = useState('4242424242424242')
  const [error, setError] = useState<string | null>(null)
  const [busy, setBusy] = useState(false)
  const [result, setResult] = useState<CheckoutResponseDto | null>(null)

  useEffect(() => {
    if (!loading && !user) {
      navigate('/login', {
        state: { notice: 'Sign in first, then you can check out.', next: '/checkout' },
        replace: true,
      })
    }
  }, [loading, user, navigate])

  async function onSubmit(e: FormEvent) {
    e.preventDefault()
    setBusy(true)
    setError(null)
    try {
      const res = await api.post<CheckoutResponseDto>('/checkout', {
        offer_ids: items.map((i) => i.offerId),
        card_number: card,
      })
      setResult(res)
      clear()
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Checkout failed. Try again.')
    } finally {
      setBusy(false)
    }
  }

  if (result) {
    return (
      <main className="mx-auto w-full max-w-2xl px-5 py-10">
        <div className="rounded-none bg-panel p-6">
          <h1 className="flex items-center gap-2 text-2xl font-extrabold text-ink">
            <KeyRound className="h-7 w-7 text-deal" aria-hidden /> Payment went through
          </h1>
          <p className="mt-2 text-sm text-secondary">
            Order number {result.order.id}, total EUR {result.order.total.toFixed(2)}. Your keys are
            below and saved in your order history.
          </p>
          <ul className="mt-5 space-y-3">
            {result.keys.map((k) => (
              <li key={k.key} className="rounded-none bg-deep px-4 py-3">
                <p className="text-sm font-semibold text-ink">{k.product}</p>
                <p className="mt-1 select-all font-mono text-base font-bold tracking-wide text-accent">
                  {k.key}
                </p>
              </li>
            ))}
          </ul>
          <Link
            to="/orders"
            className="mt-6 inline-block rounded-none bg-accent px-5 py-2.5 font-extrabold text-deep hover:bg-accent-hover"
          >
            See order history
          </Link>
        </div>
      </main>
    )
  }

  return (
    <main className="mx-auto w-full max-w-2xl px-5 py-10">
      <h1 className="mb-4 text-2xl font-extrabold text-ink">Checkout</h1>
      {items.length === 0 ? (
        <EmptyState title="Nothing to check out" message="Your cart is empty. Add a game first, then come back here." />
      ) : (
        <form onSubmit={onSubmit} className="rounded-none bg-panel p-6">
          <ul className="mb-5 space-y-2">
            {items.map((item) => (
              <li key={item.offerId} className="flex justify-between text-sm">
                <span className="text-secondary">
                  {item.title} <span className="text-muted">({item.sellerName}, {item.region})</span>
                </span>
                <span className="font-bold text-ink">EUR {item.price.toFixed(2)}</span>
              </li>
            ))}
          </ul>
          <p className="mb-5 flex justify-between border-t border-elevated pt-3 text-base font-bold text-ink">
            <span>Total</span>
            <span className="text-accent">EUR {total.toFixed(2)}</span>
          </p>
          {error && (
            <p role="alert" className="mb-4 rounded-none bg-sale/20 px-3 py-2 text-sm font-semibold text-ink">
              {error}
            </p>
          )}
          <label className="mb-2 block text-sm font-semibold text-secondary">
            Test card number
            <input
              required
              inputMode="numeric"
              value={card}
              onChange={(e) => setCard(e.target.value)}
              className="mt-1 h-11 w-full rounded-none bg-light px-3 font-mono text-deep focus:outline-none focus:ring-2 focus:ring-accent"
            />
          </label>
          <p className="mb-5 text-xs text-muted">
            This is a simulated payment, no real money moves. The card filled in passes. Use a number
            ending in 0002 to see a declined payment.
          </p>
          <button
            type="submit"
            disabled={busy}
            className="w-full rounded-none bg-accent py-3 font-extrabold text-deep hover:bg-accent-hover disabled:opacity-50"
          >
            {busy ? 'Processing payment...' : `Pay EUR ${total.toFixed(2)}`}
          </button>
        </form>
      )}
    </main>
  )
}
