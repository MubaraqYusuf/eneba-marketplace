/*
  DTO types. These match the Laravel API Resources field for field:
  ProductResource, OfferResource, OrderResource, UserResource.
  If the API shape changes, these types are the one place to update.
*/

export interface ProductDto {
  id: number
  title: string
  slug: string
  genre: string
  release_date: string | null
  base_price: number
  sales_count: number
  cover_image_url: string | null
  platforms: string[]
  from_price: number | null
  discount_percent: number | null
  regions: string[]
  description?: string
}

export interface OfferDto {
  id: number
  price: number
  region: string
  delivery_type: string
  stock: number
  seller: {
    name: string
    rating: number
    sales_count: number
    is_verified: boolean
  }
}

export interface UserDto {
  id: number
  name: string
  email: string
}

export interface OrderItemDto {
  id: number
  product: string | null
  product_slug: string | null
  price_paid: number
  key: string | null
}

export interface OrderDto {
  id: number
  status: string
  total: number
  created_at: string | null
  items: OrderItemDto[]
}

export interface HomeBlockDto {
  block: { key: string; title: string; position: number } | null
  products: ProductDto[]
}

/* One home page read: all five blocks plus the filter facets. */
export interface HomeDto {
  hero: HomeBlockDto
  'best-sellers': HomeBlockDto
  deals: HomeBlockDto
  trending: HomeBlockDto
  'new-releases': HomeBlockDto
  facets: FacetsDto
}

export interface FacetsDto {
  platforms: string[]
  genres: string[]
  regions: string[]
}

export interface ProductListDto {
  data: ProductDto[]
  meta: {
    total: number
    per_page: number
    current_page: number
    last_page: number
  }
  facets: FacetsDto
}

export interface AuthResponseDto {
  token: string
  user: UserDto
}

export interface CheckoutResponseDto {
  order: { id: number; total: number; status: string }
  keys: { product: string; key: string }[]
}

/** One cart line. A cart line is one chosen offer, quantity is always 1 per line, keys are single use. */
export interface CartItem {
  offerId: number
  productSlug: string
  title: string
  coverImageUrl: string | null
  price: number
  region: string
  sellerName: string
}
