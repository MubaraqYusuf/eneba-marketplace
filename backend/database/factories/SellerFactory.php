<?php
namespace Database\Factories;

use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Seller> */
class SellerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'rating' => fake()->randomFloat(2, 3.5, 5),
            'sales_count' => fake()->numberBetween(10, 90000),
            'is_verified' => fake()->boolean(70),
        ];
    }
}
