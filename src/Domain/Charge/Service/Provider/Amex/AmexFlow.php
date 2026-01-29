<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Amex;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Provider\Amex\AmexService;
use App\Provider\Amex\Command\AmexAuthenticationCommand;
use App\Provider\Amex\Dto\AmexResultDto;
use App\Provider\Amex\Enum\AmexOrderStatus;

class AmexFlow
{
    public function __construct(
        protected readonly AmexService $providerService,
        protected readonly AmexCommandBuilder $commandBuilder,
        protected readonly AmexTransactionBuilder $transactionBuilder,
        protected readonly bool $strict3DSMode,
    ) {
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function authenticate(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        array &$transactions,
    ): AmexResultDto {
        $command = $this->commandBuilder->createAuthenticationCommand($charge, $cardDetailsDto);

        $result = $this->initAuthentication($command);
        if ($this->isAuthPayerRequired($result)) {
            $result = $this->authenticatePayer($command);
        }

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::AUTHENTICATION,
            $command->amount,
            $result,
        );

        return $result;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function authorize(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        ?string $transactionReference,
        array &$transactions,
        bool $withAirlineData = false,
    ): AmexResultDto {
        $authorizationCommand = $this->commandBuilder->createAuthorizationCommand(
            $charge,
            $cardDetailsDto,
            $transactionReference,
            $withAirlineData
        );
        $resultAuthorize = $this->providerService->authorize($authorizationCommand);

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::AUTHORIZATION,
            $charge->getAmount(),
            $resultAuthorize,
        );

        if ($resultAuthorize->orderStatus->isCaptured()) {
            // Authorize can capture the amount, so we need to create a capture transaction in this case.
            $transactions[] = $this->transactionBuilder->fromResult(
                TransactionType::CAPTURE,
                $charge->getAmount(),
                $resultAuthorize,
            );
        }

        return $resultAuthorize;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function capture(
        CheckoutCharge $charge,
        string $transactionReference,
        float $amount,
        array &$transactions,
        bool $withAirlineData,
    ): AmexResultDto {
        $captureCommand = $this->commandBuilder->createCaptureCommand(
            $charge,
            $transactionReference,
            $amount,
            $withAirlineData,
        );
        $resultCapture = $this->providerService->capture($captureCommand);

        $transactions[] = $this->transactionBuilder->fromResult(
            TransactionType::CAPTURE,
            $amount,
            $resultCapture,
        );

        return $resultCapture;
    }

    /**
     * @param array<TransactionDto> $transactions
     *
     * @throws \Exception
     */
    public function void(
        CheckoutCharge $charge,
        string $transactionReference,
        array &$transactions,
    ): AmexResultDto {
        $voidCommand = $this->commandBuilder->createVoidCommand($charge, $transactionReference);
        $resultVoid = $this->providerService->void($voidCommand);

        if ($resultVoid->transactions) {
            foreach ($resultVoid->transactions as $amexTransaction) {
                $transactions[] = $this->transactionBuilder->fromAmexTransaction($amexTransaction);
            }
        } else {
            $transactions[] = $this->transactionBuilder->fromResult(
                TransactionType::VOID,
                $charge->getAmount(),
                $resultVoid,
            );
        }

        return $resultVoid;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function authenticateAndAuthorize(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        array &$transactions,
        bool $withAirlineData = false,
    ): AmexResultDto {
        $resultAuthenticate = $this->authenticate($charge, $cardDetailsDto, $transactions);
        if ($this->isAuthorizationRequired($resultAuthenticate)) {
            $resultAuthorize = $this->authorize(
                $charge,
                $cardDetailsDto,
                $resultAuthenticate->providerRefId,
                $transactions,
                $withAirlineData
            );
        }

        return $resultAuthorize ?? $resultAuthenticate;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function authorizeAndCapture(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        array &$transactions,
    ): AmexResultDto {
        $resultAuthorize = $this->authorize($charge, $cardDetailsDto, null, $transactions);
        if (!$resultAuthorize->orderStatus->isAuthorized()) {
            return $resultAuthorize;
        }

        return $this->capture($charge, $resultAuthorize->providerRefId, $charge->getAmount(), $transactions, false);
    }

    /**
     * @param array<TransactionDto> $transactions
     *
     * @throws \Exception
     */
    public function retrieve(
        CheckoutCharge $charge,
        array &$transactions,
    ): ?AmexResultDto {
        $orderId = $charge->getOrderReference();
        if (!$orderId) {
            return null;
        }

        $result = $this->providerService->retrieve($orderId);
        if (!$result) {
            return null;
        }

        foreach ($result->transactions as $amexTransaction) {
            $transactions[] = $this->transactionBuilder->fromAmexTransaction($amexTransaction);
        }

        return $result;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    public function retrieveAndAuthorize(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        array &$transactions,
        bool $withAirlineData = false,
    ): ?AmexResultDto {
        $result = $this->retrieve($charge, $transactions);
        if ($result && $this->isAuthPayerRequired($result)) {
            $refId = $this->findAuthenticationRefId($transactions, TransactionStatus::INCOMPLETE);
            if ($refId) {
                $commandAuthenticate = $this->commandBuilder->createAuthenticationCommand(
                    $charge,
                    $cardDetailsDto,
                    $refId,
                );

                $resultAuthPayer = $this->authenticatePayer($commandAuthenticate);
                if ($resultAuthPayer->orderStatus !== AmexOrderStatus::FAILED) {
                    $result = $resultAuthPayer;
                    $transactions[] = $this->transactionBuilder->fromResult(
                        TransactionType::AUTHENTICATION,
                        $commandAuthenticate->amount,
                        $result,
                    );
                }
            }
        }

        // Already tried to authorize.
        if ($charge->findTransaction(TransactionType::AUTHORIZATION)) {
            return $result;
        }

        if ($result && $this->isAuthorizationRequired($result)) {
            $refId = $this->findAuthenticationRefId($transactions, TransactionStatus::SUCCESS);
            $result = $this->authorize(
                $charge,
                $cardDetailsDto,
                $refId,
                $transactions,
                $withAirlineData
            );
        }

        return $result;
    }

    /**
     * @param array<TransactionDto> $transactions
     */
    protected function findAuthenticationRefId(array $transactions, TransactionStatus $status): ?string
    {
        foreach ($transactions as $transaction) {
            if ($transaction->type->isAuthentication() && $transaction->status === $status) {
                return $transaction->providerRefId;
            }
        }

        return null;
    }

    protected function initAuthentication(
        AmexAuthenticationCommand $command,
    ): AmexResultDto {
        $result = $this->providerService->initAuthentication($command);

        if ($result->authenticationStatus->isNotSupported()) {
            $result = $result->withFinalStatus(true);
        }

        return $result;
    }

    protected function authenticatePayer(
        AmexAuthenticationCommand $command,
    ): AmexResultDto {
        return $this->providerService->authenticatePayer($command);
    }

    protected function isAuthPayerRequired(AmexResultDto $dto): bool
    {
        return $dto->orderStatus->isAuthenticationInitiated()
            && ($dto->authenticationStatus->isAvailable() || $dto->authenticationStatus->isPending());
    }

    protected function isAuthorizationRequired(AmexResultDto $dto): bool
    {
        if ($this->strict3DSMode && !$dto->orderStatus->isAuthenticated()) {
            return false;
        }

        return $dto->orderStatus->isAuthenticated()
            || $dto->orderStatus->isAuthenticationNotNeeded()
            || ($dto->orderStatus->isAuthenticationUnsuccessful() && $dto->authenticationStatus->isNotSupported());
    }
}
