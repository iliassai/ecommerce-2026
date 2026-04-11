<?php

namespace App\Cart;

use App\DTO\Cart;
use App\DTO\CartItem;

class CartHandler
{
    public function handle(CartItem $item, Cart $cart, CartInterface $strategy): Cart
    {
        return $strategy->add($item, $cart);
    }
}
