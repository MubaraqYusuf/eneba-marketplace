<?php
namespace App\Services;

use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductPlatform;
use Illuminate\Database\Eloquent\Builder;

/**
 * Store catalogue reads: listing with filters, sorting, pagination,
 * filter facets and single product lookup. No other service runs
 * catalogue queries.
 */
class CatalogService
{
    /** Base query: active products with everything a card needs. */
    public function baseQuery(): Builder
    {
        return Product::query()
            ->where('is_active', true)
            ->with([
                'platforms',
                'offers' => fn ($q) => $q->orderBy('price'),
            ]);
    }

    public function listProducts(array $filters): array
    {
        $query = $this->baseQuery();

        if (! empty($filters['platform'])) {
            $query->whereHas('platforms', fn ($q) => $q->whereIn('platform', (array) $filters['platform']));
        }
        if (! empty($filters['genre'])) {
            $query->whereIn('genre', (array) $filters['genre']);
        }
        if (! empty($filters['region'])) {
            $query->whereHas('offers', fn ($q) => $q->whereIn('region', (array) $filters['region']));
        }
        if (isset($filters['max_price'])) {
            $query->whereHas('offers', fn ($q) => $q->where('price', '<=', (float) $filters['max_price']));
        }
        if (isset($filters['min_price'])) {
            $query->whereHas('offers', fn ($q) => $q->where('price', '>=', (float) $filters['min_price']));
        }
        if (! empty($filters['q'])) {
            $query->where('title', 'ILIKE', '%' . $filters['q'] . '%');
        }

        switch ($filters['sort'] ?? 'popular') {
            case 'price_asc':
                $query->orderByRaw('(SELECT MIN(price) FROM offers WHERE offers.product_id = products.id) ASC NULLS LAST');
                break;
            case 'price_desc':
                $query->orderByRaw('(SELECT MIN(price) FROM offers WHERE offers.product_id = products.id) DESC NULLS LAST');
                break;
            case 'name':
                $query->orderBy('title');
                break;
            case 'newest':
                $query->orderByDesc('release_date');
                break;
            case 'discount':
                $query->orderByRaw('(SELECT MIN(price) FROM offers WHERE offers.product_id = products.id) / NULLIF(base_price, 0) ASC NULLS LAST');
                break;
            default:
                $query->orderByDesc('sales_count');
        }

        $perPage = min(48, max(1, (int) ($filters['per_page'] ?? 24)));
        $page = $query->paginate($perPage);

        return [
            'items' => $page->items(),
            'meta' => [
                'total' => $page->total(),
                'per_page' => $page->perPage(),
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
            ],
            'facets' => $this->facets(),
        ];
    }

    /** Filter options built from real data, so the sidebar is never hardcoded. */
    public function facets(): array
    {
        return [
            'platforms' => ProductPlatform::query()->distinct()->orderBy('platform')->pluck('platform')->all(),
            'genres' => Product::query()->where('is_active', true)->distinct()->orderBy('genre')->pluck('genre')->all(),
            'regions' => Offer::query()->distinct()->orderBy('region')->pluck('region')->all(),
        ];
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->baseQuery()->where('slug', $slug)->first();
    }
}
