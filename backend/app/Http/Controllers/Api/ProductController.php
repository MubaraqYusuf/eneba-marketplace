<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\OfferResource;
use App\Http\Resources\ProductResource;
use App\Services\CatalogService;
use App\Services\OfferService;
use App\Services\SearchService;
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
        $result = $this->catalog->listProducts($request->validated());
        return response()->json([
            'data' => ProductResource::collection($result['items']),
            'meta' => $result['meta'],
            'facets' => $result['facets'],
        ]);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $product = $this->catalog->findBySlug($slug);
        if (! $product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }
        $data = (new ProductResource($product))->toArray($request);
        $data['description'] = $product->description;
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
