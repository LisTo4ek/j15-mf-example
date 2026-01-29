<?php

declare(strict_types=1);

namespace App\Console;

use App\Domain\Service\Crypto\CryptoProviderRegistry;
use App\Entity\Enum\CryptoProvider;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:crypto:aws:encrypt:test', description: 'Test AWS KMS encrypt.')]
class AwsTestEncryptCommand extends AbstractCommand
{
    public function __construct(
        private readonly CryptoProviderRegistry $cryptoProviderRegistry,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            'plainText',
            InputArgument::REQUIRED,
            'Plain text to encrypt.'
        );
    }

    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $plainText = (string) $input->getArgument('plainText');
        if (!$plainText) {
            throw new \InvalidArgumentException('Plain text is required.');
        }

        $result = $this->cryptoProviderRegistry->encrypt($plainText, CryptoProvider::AWS_KMS);

        $this->info($output, 'AWS KMS encrypt', [
            'plainText' => $plainText,
            'encrypted' => $result,
        ]);

        return true;
    }
}
