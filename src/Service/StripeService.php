<?php

namespace App\Service;

use Stripe\PaymentIntent;
use Stripe\Stripe;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class StripeService
{
    public function __construct(
        #[Autowire('%env(STRIPE_SECRET_KEY)%')]
        private string $secretKey
    ) {}

    // Create a Stripe PaymentIntent (amount in cents)
    public function createPaymentIntent(int $amount, string $currency = 'eur'): PaymentIntent
    {
        Stripe::setApiKey($this->secretKey);

        return PaymentIntent::create([
            'amount' => $amount,
            'currency' => $currency,
            'automatic_payment_methods' => ['enabled' => true],
        ]);
    }
}