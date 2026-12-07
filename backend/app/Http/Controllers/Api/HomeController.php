<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\CatalogService;
use App\Services\HomeBlockService;
use App\Support\PublicCache;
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
        // Cached: the blocks are seeded demo data and never change
        // through the app, so the second read costs no queries.
        $body = PublicCache::remember("home:block:{$key}", function () use ($key) {
            $result = $this->blocks->block($key);
            return [
                'block' => $result['block'],
                'products' => ProductResource::collection($result['products'])->toArray(request()),
            ];
        });
        return response()->json($body);
    }

    public function hero(): JsonResponse { return $this->respond('hero'); }
    public function bestSellers(): JsonResponse { return $this->respond('best-sellers'); }
    public function deals(): JsonResponse { return $this->respond('deals'); }
    public function trending(): JsonResponse { return $this->respond('trending'); }
    public function newReleases(): JsonResponse { return $this->respond('new-releases'); }

    public function index(): JsonResponse
    {
        // One cached entry for the whole home page: five blocks plus
        // facets. The single block entries are separate keys, so the
        // aggregated and single endpoints can never disagree.
        $body = PublicCache::remember('home:all', function () {
            $body = [];
            foreach ($this->blocks->all() as $key => $result) {
                $body[$key] = [
                    'block' => $result['block'],
                    'products' => ProductResource::collection($result['products'])->toArray(request()),
                ];
            }
            // Facets ride along so the category tiles do not need their
            // own products read, the sixth request the old home page made.
            $body['facets'] = $this->catalog->facets();

            return $body;
        });

        return response()->json($body);
    }
}
