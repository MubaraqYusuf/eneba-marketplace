<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\OfferResource;
use App\Http\Resources\ProductResource;
use App\Services\CatalogService;
use App\Services\OfferService;
use App\Services\SearchService;
use App\Support\PublicCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Thin: validation is in the form request, logic is in services. */
class ProductController extends Controller
{
    public function __construct(
        private CatalogService $catalog,
        private OfferService $offers,
        private SearchService $search,
    ) {}

    public function index(ProductIndexRequest $request): JsonResponse
    {
        // Cached per filter set, see PublicCache::listKey. The
        // listing is seeded demo data, so the second identical read
        // costs no queries.
        $filters = $request->validated();
        $body = PublicCache::remember(PublicCache::listKey($filters), function () use ($filters, $request) {
            $result = $this->catalog->listProducts($filters);
            return [
                'data' => ProductResource::collection($result['items'])->toArray($request),
                'meta' => $result['meta'],
                'facets' => $result['facets'],
            ];
        });
        return response()->json($body);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        // Cached: a product row never changes through the app. The
        // offers read stays live, OfferService counts available keys
        // on every call, so stock is never served from this cache.
        $data = PublicCache::remember("catalog:product:{$slug}", function () use ($request, $slug) {
            $product = $this->catalog->findBySlug($slug);
            if (! $product) {
                return null;
            }
            $data = (new ProductResource($product))->toArray($request);
            $data['description'] = $product->description;
            return $data;
        });
        if (! $data) {
            return response()->json(['message' => 'Product not found.'], 404);
        }
        return response()->json(['data' => $data]);
    }

    public function offers(string $slug): JsonResponse
    {
        $product = $this->catalog->findBySlug($slug);
        if (! $product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }
        return response()->json([
            'product_slug' => $slug,
            'offers' => OfferResource::collection($this->offers->forProduct($product)),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $q = (string) $request->query('q', '');
        return response()->json([
            'query' => $q,
            'results' => ProductResource::collection($this->search->search($q)),
        ]);
    }
}
