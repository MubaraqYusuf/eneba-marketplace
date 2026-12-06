import { Link } from 'react-router-dom'

function Column({
  title,
  children,
}: {
  title: string
  children: React.ReactNode
}) {
  return (
    <nav aria-label={title}>
      <h3 className="mb-3 text-sm font-extrabold uppercase tracking-wide text-ink">{title}</h3>
      <ul className="space-y-2 text-sm text-secondary">{children}</ul>
    </nav>
  )
}

const item = 'hover:text-accent'

/**
 * Proper footer: Shop, Help, About and Legal columns. Links point at
 * our own real routes where a page exists. Where no page exists the
 * entry is plain text, no fake pages.
 */
export default function Footer() {
  return (
    <footer className="mt-10 bg-deep">
      <div className="mx-auto grid w-full max-w-[1240px] gap-8 px-5 py-10 tablet:grid-cols-2 laptop:grid-cols-5">
        <div className="laptop:col-span-1">
          <p className="text-xl font-extrabold text-ink">
            key<span className="text-accent">market</span>
          </p>
          <p className="mt-2 text-sm text-secondary">
            Game keys at fair prices, from sellers you can compare side by side. Keys are delivered
            the moment your payment goes through.
          </p>
        </div>

        <Column title="Shop">
          <li><Link className={item} to="/store">All games</Link></li>
          <li><Link className={item} to="/store?sort=discount">Deals</Link></li>
          <li><Link className={item} to="/store?sort=newest">New releases</Link></li>
          <li><Link className={item} to="/store?genre=RPG">RPG</Link></li>
          <li><Link className={item} to="/orders">Your orders</Link></li>
        </Column>

        <Column title="Help">
          <li>How to activate a key: sign in, open your order, copy the key into your game launcher.</li>
          <li><Link className={item} to="/login">Sign in</Link></li>
          <li><Link className={item} to="/register">Create an account</Link></li>
          <li>Support is demo only, there is no support desk behind this shop.</li>
        </Column>

        <Column title="About">
          <li>Built as the Eneba Intern Assignment 2027.</li>
          <li>React and TypeScript frontend, Laravel API, PostgreSQL database.</li>
          <li>Sellers and prices are seeded demo data.</li>
        </Column>

        <Column title="Legal">
          <li>Payment is simulated. No real money is charged, ever.</li>
          <li>Test card 4242 4242 4242 4242 passes, a card ending 0002 is declined.</li>
          <li>Keys are single use and locked to the buyer at checkout.</li>
        </Column>
      </div>
      <div className="border-t border-panel py-4 text-center text-xs text-muted">
        keymarket is a demo marketplace built for an internship assignment. It is not affiliated
        with Eneba, and no real products are sold here.
      </div>
    </footer>
  )
}
