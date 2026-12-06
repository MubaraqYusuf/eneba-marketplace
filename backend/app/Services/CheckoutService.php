<?php
namespace App\Services;

use App\Models\DigitalKey;
use App\Models\Offer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Checkout logic. The important part: payment check, order creation
 * and key allocation happen in one database transaction, and each
 * key row is locked while it is picked, so the same key can never
 * be sold twice.
 */
class CheckoutService
{
    /**
     * @param  array<int>  $offerIds  one entry per cart line, repeats mean quantity
     * @return array{order: Order, keys: array<int, array{product: string, key: string}>}
     *
     * @throws \RuntimeException with a plain message the API can return
     */
    public function checkout(User $user, array $offerIds, string $cardNumber): array
    {
        // Simulated payment. A card number ending in 0002 is the test failure card.
        if (Str::endsWith($cardNumber, '0002')) {
            throw new \RuntimeException('Payment declined by the test gateway. No order was created.');
        }

        return DB::transaction(function () use ($user, $offerIds) {
            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'paid',
                'total' => 0,
                'payment_ref' => 'sim_' . Str::lower(Str::random(12)),
            ]);

            $total = 0;
            $keys = [];

            foreach ($offerIds as $offerId) {
                $offer = Offer::with('product')->find($offerId);
                if (! $offer) {
                    throw new \RuntimeException('One item in your cart is no longer available.');
                }

                // Lock one available key row with SELECT FOR UPDATE.
                // A second checkout that tries the same row waits, then
                // rechecks the status after the lock clears, so the key
                // can never be handed out twice.
                $key = DigitalKey::where('offer_id', $offer->id)
                    ->where('status', 'available')
                    ->lockForUpdate()
                    ->orderBy('id')
                    ->first();

                if (! $key) {
                    throw new \RuntimeException('Out of stock: ' . $offer->product->title);
                }

                $item = OrderItem::create([
                    'order_id' => $order->id,
                    'offer_id' => $offer->id,
                    'price_paid' => $offer->price,
                    'digital_key_id' => $key->id,
                ]);

                $key->update([
                    'status' => 'sold',
                    'order_item_id' => $item->id,
                    'sold_at' => now(),
                ]);

                $offer->decrement('stock_count');
                $offer->product->increment('sales_count');
                $total += (float) $offer->price;
                $keys[] = [
                    'product' => $offer->product->title,
                    'key' => $key->key_value,
                ];
            }

            $order->update(['total' => $total]);

            return ['order' => $order->fresh('items'), 'keys' => $keys];
        });
    }
}
