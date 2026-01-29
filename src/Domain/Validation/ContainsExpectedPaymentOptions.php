<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Enum\PaymentOption;
use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsExpectedPaymentOptions extends Constraint
{
    public const WRONG_PAYMENT_OPTIONS_ERROR = '10501666-24b9-4b60-82bb-e289bc95831f';

    public string $message = 'Invalid expected payment option for the payment.';

    /**
     * @param array<PaymentOption> $expectedPaymentOptions
     */
    public function __construct(
        public array $expectedPaymentOptions,
        $options = null,
        ?array $groups = null,
        $payload = null
    ) {
        parent::__construct($options, $groups, $payload);
    }
}
