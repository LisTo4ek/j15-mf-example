<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Request;

use App\Provider\Yapily\Resource\InstitutionIdentifiers;
use App\Provider\Yapily\Resource\PaymentRequestDetails;
use App\Provider\Yapily\Resource\UserSettings;
use App\Provider\Yapily\Response\YapilyHostedPaymentResponse;

final class YapilyHostedPaymentRequest extends YapilyRequest
{
    private function __construct(
        public readonly PaymentRequestDetails $paymentRequestDetails,
        public readonly string $redirectUrl,
        public readonly UserSettings $userSettings,
        public readonly InstitutionIdentifiers $institutionIdentifiers,
        public readonly string $applicationUserId,
        public readonly ?string $institutionId,
        string $applicationSecret,
    ) {
        parent::__construct($applicationUserId, $applicationSecret);
    }

    public static function create(
        string $paymentIdempotencyId,
        string $paymentReference,
        float $amount,
        string $currency,
        string $redirectUrl,
        string $accountName,
        string $accountSortCode,
        string $accountNumber,
        string $applicationUserId,
        string $applicationSecret,
        ?string $institutionId = null,
    ): self {
        return new self(
            paymentRequestDetails: PaymentRequestDetails::create(
                paymentIdempotencyId: $paymentIdempotencyId,
                amount: $amount,
                currency: $currency,
                paymentReference: $paymentReference,
                accountName: $accountName,
                accountNumber: $accountNumber,
                sortCode: $accountSortCode,
            ),
            redirectUrl: $redirectUrl,
            userSettings: UserSettings::create(),
            institutionIdentifiers: InstitutionIdentifiers::create(),
            applicationUserId: $applicationUserId,
            institutionId: $institutionId,
            applicationSecret: $applicationSecret,
        );
    }

    public function getMethod(): string
    {
        return self::METHOD_POST;
    }

    public function getUri(): string
    {
        return '/hosted/payment-requests';
    }

    public function getTarget(): int
    {
        return self::TARGET_BODY;
    }

    public function getResponseClassName(): string
    {
        return YapilyHostedPaymentResponse::class;
    }
}
