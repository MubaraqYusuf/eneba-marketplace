import { Search } from 'lucide-react'
import { useEffect, useRef, useState, type FormEvent } from 'react'
import { useNavigate } from 'react-router-dom'
import { useSearch } from '../features/catalog/hooks'

function useDebounced(value: string, delay: number): string {
  const [debounced, setDebounced] = useState(value)
  useEffect(() => {
    const t = setTimeout(() => setDebounced(value), delay)
    return () => clearTimeout(t)
  }, [value, delay])
  return debounced
}

/**
 * Header search with a live suggestion dropdown: cover thumbnails,
 * titles and from prices, straight from the fuzzy search API.
 * Enter goes to the full search results page. Escape closes the list.
 */
export default function SearchBox() {
  const [query, setQuery] = useState('')
  const [open, setOpen] = useState(false)
  const navigate = useNavigate()
  const boxRef = useRef<HTMLDivElement>(null)
  const debounced = useDebounced(query, 250)
  const { data } = useSearch(debounced.trim().length >= 2 ? debounced : '')
  const results = open && debounced.trim().length >= 2 ? (data?.results ?? []).slice(0, 6) : []

  useEffect(() => {
    function onClickOutside(e: MouseEvent) {
      if (boxRef.current && !boxRef.current.contains(e.target as Node)) setOpen(false)
    }
    document.addEventListener('mousedown', onClickOutside)
    return () => document.removeEventListener('mousedown', onClickOutside)
  }, [])

  function onSubmit(e: FormEvent) {
    e.preventDefault()
    const q = query.trim()
    if (q) {
      setOpen(false)
      navigate(`/search?q=${encodeURIComponent(q)}`)
    }
  }

  function goToProduct(slug: string) {
    setOpen(false)
    setQuery('')
    navigate(`/product/${slug}`)
  }

  return (
    <div ref={boxRef} className="relative flex-1">
      <form onSubmit={onSubmit} className="flex items-center" role="search">
        <label htmlFor="site-search" className="sr-only">
          Search games
        </label>
        <input
          id="site-search"
          value={query}
          onChange={(e) => {
            setQuery(e.target.value)
            setOpen(true)
          }}
          onFocus={() => setOpen(true)}
          onKeyDown={(e) => {
            if (e.key === 'Escape') setOpen(false)
          }}
          placeholder="Search games, try Witcher, gta or elden"
          autoComplete="off"
          className="h-11 w-full rounded-none bg-light px-4 text-sm text-deep placeholder:text-deep/60 focus:outline-none focus:ring-2 focus:ring-accent"
        />
        <button
          type="submit"
          aria-label="Search"
          className="flex h-11 items-center rounded-none bg-accent px-4 font-bold text-deep hover:bg-accent-hover"
        >
          <Search className="h-5 w-5" aria-hidden />
        </button>
      </form>

      {results.length > 0 && (
        <ul className="absolute inset-x-0 top-full z-50 mt-1 bg-light shadow-[0_12px_32px_rgba(31,10,77,0.5)]" aria-label="Search suggestions">
          {results.map((p) => (
            <li key={p.id}>
              <button
                type="button"
                onClick={() => goToProduct(p.slug)}
                className="flex w-full items-center gap-3 px-3 py-2 text-left hover:bg-panel"
              >
                {p.cover_image_url ? (
                  <img
                    src={p.cover_image_url}
                    alt=""
                    width={32}
                    height={48}
                    loading="lazy"
                    className="h-12 w-8 shrink-0 object-cover"
                  />
                ) : (
                  <span className="flex h-12 w-8 shrink-0 items-end bg-panel p-1 text-[8px] font-bold leading-tight text-ink">
                    {p.title}
                  </span>
                )}
                <span className="min-w-0 flex-1">
                  <span className="block truncate text-sm font-bold text-deep">{p.title}</span>
                  <span className="block text-xs text-deep/60">
                    {p.platforms.join(', ')} | {p.regions.join(', ')}
                  </span>
                </span>
                <span className="shrink-0 text-sm font-extrabold text-deep">
                  {p.from_price !== null ? `EUR ${p.from_price.toFixed(2)}` : 'No offers'}
                </span>
              </button>
            </li>
          ))}
        </ul>
      )}
    </div>
  )
}
