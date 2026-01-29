<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message\Configurator;

use App\Api\Request\ApiAdminRefundListRequest;
use App\Entity\Enum\RefundStatus;
use Symfony\Component\Uid\Uuid;

final class RefundListMessageConfigurator extends ListMessageConfigurator
{
    public function configureIds(): self
    {
        $this->mapping->forMember(
            'ids',
            static function (ApiAdminRefundListRequest $apiRequest): ?array {
                return !empty($apiRequest->getIds())
                    ? \array_map(
                        static function (string $id): Uuid|int {
                            try {
                                return Uuid::fromString($id);
                            } catch (\Throwable) {
                                return 0;
                            }
                        },
                        $apiRequest->getIds()
                    )
                    : null;
            }
        );

        return $this;
    }

    public function configureStatuses(): self
    {
        $this->mapping->forMember(
            'statuses',
            static function (ApiAdminRefundListRequest $apiRequest): ?array {
                return !empty($apiRequest->getStatuses())
                    ? \array_map(
                        static function (string $status): RefundStatus|string {
                            try {
                                return RefundStatus::from($status);
                            } catch (\Throwable) {
                                return '';
                            }
                        },
                        $apiRequest->getStatuses()
                    )
                    : null;
            }
        );

        return $this;
    }

    public function configureDateFrom(): self
    {
        $this->mapping->forMember(
            'dateFrom',
            static function (ApiAdminRefundListRequest $apiRequest): ?\DateTimeImmutable {
                return !empty($apiRequest->getDateFrom())
                    ? $apiRequest->getDateFrom()->setTime(0, 0)
                    : null;
            }
        );

        return $this;
    }

    public function configureDateTo(): self
    {
        $this->mapping->forMember(
            'dateTo',
            static function (ApiAdminRefundListRequest $apiRequest): ?\DateTimeImmutable {
                return !empty($apiRequest->getDateTo())
                    ? $apiRequest->getDateTo()->setTime(23, 59, 59, 59)
                    : null;
            }
        );

        return $this;
    }

    /**
     * @return array<string>
     */
    protected function getSortFields(): array
    {
        return ['id', 'status', 'amount', 'provider', 'created_at', 'updated_at'];
    }
}
