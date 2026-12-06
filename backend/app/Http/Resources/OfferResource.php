<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** One offer row on the product page. Stock is the live count of available keys. */
class OfferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'price' => (float) $this->price,
            'region' => $this->region,
            'delivery_type' => $this->delivery_type,
            'stock' => (int) ($this->available_keys_count ?? 0),
            'seller' => [
                'name' => $this->seller->name,
                'rating' => (float) $this->seller->rating,
                'sales_count' => (int) $this->seller->sales_count,
                'is_verified' => (bool) $this->seller->is_verified,
            ],
        ];
    }
}
