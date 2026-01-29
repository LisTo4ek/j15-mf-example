<?php

declare(strict_types=1);

namespace App\Service\Erp\Response;

use App\Service\Erp\Response\Resource\TripInfo;
use App\Service\Provider\Response\ProviderResponseInterface;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class ErpReportTripResponse implements ProviderResponseInterface
{
    /**
     * @param array<TripInfo> $data
     */
    public function __construct(
        #[JMS\Type('array<' . TripInfo::class . '>')]
        #[Assert\Valid]
        private ?array $data = null,
    ) {
    }

    /**
     * @return array<TripInfo>
     */
    public function getData(): array
    {
        return $this->data ?? [];
    }
}
