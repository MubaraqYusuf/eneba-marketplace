import { useState, type FormEvent } from 'react'
import { Link, useLocation, useNavigate } from 'react-router-dom'
import { ApiError } from '../api/client'
import { useAuth } from '../features/auth/useAuth'

export default function LoginPage() {
  const [email, setEmail] = useState('demo@eneba.local')
  const [password, setPassword] = useState('demo1234')
  const [error, setError] = useState<string | null>(null)
  const [busy, setBusy] = useState(false)
  const { login } = useAuth()
  const navigate = useNavigate()
  const location = useLocation()
  const notice = (location.state as { notice?: string } | null)?.notice
  const next = (location.state as { next?: string } | null)?.next ?? '/'

  async function onSubmit(e: FormEvent) {
    e.preventDefault()
    setBusy(true)
    setError(null)
    try {
      await login(email, password)
      navigate(next)
    } catch (err) {
      setError(err instanceof ApiError ? err.message : 'Sign in failed. Try again.')
    } finally {
      setBusy(false)
    }
  }

  return (
    <main className="mx-auto w-full max-w-md px-5 py-10">
      <form onSubmit={onSubmit} className="rounded-none bg-panel p-6">
        <h1 className="mb-1 text-2xl font-extrabold text-ink">Sign in</h1>
        <p className="mb-5 text-sm text-secondary">
          You need an account to check out and see your keys. Demo account is filled in for you.
        </p>
        {notice && <p className="mb-4 rounded-none bg-elevated px-3 py-2 text-sm text-accent">{notice}</p>}
        {error && (
          <p role="alert" className="mb-4 rounded-none bg-sale/20 px-3 py-2 text-sm font-semibold text-ink">
            {error}
          </p>
        )}
        <label className="mb-3 block text-sm font-semibold text-secondary">
          Email
          <input
            type="email"
            required
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            className="mt-1 h-11 w-full rounded-none bg-light px-3 text-deep focus:outline-none focus:ring-2 focus:ring-accent"
          />
        </label>
        <label className="mb-5 block text-sm font-semibold text-secondary">
          Password
          <input
            type="password"
            required
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            className="mt-1 h-11 w-full rounded-none bg-light px-3 text-deep focus:outline-none focus:ring-2 focus:ring-accent"
          />
        </label>
        <button
          type="submit"
          disabled={busy}
          className="w-full rounded-none bg-accent py-3 font-extrabold text-deep hover:bg-accent-hover disabled:opacity-50"
        >
          {busy ? 'Signing in...' : 'Sign in'}
        </button>
        <p className="mt-4 text-center text-sm text-secondary">
          No account yet?{' '}
          <Link to="/register" className="font-bold text-accent hover:text-accent-hover">
            Create one
          </Link>
        </p>
      </form>
    </main>
  )
}
