interface Props {
  fromPrice: number | null
  basePrice: number
  discountPercent: number | null
}

/** Price area of a card: discount badge, current price, old price. Presentational only. */
export default function PriceBlock({ fromPrice, basePrice, discountPercent }: Props) {
  if (fromPrice === null) {
    return <p className="text-sm text-muted">No offers yet</p>
  }
  return (
    <div className="flex items-end gap-2">
      {discountPercent !== null && (
        <span className="rounded bg-deal px-1.5 py-0.5 text-xs font-extrabold text-deep">
          -{discountPercent}%
        </span>
      )}
      <span className="text-lg font-extrabold leading-none text-accent">
        EUR {fromPrice.toFixed(2)}
      </span>
      {discountPercent !== null && (
        <span className="text-xs leading-none text-muted line-through">EUR {basePrice.toFixed(2)}</span>
      )}
    </div>
  )
}
