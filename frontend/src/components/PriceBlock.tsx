interface Props {
  fromPrice: number | null
  basePrice: number
  discountPercent: number | null
}

/**
 * Price area of a card, the benchmark anatomy: a small From label,
 * the big price at 22px weight 800, the struck through Was price,
 * and the discount percent in green. Presentational only.
 */
export default function PriceBlock({ fromPrice, basePrice, discountPercent }: Props) {
  if (fromPrice === null) {
    return <p className="text-sm text-muted">No offers yet</p>
  }
  return (
    <div>
      <p className="text-[11px] font-semibold uppercase tracking-wide text-muted">From</p>
      <div className="flex flex-wrap items-baseline gap-x-2">
        <span className="text-[22px] font-extrabold leading-none text-ink">
          EUR {fromPrice.toFixed(2)}
        </span>
        {discountPercent !== null && (
          <>
            <span className="text-sm font-extrabold leading-none text-discount">
              -{discountPercent}%
            </span>
            <span className="text-xs leading-none text-muted line-through">
              EUR {basePrice.toFixed(2)}
            </span>
          </>
        )}
      </div>
    </div>
  )
}
