<?php
namespace Database\Factories;

use App\Models\DigitalKey;
use App\Models\Offer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<DigitalKey> */
class DigitalKeyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'offer_id' => Offer::factory(),
            'key_value' => 'KEY-' . Str::upper(Str::random(16)),
            'status' => 'available',
        ];
    }
}
