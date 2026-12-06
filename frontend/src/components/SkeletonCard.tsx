/** Loading placeholder with the same shape as a real product card. */
export default function SkeletonCard() {
  return (
    <div className="min-w-[160px] max-w-[220px] shrink-0 animate-pulse overflow-hidden rounded-none bg-panel tablet:min-w-[180px]">
      <div className="aspect-[2/3] w-full bg-elevated" />
      <div className="space-y-2 p-3">
        <div className="h-3 w-2/3 rounded-none bg-elevated" />
        <div className="h-4 w-full rounded-none bg-elevated" />
        <div className="h-5 w-1/2 rounded-none bg-elevated" />
      </div>
    </div>
  )
}
