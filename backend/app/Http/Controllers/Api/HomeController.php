<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\HomeBlockService;
use Illuminate\Http\JsonResponse;

/**
 * One method per homepage block, one endpoint per block.
 * Thin on purpose: call the service, shape with the resource, return.
 */
class HomeController extends Controller
{
    public function __construct(private HomeBlockService $blocks) {}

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
}
