<?php

namespace App\Payments;

use InvalidArgumentException;

class PaymentManager
{
    public function forCurrency(string $currency): string
    {
        return config("shop.payments.by_currency.$currency") ?? config('shop.payments.default');
    }

    public function gateway(string $provider): PaymentGateway
    {
        $class = config("shop.payments.providers.$provider");
        if (! $class || ! is_subclass_of($class, PaymentGateway::class)) {
            throw new InvalidArgumentException("Unknown payment provider [$provider].");
        }

        return app($class);
    }
}
