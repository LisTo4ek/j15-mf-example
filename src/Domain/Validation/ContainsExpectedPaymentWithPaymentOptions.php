<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\Enum\PaymentOption;
use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsExpectedPaymentWithPaymentOptions extends Constraint
{
    public const WRONG_PAYMENT_OPTIONS_ERROR = '98854b00-2d18-4349-89d7-99db13dfe37c';

    public string $message = 'Invalid expected payment option for payments.';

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
