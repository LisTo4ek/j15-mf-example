<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

final readonly class PaymentRequestDetails
{
    private function __construct(
        public string $paymentIdempotencyId,
        public AmountDetails $amountDetails,
        public string $reference,
        public Payee $payee,
        public string $contextType,
        public string $type,
    ) {
    }

    public static function create(
        string $paymentIdempotencyId,
        float $amount,
        string $currency,
        string $paymentReference,
        string $accountName,
        string $accountNumber,
        string $sortCode,
        string $contextType = 'OTHER',
        string $type = 'DOMESTIC_PAYMENT',
    ): self {
        return new self(
            paymentIdempotencyId: $paymentIdempotencyId,
            amountDetails: AmountDetails::create($amount, $currency),
            reference: $paymentReference,
            payee: Payee::create($accountName, $accountNumber, $sortCode),
            contextType: $contextType,
            type: $type,
        );
    }
}
