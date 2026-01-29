<?php

declare(strict_types=1);

namespace App\Domain\Charge\Enum;

use App\Domain\Common\Enum\SortFieldsEnumInterface;

enum ChargeListSortByEnum: string implements SortFieldsEnumInterface
{
    case ID = 'id';
    case CREATED_AT = 'created_at';
    case CHARGE_ID = 'charge_id';
    case STATUS = 'status';
    case AMOUNT = 'amount';
    case TYPE = 'type';
    case PROVIDER = 'provider';
    case PROVIDER_REF_ID = 'provider_ref_id';
    case MERCHANT_ID = 'merchant_id';
    case TRIP_ID = 'trip_id';

    /**
     * @return array<string>
     */
    public static function getValues(): array
    {
        return \array_map(static fn (self $status) => $status->value, self::cases());
    }
}
