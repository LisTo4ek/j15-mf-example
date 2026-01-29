<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum CheckoutItemType: string
{
    case FLIGHT = 'flight';
    case INSURANCE = 'insurance';
    case FLEXIBLE_TICKET = 'flexibleTicket';
    case AGENT_FEE = 'agentFee';
    case TIPS = 'tips';
}
