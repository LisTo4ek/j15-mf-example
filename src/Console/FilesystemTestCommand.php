<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\Filesystem\FilesystemService;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Http\HttpClientInterface;
use App\Service\Http\HttpClientOptions;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Uid\Uuid;

/**
 * @example bin/console ps:filesystem:test awsS3
 */
#[AsCommand(name: 'ps:filesystem:test', description: 'Test filesystem storage.')]
class FilesystemTestCommand extends Command
{
    private const string STORAGE_NAME = 'storage';
    private const string REPORT_FILE_PREFIX = 'reports';

    private const int URL_LIFE_TIME_SECONDS = 5;

    public function __construct(
        private readonly FilesystemService $filesystemService,
        private readonly HttpClientFactoryInterface $clientFactory,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            self::STORAGE_NAME,
            InputArgument::OPTIONAL,
            'Storage name. One of: [local,awsS3]',
            'awsS3',
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        [$storage] = $this->getArguments($input);
        $fileName = Uuid::v6()->toRfc4122();
        $filePath = \sprintf('%s/%s', self::REPORT_FILE_PREFIX, $fileName);

        try {
            $this->testFileOperations($output, $storage, $fileName, $filePath);
            $this->testUrl($output, $storage, $filePath);
        } catch (\Throwable $exception) {
            $output->writeln($exception->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    private function getArguments(InputInterface $input): array
    {
        return [
            $input->getArgument(self::STORAGE_NAME),
        ];
    }

    /**
     * @throws \Throwable
     */
    private function testFileOperations(
        OutputInterface $output,
        string $storage,
        string $fileName,
        string $filePath,
    ): void {
        $exist = $this->filesystemService->fileExists($storage, $filePath);

        if ($exist) {
            $output->writeln('File already exist.');

            return;
        }

        $this->filesystemService->write($storage, $filePath, \sprintf('file: %s', $fileName));
        $exists = $this->filesystemService->fileExists($storage, $filePath);

        $output->writeln(\sprintf('FileName: %s', $fileName));
        $output->writeln(\sprintf('Exists: %s > %s', $exists, $exists ? 'Ok' : 'Err'));

        if (!$exists) {
            throw new \RuntimeException('File has not created.');
        }
    }

    /**
     * @throws \Throwable
     */
    private function testUrl(OutputInterface $output, string $storage, string $filePath): void
    {
        $url = $this->createUrl($output, $storage, $filePath);
        $client = $this->clientFactory->create(new HttpClientOptions(), null);

        $this->checkValidUrl($output, $url, $client);
        $this->checkExpiredUrl($output, $url, $client);
    }

    /**
     * @throws \Throwable
     */
    private function createUrl(OutputInterface $output, string $storage, string $filePath): string
    {
        $url = $this->filesystemService->temporaryUrl(
            $storage,
            $filePath,
            new \DateTime(\sprintf('%s seconds', self::URL_LIFE_TIME_SECONDS)),
        );

        $output->writeln(\sprintf('Url Life Time: %s seconds', self::URL_LIFE_TIME_SECONDS));
        $output->writeln(\sprintf('Pre-signed URL: %s', $url));

        return $url;
    }

    /**
     * @throws GuzzleException
     */
    private function checkValidUrl(OutputInterface $output, string $url, HttpClientInterface $client): void
    {
        $res = $client->request('GET', $url);

        $output->writeln(
            \sprintf(
                'Url valid response code: %s > %s',
                $res->getStatusCode(),
                $res->getStatusCode() === 200 ? 'Ok' : 'Err'
            )
        );
    }

    /**
     * @throws \Throwable
     */
    private function checkExpiredUrl(OutputInterface $output, string $url, HttpClientInterface $client): void
    {
        $sleepTime = self::URL_LIFE_TIME_SECONDS + 1;

        $output->writeln(\sprintf('Sleep %s seconds', $sleepTime));

        sleep($sleepTime);

        try {
            $client->request('GET', $url);
        } catch (ClientException $e) {
            $output->writeln(
                \sprintf(
                    'Url expired response code: %s > %s',
                    $e->getResponse()->getStatusCode(),
                    $e->getResponse()->getStatusCode() === 403 ? 'Ok' : 'Err'
                )
            );
        }
    }
}
