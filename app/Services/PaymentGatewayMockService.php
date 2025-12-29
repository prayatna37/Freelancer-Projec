<?php

namespace App\Services;

class PaymentGatewayMockService
{
    /**
     * Simulate charging a client's external payment method.
     * In a real system, this would interact with Stripe/PayPal.
     *
     * @param mixed $user The user to charge
     * @param float $amount The amount to charge
     * @return bool
     */
    public function charge($user, float $amount): bool
    {
        // For MVP, we assume all charges succeed.
        // In reality, we would try-catch API exceptions.
        return true;
    }

    /**
     * Simulate refunding a transaction.
     */
    public function refund($user, float $amount): bool
    {
        return true;
    }
}
