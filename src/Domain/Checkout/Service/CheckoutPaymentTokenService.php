<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service;

use App\Entity\CheckoutPayment;
use App\Repository\CheckoutPayment\CheckoutPaymentRepository;

class CheckoutPaymentTokenService
{
    public function __construct(
        private readonly CheckoutPaymentTokenGenerator $tokenGenerator,
        private readonly CheckoutPaymentRepository $paymentRepository,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function updateToken(CheckoutPayment $payment): void
    {
        if ($payment->getPaymentCard()) {
            $token = $this->tokenGenerator->generate($payment);
            $payment->setToken($token);
        }
    }

    public function findByToken(string $token): ?CheckoutPayment
    {
        return $this->findByLegacyToken($token)
            ?? $this->findByRbaToken($token);
    }

    private function findByLegacyToken(string $token): ?CheckoutPayment
    {
        // This is only for backward compatibility.
        // TODO: remove it in the future. Check with the frontend integration.

        if (!\str_contains($token, '/')) {
            return null;
        }

        [$checkoutId, $paymentId] = \explode('/', $token);
        $payment = $this->paymentRepository->find($paymentId);
        if ($payment?->getCheckout()->getId()->toRfc4122() !== $checkoutId) {
            return null;
        }

        return $payment;
    }

    private function findByRbaToken(string $token): ?CheckoutPayment
    {
        $mutator = $this->paymentRepository->buildMutator()
            ->withToken($token);

        try {
            return $this->paymentRepository->fetchOne($mutator);
        } catch (\Throwable) {
            return null;
        }
    }
}
