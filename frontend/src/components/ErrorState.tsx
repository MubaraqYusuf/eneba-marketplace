import { CloudOff } from 'lucide-react'

interface Props {
  message: string
  onRetry?: () => void
}

/** Shown when the API cannot be reached or returns an error. This is a shop, so the message is written for shoppers, not developers. */
export default function ErrorState({ message, onRetry }: Props) {
  return (
    <div className="mx-auto flex max-w-md flex-col items-center gap-2 rounded-none bg-panel px-6 py-12 text-center">
      <CloudOff className="h-10 w-10 text-sale" aria-hidden />
      <h2 className="text-lg font-bold text-ink">Something went wrong</h2>
      <p className="text-sm text-secondary">{message}</p>
      {onRetry && (
        <button
          type="button"
          onClick={onRetry}
          className="mt-2 rounded-none bg-accent px-4 py-2 text-sm font-bold text-deep hover:bg-accent-hover"
        >
          Try again
        </button>
      )}
    </div>
  )
}
