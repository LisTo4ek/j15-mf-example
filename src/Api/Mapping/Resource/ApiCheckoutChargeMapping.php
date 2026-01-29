<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\ApiCheckoutCharge;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutItem;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Service\Link\NextStepLinkGeneratorService;
use App\Service\NextStep\NextStepChargeContentService;
use App\Service\NextStep\NextStepChargeService;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final readonly class ApiCheckoutChargeMapping implements AutoMapperConfiguratorInterface
{
    public function __construct(
        private NextStepChargeService $nextStepChargeService,
        private NextStepChargeContentService $nextStepContentService,
        private NextStepLinkGeneratorService $linkGeneratorService,
    ) {
    }

    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromCheckoutCharge($config);
    }

    private function fromCheckoutCharge(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(CheckoutCharge::class, ApiCheckoutCharge::class)
            ->forMember(
                'checkoutId',
                static fn (CheckoutCharge $charge) => $charge->getCheckout()->getId()
            )
            ->forMember(
                'paymentId',
                static fn (CheckoutCharge $charge) => $charge->getCheckoutPayment()->getId()
            )
            ->forMember(
                'itemIds',
                static fn (CheckoutCharge $charge) => \array_map(
                    static fn (CheckoutItem $item) => $item->getId(),
                    $charge->getItems()->toArray()
                )
            )
            ->forMember(
                'paymentOption',
                static fn (CheckoutCharge $charge): PaymentOption => $charge->getPaymentOption()
            )
            ->forMember(
                'amount',
                static fn (CheckoutCharge $charge): int => ApiMoneyMapper::toApiMoney($charge->getAmount())
            )
            ->forMember(
                'capturedAmount',
                static fn (CheckoutCharge $charge): int => ApiMoneyMapper::toApiMoney(
                    $charge->getCapturedAmount() ?? 0.0
                )
            )
            ->forMember(
                'currency',
                static fn (CheckoutCharge $charge): Currency => $charge->getCurrency()
            )
            ->forMember(
                'confirmUrl',
                function (CheckoutCharge $charge): ?string {
                    if (!$charge->getStatus()->isPending()) {
                        return null;
                    }

                    $confirmRequestId = $this->nextStepChargeService->find($charge);
                    if (!$confirmRequestId) {
                        return null;
                    }

                    $nextStepDto = $this->nextStepContentService->find($confirmRequestId);
                    if (!$nextStepDto) {
                        return null;
                    }

                    return $this->linkGeneratorService->generate($confirmRequestId);
                }
            );
    }
}
