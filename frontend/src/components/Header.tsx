import { LogIn, Package, ShoppingCart, UserRound } from 'lucide-react'
import { Link, NavLink } from 'react-router-dom'
import SearchBox from './SearchBox'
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
  const { user, logout } = useAuth()
  const { items, openCart } = useCart()

  return (
    <header className="sticky top-0 z-40 bg-page shadow-[0_2px_12px_rgba(31,10,77,0.45)]">
      <div className="mx-auto flex w-full max-w-[1240px] items-center gap-3 px-5 py-3 tablet:gap-5">
        <Link to="/" className="shrink-0 text-2xl font-extrabold tracking-tight text-ink">
          key<span className="text-accent">market</span>
        </Link>

        <SearchBox />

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
            className="relative flex items-center rounded-none bg-elevated p-2.5 text-ink hover:bg-panel"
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

      <nav className="bg-deep" aria-label="Categories">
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
