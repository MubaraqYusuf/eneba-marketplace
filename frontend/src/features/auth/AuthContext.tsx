import { useCallback, useEffect, useState, type ReactNode } from 'react'
import { api, getToken, setToken } from '../../api/client'
import type { AuthResponseDto, UserDto } from '../../types'
import { AuthContext } from './auth-context'

/*
  Auth is one of only two pieces of global state (cart is the other).
  It is global because every page needs to know who is signed in.
  Everything else is server state and lives in TanStack Query.
*/



export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<UserDto | null>(null)
  const [loading, setLoading] = useState<boolean>(getToken() !== null)

  useEffect(() => {
    if (!getToken()) return
    api
      .get<{ user: UserDto }>('/auth/me')
      .then((res) => setUser(res.user))
      .catch(() => setToken(null))
      .finally(() => setLoading(false))
  }, [])

  const applyAuth = useCallback((res: AuthResponseDto) => {
    setToken(res.token)
    setUser(res.user)
  }, [])

  const login = useCallback(
    async (email: string, password: string) => {
      applyAuth(await api.post<AuthResponseDto>('/auth/login', { email, password }))
    },
    [applyAuth],
  )

  const register = useCallback(
    async (name: string, email: string, password: string) => {
      applyAuth(await api.post<AuthResponseDto>('/auth/register', { name, email, password }))
    },
    [applyAuth],
  )

  const logout = useCallback(async () => {
    try {
      await api.post('/auth/logout')
    } catch {
      // Token may already be gone, local sign out still applies.
    }
    setToken(null)
    setUser(null)
  }, [])

  return (
    <AuthContext.Provider value={{ user, loading, login, register, logout }}>
      {children}
    </AuthContext.Provider>
  )
}

