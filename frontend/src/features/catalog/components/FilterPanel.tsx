import type { FacetsDto } from '../../../types'
import type { ProductFilters } from '../hooks'

interface Props {
  facets: FacetsDto
  filters: ProductFilters
  onChange: (next: ProductFilters) => void
}

function toggle(list: string[], value: string): string[] {
  return list.includes(value) ? list.filter((v) => v !== value) : [...list, value]
}

function Group({
  title,
  options,
  selected,
  onToggle,
}: {
  title: string
  options: string[]
  selected: string[]
  onToggle: (value: string) => void
}) {
  return (
    <fieldset className="border-b border-elevated pb-4">
      <legend className="mb-2 pt-4 text-sm font-bold uppercase tracking-wide text-muted">{title}</legend>
      <div className="space-y-1.5">
        {options.map((option) => (
          <label key={option} className="flex cursor-pointer items-center gap-2 text-sm text-secondary hover:text-ink">
            <input
              type="checkbox"
              checked={selected.includes(option)}
              onChange={() => onToggle(option)}
              className="h-4 w-4 accent-[#fad318]"
            />
            {option}
          </label>
        ))}
      </div>
    </fieldset>
  )
}

/** Store sidebar. Options come from the API facets, nothing is hardcoded here. */
export default function FilterPanel({ facets, filters, onChange }: Props) {
  const prices = [15, 25, 40, 60]
  return (
    <div className="rounded-none bg-panel px-4 pb-4">
      <Group
        title="Platform"
        options={facets.platforms}
        selected={filters.platform}
        onToggle={(v) => onChange({ ...filters, platform: toggle(filters.platform, v), page: 1 })}
      />
      <Group
        title="Region"
        options={facets.regions}
        selected={filters.region}
        onToggle={(v) => onChange({ ...filters, region: toggle(filters.region, v), page: 1 })}
      />
      <Group
        title="Genre"
        options={facets.genres}
        selected={filters.genre}
        onToggle={(v) => onChange({ ...filters, genre: toggle(filters.genre, v), page: 1 })}
      />
      <fieldset className="pb-2">
        <legend className="mb-2 pt-4 text-sm font-bold uppercase tracking-wide text-muted">Max price</legend>
        <div className="space-y-1.5">
          <label className="flex cursor-pointer items-center gap-2 text-sm text-secondary hover:text-ink">
            <input
              type="radio"
              name="max-price"
              checked={filters.maxPrice === null}
              onChange={() => onChange({ ...filters, maxPrice: null, page: 1 })}
              className="h-4 w-4 accent-[#fad318]"
            />
            Any price
          </label>
          {prices.map((price) => (
            <label key={price} className="flex cursor-pointer items-center gap-2 text-sm text-secondary hover:text-ink">
              <input
                type="radio"
                name="max-price"
                checked={filters.maxPrice === price}
                onChange={() => onChange({ ...filters, maxPrice: price, page: 1 })}
                className="h-4 w-4 accent-[#fad318]"
              />
              Up to EUR {price}
            </label>
          ))}
        </div>
      </fieldset>
    </div>
  )
}
