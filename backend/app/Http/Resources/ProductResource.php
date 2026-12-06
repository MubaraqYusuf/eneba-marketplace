<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The one product shape used by every endpoint that returns a product.
 * Cards, rails, search results and the store all get the same fields.
 */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $cheapest = $this->offers->sortBy(fn ($offer) => (float) $offer->price)->first();
        $discount = null;
        if ($cheapest && (float) $this->base_price > 0) {
            $pct = (int) round((1 - ((float) $cheapest->price / (float) $this->base_price)) * 100);
            $discount = $pct > 0 ? $pct : null;
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'genre' => $this->genre,
            'release_date' => $this->release_date?->toDateString(),
            'base_price' => (float) $this->base_price,
            'sales_count' => (int) $this->sales_count,
            'cover_image_url' => $this->cover_image_url,
            'platforms' => $this->platforms->pluck('platform')->values()->all(),
            'from_price' => $cheapest ? (float) $cheapest->price : null,
            'discount_percent' => $discount,
            'regions' => $this->offers->pluck('region')->unique()->values()->all(),
        ];
    }
}
