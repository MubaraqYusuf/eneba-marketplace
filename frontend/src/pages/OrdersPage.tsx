import { useEffect } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import EmptyState from '../components/EmptyState'
import ErrorState from '../components/ErrorState'
import { useAuth } from '../features/auth/useAuth'
import { useOrders } from '../features/orders/hooks'

export default function OrdersPage() {
  const { user, loading } = useAuth()
  const navigate = useNavigate()
  const { data, isLoading, isError, error, refetch } = useOrders(Boolean(user))

  useEffect(() => {
    if (!loading && !user) {
      navigate('/login', { state: { notice: 'Sign in to see your orders.', next: '/orders' }, replace: true })
    }
  }, [loading, user, navigate])

  return (
    <main className="mx-auto w-full max-w-3xl px-5 py-8">
      <h1 className="mb-5 text-2xl font-extrabold text-ink">Your orders</h1>

      {isLoading && <div className="h-48 animate-pulse rounded-none bg-panel" />}
      {isError && <ErrorState message={error.message} onRetry={() => void refetch()} />}

      {data && data.orders.length === 0 && (
        <EmptyState title="No orders yet" message="When you buy a game, the order and your keys will show up here." />
      )}

      {data && data.orders.length > 0 && (
        <div className="space-y-4">
          {data.orders.map((order) => (
            <article key={order.id} className="rounded-none bg-panel p-5">
              <header className="mb-3 flex flex-wrap items-center justify-between gap-2">
                <h2 className="font-bold text-ink">Order {order.id}</h2>
                <p className="text-sm text-secondary">
                  {order.created_at ? new Date(order.created_at).toLocaleString() : ''} |{' '}
                  <span className="font-semibold capitalize text-deal">{order.status}</span> | EUR{' '}
                  {order.total.toFixed(2)}
                </p>
              </header>
              <ul className="space-y-2">
                {order.items.map((item) => (
                  <li key={item.id} className="flex flex-wrap items-center justify-between gap-2 rounded-none bg-deep px-3 py-2">
                    {item.product_slug ? (
                      <Link to={`/product/${item.product_slug}`} className="text-sm font-semibold text-ink hover:text-accent">
                        {item.product}
                      </Link>
                    ) : (
                      <span className="text-sm font-semibold text-ink">{item.product}</span>
                    )}
                    <span className="select-all font-mono text-sm font-bold text-accent">{item.key}</span>
                  </li>
                ))}
              </ul>
            </article>
          ))}
        </div>
      )}
    </main>
  )
}
