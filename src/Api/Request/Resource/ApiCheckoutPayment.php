<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use App\Api\OpenApi\Property\OAPaymentOption;
use App\Api\Validation as ApiAssert;
use App\Entity\Enum\PaymentOption;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\GroupSequenceProviderInterface;

#[Assert\GroupSequenceProvider]
class ApiCheckoutPayment implements GroupSequenceProviderInterface
{
    private const string CARD_GROUP = 'CARD';
    private const string CARD_TOKEN_GROUP = 'CARD_TOKEN';
    private const string POINTS_GROUP = 'POINTS';
    private const string AFFIRM_GROUP = 'AFFIRM';
    private const string WIRE_GROUP = 'WIRE';
    private const string DISCOUNT_GROUP = 'DISCOUNT';
    private const string VOUCHER_GROUP = 'VOUCHER';
    private const string PROMO_CODE_GROUP = 'PROMO_CODE';
    private const string PAY_BY_BANK_GROUP = 'PAY_BY_BANK';

    #[Assert\NotBlank]
    #[ApiAssert\ContainsValidEnumValue(enumClass: PaymentOption::class)]
    #[OAPaymentOption]
    public ?string $paymentOption = null;

    #[Assert\NotBlank(
        groups: [
            self::CARD_GROUP,
            self::AFFIRM_GROUP,
            self::CARD_TOKEN_GROUP,
            self::WIRE_GROUP,
            self::DISCOUNT_GROUP,
            self::VOUCHER_GROUP,
            self::PROMO_CODE_GROUP,
            self::PAY_BY_BANK_GROUP,
        ]
    )]
    #[Assert\Type(type: 'integer')]
    public ?int $amount = null;

    #[Assert\NotBlank(
        message: 'Card details are required for selected payment option',
        groups: [self::CARD_GROUP]
    )]
    #[Assert\Valid]
    public ?ApiCardDetails $cardDetails = null;

    #[Assert\NotBlank(
        groups: [self::POINTS_GROUP]
    )]
    #[Assert\Valid]
    public ?ApiPointsDetails $pointsDetails = null;

    #[Assert\NotBlank(
        groups: [self::AFFIRM_GROUP]
    )]
    #[Assert\Valid]
    public ?ApiAffirmDetails $affirmDetails = null;

    #[Assert\NotBlank(
        groups: [self::CARD_TOKEN_GROUP]
    )]
    #[Assert\Valid]
    public ?ApiCardTokenDetails $cardTokenDetails = null;

    #[Assert\NotBlank(
        groups: [self::VOUCHER_GROUP]
    )]
    #[Assert\Valid]
    public ?ApiVoucherDetails $voucherDetails = null;

    #[Assert\NotBlank(
        groups: [self::PROMO_CODE_GROUP]
    )]
    #[Assert\Valid]
    public ?ApiPromoCodeDetails $promoCodeDetails = null;

    /**
     * @return array<string>|array<string, array<string>>
     */
    public function getGroupSequence(): array
    {
        $groups = [];
        $groups[] = ['ApiCheckoutPayment'];

        $po = PaymentOption::tryFrom((string) $this->paymentOption);
        if (!$po) {
            return $groups;
        }

        $groups[] = match ($po) {
            PaymentOption::CARD, PaymentOption::CARD_TERMINAL
            => [self::CARD_GROUP, 'ApiCardDetails'],
            PaymentOption::CARD_TOKEN, PaymentOption::CARD_TOKEN_TERMINAL
            => [self::CARD_TOKEN_GROUP, 'ApiCardTokenDetails'],
            PaymentOption::AFFIRM
            => [self::AFFIRM_GROUP, 'ApiAffirmDetails'],
            PaymentOption::POINTS
            => [self::POINTS_GROUP, 'ApiPointsDetails'],
            PaymentOption::WIRE_TRANSFER
            => [self::WIRE_GROUP],
            PaymentOption::VOUCHER
            => [self::VOUCHER_GROUP, 'ApiVoucherDetails'],
            PaymentOption::PROMO_CODE
            => [self::PROMO_CODE_GROUP, 'ApiPromoCodeDetails'],
            PaymentOption::DISCOUNT
            => [self::DISCOUNT_GROUP],
            PaymentOption::PAY_BY_BANK
            => [self::PAY_BY_BANK_GROUP],
        };

        return $groups;
    }
}
