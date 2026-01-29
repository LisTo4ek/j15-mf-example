<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CustomClientProvider;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;

class CustomClientProviderService
{
    public const STATEMENT_DESCRIPTOR_SUFFIX_MAX_LENGTH = 14;

    private const SUFFIX = [
        'bet' => 'BUDGETELITE',
        'default' => 'Business-Class',
    ];

    public function getProviderSuffix(Checkout $checkout): ?string
    {
        $suffix = match ($checkout->getFlowType()) {
            CheckoutFlowType::BET => self::SUFFIX[CheckoutFlowType::BET->value],
            default => self::SUFFIX['default'],
        };

        return \substr($suffix, 0, self::STATEMENT_DESCRIPTOR_SUFFIX_MAX_LENGTH);
    }
}
