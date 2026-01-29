<?php

declare(strict_types=1);

namespace App\Console;

use App\Domain\Service\Crypto\CryptoProviderRegistry;
use App\Entity\Enum\CryptoProvider;
use App\Entity\PaymentCard;
use App\Service\Log\CommandLogger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:crypto:migrate', description: 'Migrate all encrypted data to specified provider.')]
final class CryptoDataMigrateCommand extends AbstractCommand
{
    private const CryptoProvider PROVIDER = CryptoProvider::AWS_KMS;
    private const int LIMIT = 100;

    public function __construct(
        CommandLogger $logger,
        private readonly EntityManagerInterface $em,
        private readonly CryptoProviderRegistry $cryptoProviderRegistry,
    ) {
        parent::__construct($logger);
    }

    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        foreach (CryptoProvider::cases() as $cryptoProvider) {
            if ($cryptoProvider !== self::PROVIDER) {
                $migrated = $this->migrate($cryptoProvider);
                $this->info($output, 'Migrated', [
                    'provider' => $cryptoProvider->value,
                    'migrated' => $migrated,
                ]);
            }
        }

        return true;
    }

    private function migrate(CryptoProvider $cryptoProvider): int
    {
        $migrated = 0;
        foreach ($this->getData($cryptoProvider) as $paymentCard) {
            $this->migratePaymentCard($paymentCard);
            ++$migrated;
        }

        return $migrated;
    }

    /**
     * @return iterable<PaymentCard>
     */
    private function getData(CryptoProvider $cryptoProvider): iterable
    {
        $repo = $this->em->getRepository(PaymentCard::class);
        $qb = $repo->createQueryBuilder('pc');

        $qb->where('pc.cryptoProvider = :cryptoProvider')
            ->setParameter('cryptoProvider', $cryptoProvider);

        $qb->orderBy('pc.id', 'ASC');
        $qb->setMaxResults(self::LIMIT);

        return $qb->getQuery()->toIterable();
    }

    private function migratePaymentCard(PaymentCard $paymentCard): void
    {
        $oldProvider = $paymentCard->getCryptoProvider();

        $number = $this->cryptoProviderRegistry->decrypt($paymentCard->getNumberHash(), $oldProvider);
        $expMonth = $this->cryptoProviderRegistry->decrypt($paymentCard->getExpMonthHash(), $oldProvider);
        $expYear = $this->cryptoProviderRegistry->decrypt($paymentCard->getExpYearHash(), $oldProvider);
        $cvv = $this->cryptoProviderRegistry->decrypt($paymentCard->getCvvHash(), $oldProvider);

        $numberHash = $this->cryptoProviderRegistry->encrypt($number, self::PROVIDER);
        $expMonthHash = $this->cryptoProviderRegistry->encrypt($expMonth, self::PROVIDER);
        $expYearHash = $this->cryptoProviderRegistry->encrypt($expYear, self::PROVIDER);
        $cvvHash = $this->cryptoProviderRegistry->encrypt($cvv, self::PROVIDER);

        if (!$numberHash || !$expMonthHash || !$expYearHash || !$cvvHash) {
            throw new \RuntimeException('Failed to encrypt data for id: ' . $paymentCard->getId());
        }

        $class = PaymentCard::class;
        $sql = <<<SQL
            UPDATE {$class} ps
            SET
                ps.cryptoProvider = :newProvider,
                ps.numberHash = :numberHash,
                ps.expMonthHash = :expMonthHash,
                ps.expYearHash = :expYearHash,
                ps.tokenHash = :tokenHash
            WHERE ps.id = :id
        SQL;

        $this->em->createQuery($sql)
            ->setParameter('id', $paymentCard->getId())
            ->setParameter('newProvider', self::PROVIDER->value)
            ->setParameter('numberHash', $numberHash)
            ->setParameter('expMonthHash', $expMonthHash)
            ->setParameter('expYearHash', $expYearHash)
            ->setParameter('tokenHash', $cvvHash)
            ->execute();
    }
}
