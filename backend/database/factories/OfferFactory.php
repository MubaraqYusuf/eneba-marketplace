<?php
namespace Database\Factories;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Offer> */
class OfferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'seller_id' => Seller::factory(),
            'price' => fake()->randomFloat(2, 5, 70),
            'region' => fake()->randomElement(['Global', 'Europe']),
            'stock_count' => 0,
            'delivery_type' => 'instant',
        ];
    }

    /** Offer with a set number of available keys, stock kept in step. */
    public function withKeys(int $count): static
    {
        return $this->state(fn () => ['stock_count' => $count])
            ->afterCreating(function (Offer $offer) use ($count) {
                for ($i = 1; $i <= $count; $i++) {
                    \App\Models\DigitalKey::create([
                        'offer_id' => $offer->id,
                        'key_value' => 'TEST-' . $offer->id . '-' . $i . '-' . Str::random(6),
                        'status' => 'available',
                    ]);
                }
            });
    }
}
