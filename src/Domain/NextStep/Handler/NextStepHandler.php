<?php

declare(strict_types=1);

namespace App\Domain\NextStep\Handler;

use App\Domain\Common\Dto\ResultStatus;
use App\Domain\NextStep\Dto\NextStepResultDto;
use App\Domain\NextStep\Message\RequestNextStepMessage;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Repository\Checkout\CheckoutRepository;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\NextStep\NextStepCheckoutContentRepository;
use App\Repository\NextStep\NextStepCheckoutRepository;
use App\Service\NextStep\Dto\NextStepDto;
use App\Service\NextStep\NextStepChargeContentService;
use App\Service\NextStep\NextStepChargeService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class NextStepHandler
{
    public function __construct(
        private NextStepChargeContentService $nextStepChargeContentService,
        private CheckoutChargeRepository $chargeRepository,
        private NextStepCheckoutRepository $nextStepCheckoutRepository,
        private NextStepChargeService $nextStepChargeService,
        private NextStepCheckoutContentRepository $nextStepCheckoutContentRepository,
        private CheckoutRepository $checkoutRepository
    ) {
    }

    /**
     * @throws \RedisException
     */
    public function __invoke(RequestNextStepMessage $message): NextStepResultDto
    {
        $contentId = $message->contentId;

        $nextStepChargeDto = $this->nextStepChargeContentService->find($contentId);

        if ($nextStepChargeDto) {
            if (!$nextStepChargeDto->used) {
                return $this->createForUnusedNextStepDto($nextStepChargeDto);
            }

            return $this->getNextStepForCharge($nextStepChargeDto);
        }

        $checkoutId = $this->nextStepCheckoutContentRepository->find($contentId);

        if (!$checkoutId) {
            return NextStepResultDto::create(
                ResultStatus::SYSTEM_ERROR
            );
        }

        /** @var Checkout $checkout */
        $checkout = $this->checkoutRepository->find($checkoutId);

        return $this->getNextStepForCheckout($checkout);
    }

    /**
     * @throws \RedisException
     */
    private function getNextStepForCharge(NextStepDto $nextStepChargeDto): NextStepResultDto
    {
        $chargeId = $nextStepChargeDto->chargeId;

        /** @var CheckoutCharge $charge */
        $charge = $this->chargeRepository->find($chargeId);

        $checkoutContentId = $this->nextStepCheckoutRepository->find($charge->getCheckout()->getId()->toRfc4122());

        if ($checkoutContentId) {
            return $this->getNextStepForCheckout($charge->getCheckout());
        }

        if ($nextStepChargeDto->used) {
            $this->nextStepChargeService->clear($charge);

            return NextStepResultDto::create(
                ResultStatus::OK,
                'GET',
                $charge->getReturnUrl(),
                null,
                $charge->getStatus()->value
            );
        }

        return $this->createForUnusedNextStepDto($nextStepChargeDto);
    }

    /**
     * @throws \RedisException
     */
    private function getNextStepForCheckout(Checkout $checkout): NextStepResultDto
    {
        foreach ($checkout->getCharges() as $charge) {
            $chargeContentId = $this->nextStepChargeService->find($charge);

            if ($chargeContentId) {
                $nextStepChargeDto = $this->nextStepChargeContentService->find($chargeContentId);

                if (!$nextStepChargeDto) {
                    continue;
                }

                if ($nextStepChargeDto->used) {
                    $this->nextStepChargeService->clear($charge);
                    continue;
                }

                return $this->createForUnusedNextStepDto($nextStepChargeDto);
            }
        }

        $this->nextStepCheckoutRepository->clear($checkout->getId()->toRfc4122());

        return NextStepResultDto::create(
            ResultStatus::OK,
            'GET',
            $checkout->getReturnUrl(),
            null,
            $checkout->getStatus()->value
        );
    }

    private function createForUnusedNextStepDto(NextStepDto $nextStepChargeDto): NextStepResultDto
    {
        $this->nextStepChargeContentService->markUsed($nextStepChargeDto);

        $method = $nextStepChargeDto->method;

        return NextStepResultDto::create(
            ResultStatus::OK,
            $method,
            $method === 'GET' ? $nextStepChargeDto->content : null,
            $method === 'POST' ? $nextStepChargeDto->content : null
        );
    }
}
