<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** One order, with the keys the buyer received. */
class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'total' => (float) $this->total,
            'created_at' => $this->created_at?->toIso8601String(),
            'items' => $this->items->map(fn ($item) => [
                'id' => $item->id,
                'product' => $item->offer?->product?->title,
                'product_slug' => $item->offer?->product?->slug,
                'price_paid' => (float) $item->price_paid,
                'key' => $item->digitalKey?->key_value,
            ])->all(),
        ];
    }
}
