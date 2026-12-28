<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    public function __construct(private RequestStack $stack) {}

    // Add an item to the cart (type: 'cursus' or 'lesson')
    public function add(string $type, int $id, int $price): void
    {
        $session = $this->stack->getSession();
        $cart = $session->get('cart', []);
        $key = $type . '_' . $id;
        $cart[$key] = ['type' => $type, 'id' => $id, 'price' => $price];
        $session->set('cart', $cart);
    }

    // Remove an item from the cart
    public function remove(string $key): void
    {
        $session = $this->stack->getSession();
        $cart = $session->get('cart', []);
        unset($cart[$key]);
        $session->set('cart', $cart);
    }

    // Get all cart items
    public function getItems(): array
    {
        return $this->stack->getSession()->get('cart', []);
    }

    // Get total amount in cents
    public function getTotal(): int
    {
        return array_sum(array_column($this->getItems(), 'price'));
    }

    // Clear the cart
    public function clear(): void
    {
        $this->stack->getSession()->remove('cart');
    }
}