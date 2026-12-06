import { useQuery } from '@tanstack/react-query'
import { api } from '../../api/client'
import type { OrderDto } from '../../types'

export function useOrders(enabled: boolean) {
  return useQuery({
    queryKey: ['orders'],
    queryFn: () => api.get<{ orders: OrderDto[] }>('/orders'),
    enabled,
  })
}
