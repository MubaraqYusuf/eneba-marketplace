import { QueryClient, QueryClientProvider } from '@tanstack/react-query'
import { BrowserRouter, Route, Routes } from 'react-router-dom'
import Footer from './components/Footer'
import Header from './components/Header'
import { AuthProvider } from './features/auth/AuthContext'
import CartDrawer from './features/cart/components/CartDrawer'
import { CartProvider } from './features/cart/CartContext'
import { lazy, Suspense } from 'react'
import HomePage from './pages/HomePage'

/*
  Route level code splitting: every page except Home is a lazy
  chunk, so the first load only pays for the home page code.
  This cut the main bundle and the blocking time in Lighthouse.
*/
const StorePage = lazy(() => import('./pages/StorePage'))
const SearchPage = lazy(() => import('./pages/SearchPage'))
const ProductPage = lazy(() => import('./pages/ProductPage'))
const LoginPage = lazy(() => import('./pages/LoginPage'))
const RegisterPage = lazy(() => import('./pages/RegisterPage'))
const CheckoutPage = lazy(() => import('./pages/CheckoutPage'))
const OrdersPage = lazy(() => import('./pages/OrdersPage'))
const NotFoundPage = lazy(() => import('./pages/NotFoundPage'))

function PageFallback() {
  return (
    <main className="mx-auto w-full max-w-[1240px] px-5 py-6" aria-hidden>
      <div className="h-8 w-48 animate-pulse bg-panel" />
      <div className="mt-4 h-64 animate-pulse bg-panel" />
    </main>
  )
}

/*
  App root. Providers only, no page logic here:
  TanStack Query for server state, Auth and Cart for the two
  pieces of global client state, Router for pages.
*/
const queryClient = new QueryClient({
  defaultOptions: {
    queries: { retry: 1, staleTime: 30_000 },
  },
})

export default function App() {
  return (
    <QueryClientProvider client={queryClient}>
      <AuthProvider>
        <CartProvider>
          <BrowserRouter>
            <div className="flex min-h-screen flex-col">
              <Header />
              <div className="flex-1">
                <Suspense fallback={<PageFallback />}>
                  <Routes>
                    <Route path="/" element={<HomePage />} />
                    <Route path="/store" element={<StorePage />} />
                    <Route path="/search" element={<SearchPage />} />
                    <Route path="/product/:slug" element={<ProductPage />} />
                    <Route path="/login" element={<LoginPage />} />
                    <Route path="/register" element={<RegisterPage />} />
                    <Route path="/checkout" element={<CheckoutPage />} />
                    <Route path="/orders" element={<OrdersPage />} />
                    <Route path="*" element={<NotFoundPage />} />
                  </Routes>
                </Suspense>
              </div>
              <Footer />
            </div>
            <CartDrawer />
          </BrowserRouter>
        </CartProvider>
      </AuthProvider>
    </QueryClientProvider>
  )
}
