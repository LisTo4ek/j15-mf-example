<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum CheckoutChargeStatus: string
{
    case CREATED = 'CREATED';
    case CANCELED = 'CANCELED';
    case PENDING = 'PENDING';
    case AUTHORIZED = 'AUTHORIZED';
    case AUTO_VOIDED = 'AUTO_VOIDED';
    case VOIDED = 'VOIDED';
    case AUTO_CAPTURED = 'AUTO_CAPTURED';
    case OK = 'OK';
    case FAILED = 'FAILED';
    case PARTIALLY_REFUNDED = 'PARTIALLY_REFUNDED';
    case REFUNDED = 'REFUNDED';

    /**
     * @return array<string>
     */
    public static function getValues(): array
    {
        return \array_map(static fn (self $status) => $status->value, self::cases());
    }

    /**
     * @return array<CheckoutChargeStatus>
     */
    public static function getCheckableStatuses(): array
    {
        return [
            self::PENDING,
            self::AUTHORIZED,
        ];
    }

    /**
     * @return array<string, self>
     */
    public static function getTitles(): array
    {
        $titles = [];
        foreach (self::cases() as $status) {
            $titles[$status->name] = $status;
        }

        return $titles;
    }

    public function isOk(): bool
    {
        return $this === self::OK;
    }

    public function isAuthorized(): bool
    {
        return $this === self::AUTHORIZED;
    }

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    public function isFailed(): bool
    {
        return $this === self::FAILED;
    }
}
