<?php

declare(strict_types=1);

namespace App\Domain\Service\Crypto;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Entity\Enum\CryptoProvider;

class CardCryptService
{
    public function __construct(
        private readonly CryptoProviderRegistry $cryptoProviderRegistry,
    ) {
    }

    /**
     * @throws \RuntimeException
     */
    public function encryptCardData(CardDetailsDto $dto): CardDetailsDto
    {
        $numberHash = $this->cryptoProviderRegistry->encrypt($dto->cardNumber);
        $expMonthHash = $this->cryptoProviderRegistry->encrypt($dto->cardExpMonth);
        $expYearHash = $this->cryptoProviderRegistry->encrypt($dto->cardExpYear);
        $cvvHash = $this->cryptoProviderRegistry->encrypt($dto->cardSecurityCode);

        $this->checkResult($numberHash, $expMonthHash, $expYearHash, $cvvHash);

        return CardDetailsDto::create(
            $dto->cardholderName,
            $numberHash,
            $expMonthHash,
            $expYearHash,
            $cvvHash,
            $this->cryptoProviderRegistry->getProvider(),
        );
    }

    public function encryptCvv(?string $cvv, CryptoProvider $cryptoProvider): ?string
    {
        if (!$cvv) {
            return null;
        }

        return $this->cryptoProviderRegistry->encrypt($cvv, $cryptoProvider);
    }

    /**
     * @throws \RuntimeException
     */
    public function decryptCardData(CardDetailsDto $dto): CardDetailsDto
    {
        $number = $this->cryptoProviderRegistry->decrypt($dto->cardNumber, $dto->cryptoProvider);
        $expMonth = $this->cryptoProviderRegistry->decrypt($dto->cardExpMonth, $dto->cryptoProvider);
        $expYear = $this->cryptoProviderRegistry->decrypt($dto->cardExpYear, $dto->cryptoProvider);
        $cvv = $this->cryptoProviderRegistry->decrypt($dto->cardSecurityCode, $dto->cryptoProvider);

        $this->checkResult($number, $expMonth, $expYear, $cvv);

        return CardDetailsDto::create(
            $dto->cardholderName,
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $dto->cryptoProvider,
        );
    }

    public function decryptCvv(string $cvvHash, CryptoProvider $cryptoProvider): string
    {
        return $this->cryptoProviderRegistry->decrypt($cvvHash, $cryptoProvider);
    }

    /**
     * @throws \RuntimeException
     */
    private function checkResult(?string $number, ?string $expMonth, ?string $expYear, ?string $cvv): void
    {
        $values = [$number, $expMonth, $expYear, $cvv];

        if (\count(\array_filter($values)) !== \count($values)) {
            throw new \RuntimeException('Card crypt service processing error.');
        }
    }
}
