<?php

namespace App\DTO;

use App\Entity\Product;

class CartItem
{
    public function __construct(
        public readonly Product $product,
        public int $quantity,
        public readonly float $price,
    ) {}
}
