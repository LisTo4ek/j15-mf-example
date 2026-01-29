<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Request;

use Symfony\Component\Validator\Constraints as Assert;

class FetchPaymentRequest extends NetBanxRequest
{
    private function __construct(
        #[Assert\NotBlank]
        protected readonly string $transactionReference,
        protected readonly ?string $customerId,
        #[Assert\NotBlank]
        protected readonly string $startYear,
        #[Assert\NotBlank]
        protected readonly string $startMonth,
        #[Assert\NotBlank]
        protected readonly string $startDay,
        #[Assert\NotBlank]
        protected readonly string $endYear,
        #[Assert\NotBlank]
        protected readonly string $endMonth,
        #[Assert\NotBlank]
        protected readonly string $endDay,
    ) {
    }

    public static function create(
        string $transactionReference,
        ?string $customerId,
        string $startYear,
        string $startMonth,
        string $startDay,
        string $endYear,
        string $endMonth,
        string $endDay
    ): self {
        return new self(
            $transactionReference,
            $customerId,
            $startYear,
            $startMonth,
            $startDay,
            $endYear,
            $endMonth,
            $endDay
        );
    }
}
