<?php

declare(strict_types=1);

namespace App\Console;

use App\Domain\Checkout\Message\AsyncCheckoutCancelMessage;
use App\Domain\Checkout\Service\CheckoutStatusService;
use App\Entity\Checkout;
use App\Repository\Checkout\CheckoutRepository;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

#[AsCommand(name: 'ps:checkout:auto:cancel', description: 'Auto cancel checkout without activity.')]
final class CheckoutAutoCancelCommand extends AbstractCommand
{
    private const array AUTO_CANCEL_STATUSES = CheckoutStatusService::ALLOW_TO_CANCEL_STATUSES;

    private const int LIMIT = 100;

    private \DateInterval $autoCancelInterval;

    /**
     * @throws \Exception
     */
    public function __construct(
        private readonly CheckoutRepository $repository,
        private readonly MessageBusInterface $bus,
        CommandLogger $logger,
        string $autoCancelInterval,
    ) {
        parent::__construct($logger);
        $this->autoCancelInterval = new \DateInterval($autoCancelInterval);
    }

    /**
     * @throws \Exception
     * @throws ExceptionInterface
     */
    public function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $checkoutId = $input->getArgument('checkoutId');

        if (!empty($checkoutId)) {
            $checkout = $this->getCheckoutById($checkoutId);
            if (!$checkout) {
                throw new \InvalidArgumentException('Checkout not found.');
            }

            $ids = [$checkout->getId()];
        } else {
            $ids = $this->getExpiredCheckouts();
        }

        foreach ($ids as $checkoutId) {
            $id = $checkoutId->toRfc4122();
            $this->info($output, 'Checkout cancelling', ['checkoutId' => $id]);
            $this->bus->dispatch(AsyncCheckoutCancelMessage::create($id));
        }

        $this->info($output, 'Processed', ['count' => \count($ids)]);

        return true;
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            'checkoutId',
            InputArgument::OPTIONAL,
            'Checkout id'
        );
    }

    private function getCheckoutById(string $checkoutId): ?Checkout
    {
        return $this->repository->find($checkoutId);
    }

    /**
     * @return array<Uuid>
     *
     * @throws \DateInvalidOperationException
     */
    private function getExpiredCheckouts(): array
    {
        $mutator = $this->repository->buildMutator()
            ->select('id')
            ->withStatuses(self::AUTO_CANCEL_STATUSES)
            ->updatedLessThan($this->getExpiredInterval())
            ->limit(self::LIMIT);

        return \array_map(
            static fn(string $id): Uuid => Uuid::fromBinary($id),
            $this->repository->fetchColumn($mutator)
        );
    }

    /**
     * @throws \DateInvalidOperationException
     */
    private function getExpiredInterval(): \DateTimeImmutable
    {
        return (new \DateTimeImmutable())->sub($this->autoCancelInterval);
    }
}
