<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;

/** Thin: the whole purchase runs inside CheckoutService. */
class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $checkout) {}

    public function store(CheckoutRequest $request): JsonResponse
    {
        try {
            $result = $this->checkout->checkout(
                $request->user(),
                $request->validated('offer_ids'),
                $request->cardDigits(),
            );
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
        return response()->json([
            'order' => [
                'id' => $result['order']->id,
                'total' => (float) $result['order']->total,
                'status' => $result['order']->status,
            ],
            'keys' => $result['keys'],
        ], 201);
    }
}
