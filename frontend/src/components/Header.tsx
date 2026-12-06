import { LogIn, Package, Search, ShoppingCart, UserRound } from 'lucide-react'
import { useState, type FormEvent } from 'react'
import { Link, NavLink, useNavigate } from 'react-router-dom'
import { useAuth } from '../features/auth/useAuth'
import { useCart } from '../features/cart/useCart'

const NAV = [
  { to: '/store', label: 'Store' },
  { to: '/store?genre=RPG', label: 'RPG' },
  { to: '/store?genre=Shooter', label: 'Shooter' },
  { to: '/store?genre=Strategy', label: 'Strategy' },
  { to: '/store?genre=Sports', label: 'Sports' },
  { to: '/store?sort=discount', label: 'Deals' },
]

/** Top bar: our own wordmark, working search, account and cart. No API status badge, this is a shop. */
export default function Header() {
  const [query, setQuery] = useState('')
  const navigate = useNavigate()
  const { user, logout } = useAuth()
  const { items, openCart } = useCart()

  function onSearch(e: FormEvent) {
    e.preventDefault()
    const q = query.trim()
    if (q) navigate(`/search?q=${encodeURIComponent(q)}`)
  }

  return (
    <header className="sticky top-0 z-40 bg-page shadow-[0_2px_12px_rgba(31,10,77,0.45)]">
      <div className="mx-auto flex w-full max-w-[1240px] items-center gap-3 px-5 py-3 tablet:gap-5">
        <Link to="/" className="shrink-0 text-2xl font-extrabold tracking-tight text-ink">
          key<span className="text-accent">market</span>
        </Link>

        <form onSubmit={onSearch} className="flex flex-1 items-center" role="search">
          <label htmlFor="site-search" className="sr-only">
            Search games
          </label>
          <input
            id="site-search"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Search games, for example Witcher or Elden Ring"
            className="h-11 w-full rounded-l-lg bg-light px-4 text-sm text-deep placeholder:text-deep/60 focus:outline-none focus:ring-2 focus:ring-accent"
          />
          <button
            type="submit"
            aria-label="Search"
            className="flex h-11 items-center rounded-r-lg bg-accent px-4 font-bold text-deep hover:bg-accent-hover"
          >
            <Search className="h-5 w-5" aria-hidden />
          </button>
        </form>

        <nav className="flex shrink-0 items-center gap-2 tablet:gap-4" aria-label="Account">
          {user ? (
            <>
              <Link
                to="/orders"
                className="hidden items-center gap-1 text-sm font-semibold text-ink hover:text-accent tablet:flex"
              >
                <Package className="h-5 w-5" aria-hidden /> Orders
              </Link>
              <span className="hidden items-center gap-1 text-sm text-secondary laptop:flex">
                <UserRound className="h-5 w-5" aria-hidden /> {user.name}
              </span>
              <button
                type="button"
                onClick={() => void logout()}
                className="text-sm font-semibold text-ink hover:text-accent"
              >
                Log out
              </button>
            </>
          ) : (
            <Link
              to="/login"
              className="flex items-center gap-1 text-sm font-semibold text-ink hover:text-accent"
            >
              <LogIn className="h-5 w-5" aria-hidden /> Sign in
            </Link>
          )}
          <button
            type="button"
            onClick={openCart}
            aria-label={`Open cart, ${items.length} items`}
            className="relative flex items-center rounded-lg bg-elevated p-2.5 text-ink hover:bg-panel"
          >
            <ShoppingCart className="h-5 w-5" aria-hidden />
            {items.length > 0 && (
              <span className="absolute -right-1.5 -top-1.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-accent px-1 text-xs font-extrabold text-deep">
                {items.length}
              </span>
            )}
          </button>
        </nav>
      </div>

      <nav className="border-t border-elevated" aria-label="Categories">
        <div className="mx-auto flex w-full max-w-[1240px] gap-1 overflow-x-auto px-5">
          {NAV.map((item) => (
            <NavLink
              key={item.label}
              to={item.to}
              className="whitespace-nowrap px-3 py-2 text-sm font-semibold text-secondary hover:text-accent"
            >
              {item.label}
            </NavLink>
          ))}
        </div>
      </nav>
    </header>
  )
}
