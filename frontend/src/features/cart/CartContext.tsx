import { useCallback, useMemo, useState, type ReactNode } from 'react'
import type { CartItem } from '../../types'
import { CartContext, type CartContextValue } from './cart-context'

/*
  Cart is the second piece of global state. It is client only data
  (the server only sees it at checkout), so it does not belong in
  TanStack Query. It is saved to localStorage so a refresh keeps it.
*/

const STORAGE_KEY = 'eneba_marketplace_cart'



function loadCart(): CartItem[] {
  try {
    return JSON.parse(localStorage.getItem(STORAGE_KEY) ?? '[]') as CartItem[]
  } catch {
    return []
  }
}

export function CartProvider({ children }: { children: ReactNode }) {
  const [items, setItems] = useState<CartItem[]>(loadCart)
  const [isOpen, setIsOpen] = useState(false)

  const save = useCallback((next: CartItem[]) => {
    setItems(next)
    localStorage.setItem(STORAGE_KEY, JSON.stringify(next))
  }, [])

  const add = useCallback(
    (item: CartItem) => {
      setItems((prev) => {
        if (prev.some((i) => i.offerId === item.offerId)) return prev
        const next = [...prev, item]
        localStorage.setItem(STORAGE_KEY, JSON.stringify(next))
        return next
      })
      setIsOpen(true)
    },
    [],
  )

  const remove = useCallback(
    (offerId: number) => save(items.filter((i) => i.offerId !== offerId)),
    [items, save],
  )

  const clear = useCallback(() => save([]), [save])
  const has = useCallback((offerId: number) => items.some((i) => i.offerId === offerId), [items])
  const total = useMemo(() => items.reduce((sum, i) => sum + i.price, 0), [items])

  const value: CartContextValue = {
    items,
    isOpen,
    openCart: () => setIsOpen(true),
    closeCart: () => setIsOpen(false),
    add,
    remove,
    clear,
    has,
    total,
  }

  return <CartContext.Provider value={value}>{children}</CartContext.Provider>
}

