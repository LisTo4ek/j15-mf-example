<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum TripStatus: string
{
    case CANCELED_ALTERNATIVE_ACCEPTED = 'canceled_alternative_accepted';
    case CANCELED_REGULAR = 'canceled_regular';
    case DATES_PASSED = 'dates_passed';
    case FINISHED = 'finished';
    case ISSUED = 'issued';
    case NEW_CONFIRMED = 'new_confirmed';
    case NEW_NOT_CONFIRMED = 'new_not_confirmed';
    case PROCESSING = 'processing';
    case REFUNDED = 'refunded';
    case REJECTED = 'rejected';

    public const array NOT_FINAL_STATUSES = [
        self::ISSUED,
        self::NEW_CONFIRMED,
        self::NEW_NOT_CONFIRMED,
        self::PROCESSING,
    ];

    public const array SUITABLE_FOR_AUTO_CAPTURE = [
        self::CANCELED_REGULAR,
        self::FINISHED,
        self::ISSUED,
        self::PROCESSING,
    ];
}
