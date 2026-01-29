<?php

declare(strict_types=1);

namespace App\Provider\Common\Request\Resource;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * TODO: remove this class.
 *
 * @deprecated
 */
abstract class PaymentCard
{
    protected function __construct(
        #[Assert\NotBlank]
        protected readonly ?string $firstName,
        #[Assert\NotBlank]
        protected readonly ?string $lastName,
        #[Assert\NotBlank]
        protected readonly string $number,
        #[Assert\NotBlank]
        protected readonly string $expiryMonth,
        #[Assert\NotBlank]
        protected readonly string $expiryYear,
        #[Assert\NotBlank]
        protected readonly string $cvv
    ) {
    }
}
