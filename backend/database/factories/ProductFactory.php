<?php
namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);
        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 999999),
            'description' => fake()->sentence(12),
            'genre' => fake()->randomElement(['RPG', 'Shooter', 'Strategy', 'Simulation']),
            'release_date' => fake()->date(),
            'base_price' => fake()->randomFloat(2, 9, 70),
            'sales_count' => fake()->numberBetween(0, 5000),
            'cover_label' => 'XX',
            'cover_gradient' => '#351183',
            'cover_image_url' => null,
            'is_active' => true,
        ];
    }
}
