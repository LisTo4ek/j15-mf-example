<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsServiceInterface;
use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;
use App\Security\Entity\Role;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

final readonly class CardTokenTerminalPaymentOptionStrategy implements CheckoutPaymentOptionsServiceInterface
{
    public function __construct(
        private AuthorizationCheckerInterface $securityChecker,
    ) {
    }

    public function getPaymentOption(): PaymentOption
    {
        return PaymentOption::CARD_TOKEN_TERMINAL;
    }

    public function available(Checkout $checkout): bool
    {
        return $this->securityChecker->isGranted(Role::ROLE_ADMIN_CHECKOUT_CREATE);
    }
}
