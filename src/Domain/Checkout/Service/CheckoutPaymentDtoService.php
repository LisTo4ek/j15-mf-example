<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service;

use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Helper\CardHelper;
use App\Domain\Helper\Money;
use App\Domain\Service\Crypto\CardCryptService;
use App\Repository\Points\PointsRepository;

class CheckoutPaymentDtoService
{
    public function __construct(
        private readonly CardCryptService $cryptoService,
        private readonly PointsRepository $pointsRepository,
        private readonly CheckoutPaymentTokenService $tokenService,
    ) {
    }

    /**
     * @param array<CheckoutPaymentDto> $payments
     *
     * @return array<CheckoutPaymentDto>
     */
    public function preparePayments(array $payments): array
    {
        return \array_map(function (CheckoutPaymentDto $dto): CheckoutPaymentDto {
            return $this->prepareForCard($dto)
                ?? $this->prepareForCardToken($dto)
                ?? $this->prepareForPoints($dto)
                ?? $this->prepareForVoucher($dto)
                ?? $this->prepareForPromoCode($dto)
                ?? $dto;
        }, $payments);
    }

    private function prepareForCard(CheckoutPaymentDto $dto): ?CheckoutPaymentDto
    {
        if ($dto->paymentOption->anyCardDetails()) {
            if ($dto->cardDetails) {
                $cardBrand = CardHelper::recognizeBrand($dto->cardDetails->cardNumber);
                $last4Digits = CardHelper::getLast4Number($dto->cardDetails->cardNumber);
                $encryptedCardDetails = $this->cryptoService->encryptCardData($dto->cardDetails)
                    ->withCardBrand($cardBrand)
                    ->withLast4Digits($last4Digits);

                return $dto->withCardDetails($encryptedCardDetails);
            }
        }

        return null;
    }

    private function prepareForCardToken(CheckoutPaymentDto $dto): ?CheckoutPaymentDto
    {
        if ($dto->paymentOption->anyCardTokenDetails()) {
            if ($dto->cardTokenDetails) {
                $createdFrom = $this->tokenService->findByToken($dto->cardTokenDetails->token);
                if ($createdFrom) {
                    $createdFrom->getPaymentCard()?->setCvvHash(
                        $this->cryptoService->encryptCvv(
                            $dto->cardTokenDetails->cvv,
                            $createdFrom->getPaymentCard()->getCryptoProvider()
                        )
                    );

                    return $dto->withCreatedFrom($createdFrom);
                }
            }
        }

        return null;
    }

    private function prepareForPoints(CheckoutPaymentDto $dto): ?CheckoutPaymentDto
    {
        if ($dto->paymentOption->isPoints()) {
            if ($dto->pointsDetails) {
                $points = $this->pointsRepository->findActive($dto->pointsDetails->type);
                if ($points) {
                    return $dto->withAmount(
                        Money::multiply($dto->pointsDetails->quantity, $points->getRate())
                    );
                }
            }
        }

        return null;
    }

    private function prepareForVoucher(CheckoutPaymentDto $dto): ?CheckoutPaymentDto
    {
        if ($dto->paymentOption->isVoucher()) {
            if ($dto->voucherDetails) {
                return $dto->withVoucherDetails($dto->voucherDetails);
            }
        }

        return null;
    }

    private function prepareForPromoCode(CheckoutPaymentDto $dto): ?CheckoutPaymentDto
    {
        if ($dto->paymentOption->isPromoCode()) {
            if ($dto->promoCodeDetails) {
                return $dto->withPromoCodeDetails($dto->promoCodeDetails);
            }
        }

        return null;
    }
}
