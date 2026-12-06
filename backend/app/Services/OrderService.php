<?php
namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Order history. Every query starts from the user, so it is not
 * possible to fetch an order that belongs to someone else here.
 */
class OrderService
{
    public function forUser(User $user): Collection
    {
        return $user->orders()
            ->with(['items.offer.product', 'items.digitalKey'])
            ->orderByDesc('id')
            ->get();
    }

    public function findForUser(User $user, int $id): ?Order
    {
        return $user->orders()
            ->with(['items.offer.product', 'items.digitalKey'])
            ->find($id);
    }
}
