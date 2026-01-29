<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\Admin\ApiAdminTransaction;
use App\Entity\Transaction;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class ApiAdminTransactionMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromTransaction($config);
    }

    private function fromTransaction(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(Transaction::class, ApiAdminTransaction::class)
            ->forMember(
                'amount',
                static fn (Transaction $transaction): int => ApiMoneyMapper::toApiMoney($transaction->getAmount())
            );
    }
}
