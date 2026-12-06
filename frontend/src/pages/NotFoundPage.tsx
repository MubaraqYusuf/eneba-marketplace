import { Link } from 'react-router-dom'

export default function NotFoundPage() {
  return (
    <main className="mx-auto flex w-full max-w-md flex-col items-center px-5 py-20 text-center">
      <p className="text-6xl font-extrabold text-accent">404</p>
      <h1 className="mt-3 text-2xl font-extrabold text-ink">This page is not in the shop</h1>
      <p className="mt-2 text-sm text-secondary">
        The link may be wrong, or the page moved. Head back to the store and keep browsing.
      </p>
      <Link
        to="/store"
        className="mt-6 rounded-none bg-accent px-6 py-3 font-extrabold text-deep hover:bg-accent-hover"
      >
        Go to the store
      </Link>
    </main>
  )
}
