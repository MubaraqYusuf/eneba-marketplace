/**
 * Page list with ellipsis. Always shows the first and last page and
 * the current page with its neighbours. Gaps become one ellipsis
 * marker each. Examples (current, last):
 * (1, 5) -> 1 2 3 4 5
 * (1, 20) -> 1 2 ... 20
 * (10, 20) -> 1 ... 9 10 11 ... 20
 * (20, 20) -> 1 ... 19 20
 */
export type PageItem = number | 'ellipsis'

export function pageList(current: number, last: number): PageItem[] {
  if (last <= 7) {
    return Array.from({ length: last }, (_, i) => i + 1)
  }
  const pages = new Set<number>([1, last, current - 1, current, current + 1])
  const sorted = [...pages].filter((p) => p >= 1 && p <= last).sort((a, b) => a - b)
  const items: PageItem[] = []
  let prev = 0
  for (const page of sorted) {
    if (prev > 0 && page - prev > 1) items.push('ellipsis')
    items.push(page)
    prev = page
  }
  return items
}
