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

#[AsCommand(name: 'ps:crypto:aws:decrypt:test', description: 'Test AWS KMS encrypt.')]
class AwsTestDecryptCommand extends AbstractCommand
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
            'cipherText',
            InputArgument::REQUIRED,
            'Cipher text to decrypt.'
        );
    }

    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $cipherText = (string) $input->getArgument('cipherText');
        if (!$cipherText) {
            throw new \InvalidArgumentException('Cipher text is required.');
        }

        $result = $this->cryptoProviderRegistry->decrypt($cipherText, CryptoProvider::AWS_KMS);

        $this->info($output, 'AWS KMS decrypt', [
            'cipherText' => $cipherText,
            'decrypted' => $result,
        ]);

        return true;
    }
}
