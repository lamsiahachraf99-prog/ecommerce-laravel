<?php

namespace App\Policies;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;

class CartItemPolicy
{
    public function update(User $user, CartItem $item): bool
    {
        return $this->owns($user, $item);
    }

    public function delete(User $user, CartItem $item): bool
    {
        return $this->owns($user, $item);
    }

    private function owns(User $user, CartItem $item): bool
    {
        return Cart::whereKey($item->cart_id)->where('user_id', $user->id)->exists();
    }
}
