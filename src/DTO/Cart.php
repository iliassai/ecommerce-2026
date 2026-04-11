<?php

namespace App\DTO;

class Cart
{
    public readonly string $id;
    public readonly \DateTimeImmutable $createdAt;

    /** @var CartItem[] */
    public array $cartItems = [];

    public function __construct(string $id)
    {
        $this->id = $id;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function total(): float
    {
        return array_reduce(
            $this->cartItems,
            fn(float $carry, CartItem $item) => $carry + ($item->price * $item->quantity),
            0.0
        );
    }
}
