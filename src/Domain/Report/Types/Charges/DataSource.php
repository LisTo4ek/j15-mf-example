<?php

declare(strict_types=1);

namespace App\Domain\Report\Types\Charges;

use App\Domain\Charge\Dto\FilterDto;
use App\Domain\Charge\Dto\SortingDto;
use App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder\CheckoutChargeFilterBuilder;
use App\Domain\Report\Exception\ReportLogicException;
use App\Entity\CheckoutCharge;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;
use App\Service\Export\Data\DataSourceInterface;
use App\Service\Export\Helper\Decorator;

class DataSource implements DataSourceInterface
{
    private readonly CheckoutChargeDoctrineMutator $mutator;

    public function __construct(
        private readonly CheckoutChargeRepository $repository,
        FilterDto $filter,
        SortingDto $sorting,
    ) {
        $this->mutator = CheckoutChargeFilterBuilder::buildDefaultFilter($this->repository->buildMutator(), $filter)
            ->applySortBy($sorting->sortBy, $sorting->sortDir)
            ->getResult();
    }

    public function header(): array
    {
        return [
            'ID',
            'Checkout ID',
            'Created at',
            'Processed at',
            'Provider',
            'Provider reference',
            'Merchant ID',
            'Trip ID',
            'Amount',
            'Status',
            'Payment type',
            'Payment option',
            '3DS check',
            '3DS status',
            'Decline reason',
        ];
    }

    public function footer(): array
    {
        return [];
    }

    public function batch(int $offset, int $size): iterable
    {
        return $this->repository->paginate($this->mutator, $offset, $size);
    }

    /**
     * @throws ReportLogicException
     */
    public function decorate(mixed $row): array
    {
        if (!$row instanceof CheckoutCharge) {
            throw new ReportLogicException('Row must be instance of CheckoutCharge');
        }

        return [
            $row->getId() ?? '',
            Decorator::decorate($row->getCheckout()->getId()),
            Decorator::decorate($row->getCreatedAt()),
            Decorator::decorate($row->getUpdatedAt()),
            Decorator::decorate($row->getProvider()),
            $row->getProviderRefId() ?? '',
            $row->getOrderReference() ?? '',
            $row->getCheckout()->getRefId() ?? '',
            $row->getAmount(),
            Decorator::decorate($row->getStatus()),
            Decorator::decorate($row->getType()),
            Decorator::decorate($row->getPaymentOption()),
            Decorator::decorate($row->getCheck3ds()),
            Decorator::decorate($row->getStatus3ds()),
            $row->getDeclineReason() ?? '',
        ];
    }
}
