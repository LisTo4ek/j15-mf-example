<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Refund\Handler\RefundListHandler;
use App\Domain\Refund\Message\RefundGetListMessage;
use App\Entity\Enum\RefundStatus;
use App\Repository\Paginator\DoctrinePaginator;
use App\Repository\Refund\Query\RefundDoctrineMutator;
use App\Repository\Refund\RefundRepository;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RefundListHandlerTest extends TestCase
{
    private RefundRepository|MockObject|null $repository = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = self::createMock(RefundRepository::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->repository = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenRepositoryThrowExceptionWillReturnStatusSystemError(): void
    {
        $limit = 10;
        $offset = 0;
        $sortBy = 'createdAt';
        $sortDir = true;

        $message = $this->createMessage($limit, $offset, $sortBy, $sortDir);

        $mutator = self::createMock(RefundDoctrineMutator::class);
        $mutator->expects(self::once())
            ->method('orderBy')
            ->with($sortBy, $sortDir)
            ->willReturn($mutator);

        $this->repository->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $exception = new \Exception();

        $this->repository->expects(self::once())
            ->method('paginate')
            ->with($mutator, $offset, $limit)
            ->willThrowException($exception);

        $this->logger->expects(self::once())
            ->method('error')
            ->with($exception);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWillApplyFilterReturnStatusOk(): void
    {
        $limit = 20;
        $offset = 5;
        $sortBy = 'updatedAt';
        $sortDir = false;
        $ids = [Uuid::v4()->toRfc4122()];
        $statuses = [RefundStatus::PENDING, RefundStatus::CREATED];
        $dateFrom = new \DateTimeImmutable();
        $dateTo = new \DateTimeImmutable();
        $customerId = 'test_customer_id';
        $externalId = 'test_external_id';

        $message = $this->createMessage(
            $limit,
            $offset,
            $sortBy,
            $sortDir,
            $ids,
            $statuses,
            $dateFrom,
            $dateTo,
            $customerId,
            $externalId
        );

        $mutator = self::createMock(RefundDoctrineMutator::class);

        $mutator->expects(self::once())
            ->method('orderBy')
            ->with($sortBy, $sortDir)
            ->willReturn($mutator);

        $mutator->expects(self::once())
            ->method('withIds')
            ->with($ids)
            ->willReturn($mutator);

        $mutator->expects(self::once())
            ->method('withStatuses')
            ->with($statuses)
            ->willReturn($mutator);

        $mutator->expects(self::once())
            ->method('createdMoreThan')
            ->with($dateFrom)
            ->willReturn($mutator);

        $mutator->expects(self::once())
            ->method('createdLessThan')
            ->with($dateTo)
            ->willReturn($mutator);

        $mutator->expects(self::once())
            ->method('withCustomerId')
            ->with($customerId)
            ->willReturn($mutator);

        $mutator->expects(self::once())
            ->method('withExternalId')
            ->with($externalId)
            ->willReturn($mutator);

        $this->repository->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $paginator = self::createMock(DoctrinePaginator::class);

        $this->repository->expects(self::once())
            ->method('paginate')
            ->with($mutator, $offset, $limit)
            ->willReturn($paginator);

        $this->logger->expects(self::never())
            ->method('error');

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertEquals($paginator, $result->getObject());
    }

    private function createHandler(): RefundListHandler
    {
        return new RefundListHandler(
            $this->repository,
            $this->logger
        );
    }

    /**
     * @param array<string>|null       $ids
     * @param array<RefundStatus>|null $statuses
     */
    private function createMessage(
        int $limit,
        int $offset,
        string $sortBy,
        bool $sortDir,
        ?array $ids = null,
        ?array $statuses = null,
        ?\DateTimeInterface $dateFrom = null,
        ?\DateTimeInterface $dateTo = null,
        ?string $customerId = null,
        ?string $externalId = null
    ): RefundGetListMessage {
        return RefundGetListMessage::create(
            $limit,
            $offset,
            $sortBy,
            $sortDir,
            $ids,
            $statuses,
            $dateFrom,
            $dateTo,
            $customerId,
            $externalId
        );
    }
}
