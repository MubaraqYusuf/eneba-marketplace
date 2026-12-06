import { useQuery } from '@tanstack/react-query'
import { api } from '../../api/client'
import type { OfferDto } from '../../types'

export function useOffers(slug: string) {
  return useQuery({
    queryKey: ['offers', slug],
    queryFn: () => api.get<{ product_slug: string; offers: OfferDto[] }>(`/products/${slug}/offers`),
  })
}
