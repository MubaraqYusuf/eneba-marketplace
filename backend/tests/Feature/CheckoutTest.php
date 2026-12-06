<?php
namespace Tests\Feature;

use App\Models\DigitalKey;
use App\Models\Offer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_success_returns_a_key_and_stock_drops_by_one(): void
    {
        $user = User::factory()->create();
        $offer = Offer::factory()->withKeys(5)->create(['price' => 20]);
        Sanctum::actingAs($user);

        $before = DigitalKey::where('offer_id', $offer->id)->where('status', 'available')->count();
        $response = $this->postJson('/api/checkout', [
            'offer_ids' => [$offer->id],
            'card_number' => '4242424242424242',
        ]);

        $response->assertCreated();
        $key = $response->json('keys.0.key');
        $this->assertNotEmpty($key);
        $after = DigitalKey::where('offer_id', $offer->id)->where('status', 'available')->count();
        $this->assertEquals($before - 1, $after);
        $this->assertEquals('sold', DigitalKey::where('key_value', $key)->first()->status);
        $this->assertEquals(1, Order::count());
    }

    public function test_failed_payment_allocates_no_key_and_creates_no_order(): void
    {
        $user = User::factory()->create();
        $offer = Offer::factory()->withKeys(3)->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/checkout', [
            'offer_ids' => [$offer->id],
            'card_number' => '4242424242420002',
        ]);

        $response->assertStatus(422);
        $this->assertEquals(0, Order::count());
        $this->assertEquals(3, DigitalKey::where('offer_id', $offer->id)->where('status', 'available')->count());
        $this->assertEquals(0, DigitalKey::where('status', 'sold')->count());
    }

    public function test_last_key_can_only_be_sold_once_two_buyers(): void
    {
        $buyerOne = User::factory()->create();
        $buyerTwo = User::factory()->create();
        $offer = Offer::factory()->withKeys(1)->create();

        Sanctum::actingAs($buyerOne);
        $first = $this->postJson('/api/checkout', [
            'offer_ids' => [$offer->id],
            'card_number' => '4242424242424242',
        ]);
        $first->assertCreated();
        $onlyKey = $first->json('keys.0.key');

        Sanctum::actingAs($buyerTwo);
        $second = $this->postJson('/api/checkout', [
            'offer_ids' => [$offer->id],
            'card_number' => '4242424242424242',
        ]);
        $second->assertStatus(422);

        $this->assertEquals(1, DigitalKey::where('status', 'sold')->count());
        $this->assertEquals($onlyKey, DigitalKey::where('status', 'sold')->first()->key_value);
        $this->assertEquals(1, Order::count());
    }

    public function test_checkout_is_blocked_when_logged_out(): void
    {
        $offer = Offer::factory()->withKeys(2)->create();
        $this->postJson('/api/checkout', [
            'offer_ids' => [$offer->id],
            'card_number' => '4242424242424242',
        ])->assertUnauthorized();
        $this->assertEquals(0, Order::count());
    }
}
