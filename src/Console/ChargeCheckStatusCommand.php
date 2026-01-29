<?php

declare(strict_types=1);

namespace App\Console;

use App\Domain\Charge\Message\AsyncCheckStatusMessage;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(
    name: 'ps:charge:status:check',
    description: 'Check status for all charges with status PENDING and AUTHORIZED.'
)]
final class ChargeCheckStatusCommand extends AbstractCommand
{
    private const int LIMIT = 200;

    public function __construct(
        private readonly CheckoutChargeRepository $repository,
        private readonly MessageBusInterface $bus,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    public function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $chargeId = (int) ($input->getArgument('chargeId') ?? 0);

        if ($chargeId) {
            $ids = [$chargeId];
        } else {
            $ids = [...$this->getPendingCharges(), ...$this->getAuthorizedCharges()];
        }

        foreach ($ids as $id) {
            $id = (int) $id;
            $this->info($output, 'Charge scheduled for check', ['chargeId' => $id]);
            $this->check($id);
        }

        $this->info($output, 'Processed', ['count' => \count($ids)]);

        return true;
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            'chargeId',
            InputArgument::OPTIONAL,
            'Charge id'
        );
    }

    private function check(int $chargeId): void
    {
        $this->bus->dispatch(
            AsyncCheckStatusMessage::create($chargeId, false)
        );
    }

    /**
     * @return array<int|string>
     */
    private function getPendingCharges(): array
    {
        $updatedAt = new \DateTimeImmutable('-10 minutes');

        $mutator = $this->repository->buildMutator()
            ->select('id')
            ->withStatuses([
                CheckoutChargeStatus::PENDING,
            ])
            ->exceptProvider(Provider::MANUAL)
            ->updatedLessThan($updatedAt)
            ->orderBy('id', true)
            ->offset(0)
            ->limit(self::LIMIT);

        return $this->repository->fetchColumn($mutator);
    }

    /**
     * @return array<int|string>
     */
    private function getAuthorizedCharges(): iterable
    {
        $updatedAt = new \DateTimeImmutable('-1 day');

        $mutator = $this->repository->buildMutator()
            ->select('id')
            ->withStatuses([
                CheckoutChargeStatus::AUTHORIZED,
            ])
            ->authorizedGreaterThan(new \DateTimeImmutable('-20 days'))
            ->updatedLessThan($updatedAt)
            ->orderBy('id', true)
            ->offset(0)
            ->limit(self::LIMIT);

        return $this->repository->fetchColumn($mutator);
    }
}
