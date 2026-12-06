<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
class HealthController extends Controller
{
    // Thin controller. It only reports status, no business logic lives here.
    public function __invoke(): JsonResponse
    {
        $dbOk = true;
        try { DB::connection()->getPdo(); } catch (\Throwable $e) { $dbOk = false; }
        return response()->json([
            'status' => $dbOk ? 'ok' : 'degraded',
            'service' => 'eneba-marketplace-api',
            'database' => $dbOk ? 'connected' : 'unreachable',
            'time' => now()->toIso8601String(),
        ], $dbOk ? 200 : 503);
    }
}
