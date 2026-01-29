<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Command;

final class PaymentIntentCreateCommand
{
    private function __construct(
        public readonly string $transactionId,
        public readonly float $amount,
        public readonly string $currency,
        public ?string $paymentMethod,
        public readonly ?string $source,
        public readonly bool $confirm,
        public readonly string $returnUrl,
        public readonly bool $offSession,
        public readonly bool $request3DS,
        public readonly ?string $ip,
        public readonly ?string $userAgent,
        public readonly ?PaymentMethodCreateCommand $paymentMethodCreateCommand,
        public readonly ?string $descriptorSuffix,
    ) {
    }

    public static function create(
        string $transactionId,
        float $amount,
        string $currency,
        ?string $paymentMethod,
        ?string $source = null,
        bool $confirm = false,
        string $returnUrl = '',
        bool $offSession = false,
        bool $request3DS = false,
        ?string $ip = null,
        ?string $userAgent = null,
        ?PaymentMethodCreateCommand $paymentMethodCreateCommand = null,
        ?string $descriptorSuffix = null,
    ): self {
        return new self(
            $transactionId,
            $amount,
            $currency,
            $paymentMethod,
            $source,
            $confirm,
            $returnUrl,
            $offSession,
            $request3DS,
            $ip,
            $userAgent,
            $paymentMethodCreateCommand,
            $descriptorSuffix
        );
    }

    public function withPaymentMethod(?string $paymentMethod): self
    {
        $new = clone $this;
        $new->paymentMethod = $paymentMethod;

        return $new;
    }
}
