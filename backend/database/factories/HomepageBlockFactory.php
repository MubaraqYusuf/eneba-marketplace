<?php
namespace Database\Factories;

use App\Models\HomepageBlock;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<HomepageBlock> */
class HomepageBlockFactory extends Factory
{
    public function definition(): array
    {
        $key = Str::slug(fake()->unique()->words(2, true));
        return [
            'block_key' => $key,
            'title' => Str::title(str_replace('-', ' ', $key)),
            'config' => ['limit' => 10],
            'position' => fake()->numberBetween(1, 20),
            'is_enabled' => true,
        ];
    }
}
