import { useState, type FormEvent } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { ApiError } from '../api/client'
import { useAuth } from '../features/auth/useAuth'

export default function RegisterPage() {
  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState<string | null>(null)
  const [busy, setBusy] = useState(false)
  const { register } = useAuth()
  const navigate = useNavigate()

  async function onSubmit(e: FormEvent) {
    e.preventDefault()
    setBusy(true)
    setError(null)
    try {
      await register(name, email, password)
      navigate('/')
    } catch (err) {
      if (err instanceof ApiError && err.errors) {
        setError(Object.values(err.errors).flat().join(' '))
      } else {
        setError(err instanceof Error ? err.message : 'Registration failed. Try again.')
      }
    } finally {
      setBusy(false)
    }
  }

  return (
    <main className="mx-auto w-full max-w-md px-5 py-10">
      <form onSubmit={onSubmit} className="rounded-none bg-panel p-6">
        <h1 className="mb-1 text-2xl font-extrabold text-ink">Create your account</h1>
        <p className="mb-5 text-sm text-secondary">Free, and it takes under a minute.</p>
        {error && (
          <p role="alert" className="mb-4 rounded-none bg-sale/20 px-3 py-2 text-sm font-semibold text-ink">
            {error}
          </p>
        )}
        <label className="mb-3 block text-sm font-semibold text-secondary">
          Name
          <input
            required
            value={name}
            onChange={(e) => setName(e.target.value)}
            className="mt-1 h-11 w-full rounded-none bg-light px-3 text-deep focus:outline-none focus:ring-2 focus:ring-accent"
          />
        </label>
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
          Password, at least 8 characters
          <input
            type="password"
            required
            minLength={8}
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
          {busy ? 'Creating account...' : 'Create account'}
        </button>
        <p className="mt-4 text-center text-sm text-secondary">
          Already have one?{' '}
          <Link to="/login" className="font-bold text-accent hover:text-accent-hover">
            Sign in
          </Link>
        </p>
      </form>
    </main>
  )
}
