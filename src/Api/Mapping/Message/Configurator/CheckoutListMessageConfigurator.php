<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message\Configurator;

use App\Api\Request\ApiAdminCheckoutListRequest;
use App\Entity\Enum\CheckoutStatus;

final class CheckoutListMessageConfigurator extends ListMessageConfigurator
{
    public function configureStatuses(): self
    {
        $this->mapping->forMember(
            'statuses',
            static function (ApiAdminCheckoutListRequest $apiRequest): ?array {
                return !empty($apiRequest->getStatuses())
                    ? \array_map(
                        static function (string $status): CheckoutStatus|string {
                            try {
                                return CheckoutStatus::from($status);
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
            static function (ApiAdminCheckoutListRequest $apiRequest): ?\DateTimeImmutable {
                return $apiRequest->getDateFrom()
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
            static function (ApiAdminCheckoutListRequest $apiRequest): ?\DateTimeImmutable {
                return !empty($apiRequest->getDateTo())
                    ? $apiRequest->getDateTo()->setTime(23, 59, 59, 59)
                    : null;
            }
        );

        return $this;
    }

    public function configureCreatedFrom(): self
    {
        $this->mapping->forMember(
            'createdFrom',
            static fn (ApiAdminCheckoutListRequest $apiRequest): ?\DateTimeImmutable => $apiRequest->getCreatedFrom()
        );

        return $this;
    }

    public function configureCreatedTo(): self
    {
        $this->mapping->forMember(
            'createdTo',
            static fn (ApiAdminCheckoutListRequest $apiRequest): ?\DateTimeImmutable => $apiRequest->getCreatedTo()
        );

        return $this;
    }

    protected function getSortFields(): array
    {
        return [
            'id',
            'status',
            'ref_id',
            'locale',
            'ip',
            'amount',
            'currency',
            'created_at',
            'updated_at',
            'flow_type',
        ];
    }
}
