<?php

namespace App\Cart;

use App\DTO\Cart;
use App\DTO\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    public function __construct(private readonly RequestStack $requestStack) {}

    public function add(CartItem $item, Cart $cart): Cart
    {
        $session = $this->requestStack->getSession();

        foreach ($cart->cartItems as $existing) {
            if ($existing->product->getId() === $item->product->getId()) {
                $existing->quantity += $item->quantity;
                $session->set($cart->id, $cart);
                return $cart;
            }
        }

        $cart->cartItems[] = $item;
        $session->set($cart->id, $cart);

        return $cart;
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        $session = $this->requestStack->getSession();

        $cart->cartItems = array_values(array_filter(
            $cart->cartItems,
            fn(CartItem $existing) => $existing->product->getId() !== $item->product->getId()
        ));

        $session->set($cart->id, $cart);

        return $cart;
    }

    public function getCart(string $identifier): Cart
    {
        $session = $this->requestStack->getSession();

        return $session->get($identifier, new Cart($identifier));
    }

    public function clearCart(string $identifier): void
    {
        $this->requestStack->getSession()->remove($identifier);
    }
}
