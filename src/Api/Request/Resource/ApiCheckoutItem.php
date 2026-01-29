<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use App\Api\OpenApi\Property\OAItemsType;
use App\Api\Validation as ApiAssert;
use App\Entity\Enum\CheckoutItemType;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\GroupSequence;
use Symfony\Component\Validator\GroupSequenceProviderInterface;

#[Assert\GroupSequenceProvider]
class ApiCheckoutItem implements GroupSequenceProviderInterface
{
    private const GROUP_ITEM = 'ITEM';

    #[Assert\NotBlank]
    #[Assert\Type(type: 'integer')]
    #[Assert\Positive(
        groups: [self::GROUP_ITEM]
    )]
    public ?int $amount = null;

    #[JMS\Type('bool')]
    public bool $amountDiff = false;

    #[Assert\NotBlank]
    #[ApiAssert\ContainsValidEnumValue(enumClass: CheckoutItemType::class)]
    #[OAItemsType]
    public ?string $type = null;

    #[Assert\NotBlank]
    public ?string $description = null;

    public function getGroupSequence(): array|GroupSequence
    {
        $groups = [];

        if (!$this->amountDiff) {
            $groups[] = self::GROUP_ITEM;
        }

        $groups[] = ['ApiCheckoutItem'];

        return $groups;
    }
}
