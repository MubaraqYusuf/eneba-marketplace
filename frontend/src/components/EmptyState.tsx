import { SearchX } from 'lucide-react'

interface Props {
  title: string
  message: string
}

/** Shown when a list has no results, instead of a blank page. */
export default function EmptyState({ title, message }: Props) {
  return (
    <div className="mx-auto flex max-w-md flex-col items-center gap-2 rounded-none bg-panel px-6 py-12 text-center">
      <SearchX className="h-10 w-10 text-muted" aria-hidden />
      <h2 className="text-lg font-bold text-ink">{title}</h2>
      <p className="text-sm text-secondary">{message}</p>
    </div>
  )
}
