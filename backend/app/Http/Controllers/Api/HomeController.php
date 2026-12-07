<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\CatalogService;
use App\Services\HomeBlockService;
use Illuminate\Http\JsonResponse;

/**
 * Homepage blocks, one endpoint per block, plus one aggregated
 * endpoint that returns all five blocks and the filter facets in a
 * single response. The home page used to fire six requests (five
 * blocks plus a facets read) and each one paid the full cost of a
 * database connection to Neon, so the page took up to 30 seconds
 * to fill in. One request means one connection and one wait.
 * The single block endpoints stay as they are, nothing that calls
 * them breaks.
 */
class HomeController extends Controller
{
    public function __construct(
        private HomeBlockService $blocks,
        private CatalogService $catalog,
    ) {}

    private function respond(string $key): JsonResponse
    {
        $result = $this->blocks->block($key);
        return response()->json([
            'block' => $result['block'],
            'products' => ProductResource::collection($result['products']),
        ]);
    }

    public function hero(): JsonResponse { return $this->respond('hero'); }
    public function bestSellers(): JsonResponse { return $this->respond('best-sellers'); }
    public function deals(): JsonResponse { return $this->respond('deals'); }
    public function trending(): JsonResponse { return $this->respond('trending'); }
    public function newReleases(): JsonResponse { return $this->respond('new-releases'); }

    public function index(): JsonResponse
    {
        $body = [];
        foreach ($this->blocks->all() as $key => $result) {
            $body[$key] = [
                'block' => $result['block'],
                'products' => ProductResource::collection($result['products']),
            ];
        }
        // Facets ride along so the category tiles do not need their
        // own products read, the sixth request the old home page made.
        $body['facets'] = $this->catalog->facets();

        return response()->json($body);
    }
}
