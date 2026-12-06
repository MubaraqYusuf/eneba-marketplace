<?php
namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Seller offers for one product, cheapest first. Stock is counted
 * live from available digital keys, not from a cached counter, so
 * the product page can never show stock that is not really there.
 * The offers.stock_count column is kept in step by checkout and is
 * used as a fast guard, this count is the source of truth here.
 */
class OfferService
{
    public function forProduct(Product $product): Collection
    {
        return $product->offers()
            ->with('seller')
            ->withCount(['digitalKeys as available_keys_count' => fn ($q) => $q->where('status', 'available')])
            ->orderBy('price')
            ->get();
    }
}
