<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);

// Homepage blocks, one endpoint per block, plus one aggregated
// endpoint that returns all five blocks and the facets in one go.
// The home page uses the aggregated one; the single block
// endpoints stay for anything else that calls them.
Route::get('/home', [HomeController::class, 'index']);
Route::get('/home/hero', [HomeController::class, 'hero']);
Route::get('/home/best-sellers', [HomeController::class, 'bestSellers']);
Route::get('/home/deals', [HomeController::class, 'deals']);
Route::get('/home/trending', [HomeController::class, 'trending']);
Route::get('/home/new-releases', [HomeController::class, 'newReleases']);

// Catalogue, product page, search
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);
Route::get('/products/{slug}/offers', [ProductController::class, 'offers']);
Route::get('/search', [ProductController::class, 'search']);

// Auth
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Signed in only
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
});
