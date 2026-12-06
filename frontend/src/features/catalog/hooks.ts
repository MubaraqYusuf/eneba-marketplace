import { useQuery } from '@tanstack/react-query'
import { api } from '../../api/client'
import type { HomeBlockDto, ProductDto, ProductListDto } from '../../types'

/* All catalogue reads go through these hooks. Pages never fetch. */

export interface ProductFilters {
  platform: string[]
  region: string[]
  genre: string[]
  maxPrice: number | null
  sort: string
  page: number
}

function filterQuery(f: ProductFilters): string {
  const params = new URLSearchParams()
  f.platform.forEach((p) => params.append('platform[]', p))
  f.region.forEach((r) => params.append('region[]', r))
  f.genre.forEach((g) => params.append('genre[]', g))
  if (f.maxPrice !== null) params.set('max_price', String(f.maxPrice))
  params.set('sort', f.sort)
  params.set('page', String(f.page))
  params.set('per_page', '24')
  return params.toString()
}

export function useProducts(filters: ProductFilters) {
  return useQuery({
    queryKey: ['products', filters],
    queryFn: () => api.get<ProductListDto>(`/products?${filterQuery(filters)}`),
  })
}

export function useProduct(slug: string) {
  return useQuery({
    queryKey: ['product', slug],
    queryFn: () => api.get<{ data: ProductDto }>(`/products/${slug}`),
  })
}

export function useSearch(query: string) {
  return useQuery({
    queryKey: ['search', query],
    queryFn: () => api.get<{ query: string; results: ProductDto[] }>(`/search?q=${encodeURIComponent(query)}`),
    enabled: query.trim().length > 0,
  })
}

export function useFacets() {
  return useQuery({
    queryKey: ['facets'],
    queryFn: () => api.get<ProductListDto>('/products?per_page=1'),
    select: (res) => res.facets,
  })
}

export function useHomeBlock(key: 'hero' | 'best-sellers' | 'deals' | 'trending' | 'new-releases') {
  return useQuery({
    queryKey: ['home', key],
    queryFn: () => api.get<HomeBlockDto>(`/home/${key}`),
  })
}
