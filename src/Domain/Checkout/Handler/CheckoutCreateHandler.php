<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Handler;

use App\Domain\Checkout\Builder\CheckoutBuilder;
use App\Domain\Checkout\Message\CheckoutCreateMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Customer\Builder\CustomerBuilder;
use App\Domain\Customer\Dto\CustomerDto;
use App\Domain\Customer\Processor\CustomerProcessor;
use App\Domain\IdempotencyKey\Dto\IdempotencyKeyCreateDto;
use App\Domain\IdempotencyKey\Service\IdempotencyKeyService;
use App\Entity\Checkout;
use App\Entity\Customer;
use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Repository\Customer\CustomerRepository;
use App\Service\Log\ExceptionLogger;
use Doctrine\ORM\NonUniqueResultException;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class CheckoutCreateHandler
{
    public function __construct(
        private CheckoutProcessor $checkoutProcessor,
        private CustomerRepository $customerRepository,
        private CustomerProcessor $customerProcessor,
        private CheckoutPaymentOptionsService $paymentOptionsService,
        private IdempotencyKeyService $idempotencyKeyService,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(CheckoutCreateMessage $message): HandlerResultDto
    {
        try {
            $customer = $message->customer
                ? $this->getCustomer($message->customer)
                : null;

            $checkout = CheckoutBuilder::create($message->checkout)
                ->buildCustomer($customer)
                ->buildTrip($message->trip)
                ->buildContact($message->billingContact)
                ->buildAddress($message->billingAddress)
                ->buildItems($message->items)
                ->getResult();

            $paymentOptions = $this->paymentOptionsService->determine($checkout);
            if (!$paymentOptions) {
                return HandlerResultDto::create(
                    ResultStatus::VALIDATION_ERROR,
                    $checkout,
                    'Could not find suitable payment options.'
                );
            }

            $checkout->setPaymentOptions($paymentOptions);

            $this->checkoutProcessor->create($checkout);
            $this->createIdempotencyKey($message->idempotencyKey, $checkout);

            return HandlerResultDto::ok($checkout);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }

    /**
     * @throws NonUniqueResultException
     */
    private function getCustomer(CustomerDto $customerDto): Customer
    {
        $mutator = $this->customerRepository->buildMutator()
            ->withExternalId($customerDto->externalId);

        return $this->customerRepository->fetchOne($mutator)
            ?? $this->createCustomer($customerDto);
    }

    private function createCustomer(CustomerDto $customerDto): Customer
    {
        $customer = CustomerBuilder::create($customerDto)
            ->getResult();

        $this->customerProcessor->create($customer);

        return $customer;
    }

    private function createIdempotencyKey(?Uuid $idempotencyKey, Checkout $checkout): void
    {
        if ($idempotencyKey) {
            $this->idempotencyKeyService->create(
                IdempotencyKeyCreateDto::create(
                    $idempotencyKey,
                    IdempotencyKeyEntityName::CHECKOUT,
                    $checkout->getId()->toRfc4122()
                )
            );
        }
    }
}
