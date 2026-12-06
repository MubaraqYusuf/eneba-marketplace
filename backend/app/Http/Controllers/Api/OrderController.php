<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Thin: queries are scoped to the user inside OrderService. */
class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'orders' => OrderResource::collection($this->orders->forUser($request->user())),
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $order = $this->orders->findForUser($request->user(), $id);
        if (! $order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }
        return response()->json(['order' => new OrderResource($order)]);
    }
}
