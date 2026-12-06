<?php
namespace Tests\Feature;

use App\Models\Offer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_read_another_user_order(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $offer = Offer::factory()->withKeys(2)->create();

        Sanctum::actingAs($owner);
        $checkout = $this->postJson('/api/checkout', [
            'offer_ids' => [$offer->id],
            'card_number' => '4242424242424242',
        ]);
        $checkout->assertCreated();
        $orderId = $checkout->json('order.id');

        // Owner can read it and sees the key.
        $own = $this->getJson('/api/orders/' . $orderId);
        $own->assertOk();
        $this->assertNotEmpty($own->json('order.items.0.key'));

        // Stranger gets a 404, the order is not visible to them at all.
        Sanctum::actingAs($stranger);
        $this->getJson('/api/orders/' . $orderId)->assertNotFound();
        $list = $this->getJson('/api/orders');
        $list->assertOk();
        $this->assertCount(0, $list->json('orders'));
    }

    public function test_orders_list_is_blocked_when_logged_out(): void
    {
        $this->getJson('/api/orders')->assertUnauthorized();
    }

    public function test_register_login_and_me_flow(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'Test Buyer',
            'email' => 'buyer@example.com',
            'password' => 'password123',
        ])->assertCreated()->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);

        $login = $this->postJson('/api/auth/login', [
            'email' => 'buyer@example.com',
            'password' => 'password123',
        ]);
        $login->assertOk();
        $token = $login->json('token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'buyer@example.com');

        $this->postJson('/api/auth/login', [
            'email' => 'buyer@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(422);
    }
}
