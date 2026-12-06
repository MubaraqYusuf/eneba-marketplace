import { createContext } from 'react'
import type { CartItem } from '../../types'

export interface CartContextValue {
  items: CartItem[]
  isOpen: boolean
  openCart: () => void
  closeCart: () => void
  add: (item: CartItem) => void
  remove: (offerId: number) => void
  clear: () => void
  has: (offerId: number) => boolean
  total: number
}

export const CartContext = createContext<CartContextValue | null>(null)
