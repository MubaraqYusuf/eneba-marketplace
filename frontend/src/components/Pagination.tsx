import { pageList } from '../lib/pagination'

interface Props {
  current: number
  last: number
  onChange: (page: number) => void
}

/** Proper page list: first, last, current with neighbours, ellipsis for gaps. */
export default function Pagination({ current, last, onChange }: Props) {
  if (last <= 1) return null
  const items = pageList(current, last)
  const btn = 'min-w-10 px-3 py-2 text-sm font-bold'
  return (
    <nav className="mt-6 flex items-center justify-center gap-1.5" aria-label="Pagination">
      <button
        type="button"
        disabled={current <= 1}
        onClick={() => onChange(current - 1)}
        className={`${btn} rounded-none bg-panel text-ink disabled:opacity-40`}
      >
        Previous
      </button>
      {items.map((item, i) =>
        item === 'ellipsis' ? (
          <span key={`e-${i}`} className="px-1 text-sm text-muted" aria-hidden>
            ...
          </span>
        ) : (
          <button
            key={item}
            type="button"
            onClick={() => onChange(item)}
            aria-current={item === current ? 'page' : undefined}
            className={`${btn} rounded-none ${
              item === current ? 'bg-accent text-deep' : 'bg-panel text-ink hover:bg-elevated'
            }`}
          >
            {item}
          </button>
        ),
      )}
      <button
        type="button"
        disabled={current >= last}
        onClick={() => onChange(current + 1)}
        className={`${btn} rounded-none bg-panel text-ink disabled:opacity-40`}
      >
        Next
      </button>
    </nav>
  )
}
