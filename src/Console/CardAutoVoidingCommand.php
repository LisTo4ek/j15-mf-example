<?php

declare(strict_types=1);

namespace App\Console;

use App\Domain\Charge\Message\AsyncVoidMessage;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(name: 'ps:card:auto_voiding', description: 'Auto voiding verification transaction.')]
final class CardAutoVoidingCommand extends AbstractCommand
{
    private const int REFUND_INTERVAL_MINUTES = 10;

    public function __construct(
        private readonly CheckoutChargeRepository $repository,
        private readonly MessageBusInterface $bus,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    /**
     * @throws \Exception
     */
    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $expiredTime = self::getExpiredTime();

        $voided = $this->voidAuthorizedCharges($expiredTime, $output);

        $this->info($output, 'Voided', [
            'expiredTime' => $expiredTime->format('Y-m-d H:i:s'),
            'voidedCount' => $voided,
        ]);

        return true;
    }

    private function voidAuthorizedCharges(\DateTimeImmutable $expiredTime, OutputInterface $output): int
    {
        $mutator = $this->repository->buildMutator();
        $mutator
            ->select('id')
            ->withTypes([CheckoutChargeType::VERIFICATION, CheckoutChargeType::CARD_VALIDATION])
            ->withStatuses([CheckoutChargeStatus::AUTHORIZED])
            ->authorizedLessThan($expiredTime);

        // TODO: refund OK status charges

        $ids = $this->repository->fetchColumn($mutator);
        foreach ($ids as $chargeId) {
            $this->info($output, 'Voiding charge', ['chargeId' => $chargeId]);
            $this->bus->dispatch(AsyncVoidMessage::create((int) $chargeId));
        }

        return \count($ids);
    }

    /**
     * @throws \Exception
     */
    private static function getExpiredTime(): \DateTimeImmutable
    {
        return (new \DateTimeImmutable())
            ->sub(new \DateInterval(\sprintf('PT%dM', self::REFUND_INTERVAL_MINUTES)));
    }
}
