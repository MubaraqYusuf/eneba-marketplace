import { Link } from 'react-router-dom'

/** Footer with shop links and a plain note that this is a student project build. */
export default function Footer() {
  return (
    <footer className="mt-10 bg-deep">
      <div className="mx-auto grid w-full max-w-[1240px] gap-8 px-5 py-10 tablet:grid-cols-3">
        <div>
          <p className="text-xl font-extrabold text-ink">
            key<span className="text-accent">market</span>
          </p>
          <p className="mt-2 text-sm text-secondary">
            Game keys at fair prices, from sellers you can compare side by side. Keys are delivered
            the moment your payment goes through.
          </p>
        </div>
        <nav aria-label="Shop">
          <h3 className="mb-2 text-sm font-bold uppercase tracking-wide text-muted">Shop</h3>
          <ul className="space-y-1 text-sm text-secondary">
            <li><Link className="hover:text-accent" to="/store">All games</Link></li>
            <li><Link className="hover:text-accent" to="/store?sort=discount">Deals</Link></li>
            <li><Link className="hover:text-accent" to="/store?sort=newest">New releases</Link></li>
            <li><Link className="hover:text-accent" to="/orders">Your orders</Link></li>
          </ul>
        </nav>
        <nav aria-label="Help">
          <h3 className="mb-2 text-sm font-bold uppercase tracking-wide text-muted">Help</h3>
          <ul className="space-y-1 text-sm text-secondary">
            <li>How to activate a key</li>
            <li>Payment is simulated, no real money is charged</li>
            <li>Built as the Eneba Intern Assignment 2027</li>
          </ul>
        </nav>
      </div>
      <div className="border-t border-panel py-4 text-center text-xs text-muted">
        keymarket, a demo marketplace built for an internship assignment. Not affiliated with Eneba.
      </div>
    </footer>
  )
}
