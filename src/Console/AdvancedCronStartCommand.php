<?php

declare(strict_types=1);

namespace App\Console;

use Cron\CronBundle\Entity\CronReport;
use Cron\CronBundle\Repository\CronReportRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Exception\ExceptionInterface;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\Console\Output\OutputInterface;

class AdvancedCronStartCommand extends Command
{
    private int $processedReportId = 0;

    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('app:cron:start')
            ->setDescription('Starts cron scheduler in blocking mode (advanced)');
    }

    /**
     * @throws ExceptionInterface
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln(sprintf('<info>%s</info>', 'Starting cron scheduler in advanced mode.'));
        $this->scheduler($output, null);

        return self::SUCCESS;
    }

    /**
     * @throws ExceptionInterface
     */
    private function scheduler(OutputInterface $output, ?string $pidFile): void
    {
        $commandInput = new ArrayInput([]);
        $commandOutput = new NullOutput();

        $console = $this->getApplication();
        $command = $console->find('cron:run');

        $this->initReports();

        while (true) {
            $now = \microtime(true);
            $intNow = (int) $now;
            $microseconds = (60 - ($intNow % 60) + $intNow - $now) * 1e6;
            \usleep((int) $microseconds);

            if ($pidFile !== null && !file_exists($pidFile)) {
                break;
            }

            $command->run($commandInput, $commandOutput);

            $this->outputReports($output);
        }
    }

    private function initReports(): void
    {
        $this->processedReportId = $this->getLastReportId();
    }

    private function outputReports(OutputInterface $output): void
    {
        $lastReportId = $this->getLastReportId();
        if ($lastReportId > $this->processedReportId) {
            $reports = $this->getReports($this->processedReportId, $lastReportId);
            foreach ($reports as $report) {
                if ($report['output']) {
                    $output->writeln($report['output']);
                }
                if ($report['error']) {
                    $output->writeln($report['error']);
                }
            }
            $this->processedReportId = $lastReportId;
        }
    }

    private function getLastReportId(): int
    {
        $qb = $this->getCronReportRepository()->createQueryBuilder('r');
        $qb->select('MAX(r.id)')
            ->setMaxResults(1);

        try {
            return (int) $qb->getQuery()->getSingleScalarResult();
        } catch (NoResultException | NonUniqueResultException) {
            return 0;
        }
    }

    /**
     * @return array<int, array{output: string, error: string}>
     */
    private function getReports(int $startId, int $lastId): array
    {
        $qb = $this->getCronReportRepository()->createQueryBuilder('r');
        $qb->select('r.output', 'r.error')
            ->where('r.id > :startId')
            ->andWhere('r.id <= :lastId')
            ->setParameter('startId', $startId)
            ->setParameter('lastId', $lastId);

        return $qb->getQuery()->getArrayResult();
    }

    private function getCronReportRepository(): CronReportRepository
    {
        $repository = $this->em->getRepository(CronReport::class);
        // @phpstan-ignore-next-line
        if (!$repository instanceof CronReportRepository) {
            throw new \RuntimeException('Invalid repository');
        }

        return $repository;
    }
}
