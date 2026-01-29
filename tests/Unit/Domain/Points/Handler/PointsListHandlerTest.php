<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Points\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Points\Handler\PointsListHandler;
use App\Domain\Points\Message\PointsGetListMessage;
use App\Repository\Paginator\DoctrinePaginator;
use App\Repository\Points\PointsRepository;
use App\Repository\Points\Query\PointsDoctrineMutator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class PointsListHandlerTest extends TestCase
{
    private PointsRepository|MockObject|null $repository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = self::createMock(PointsRepository::class);
    }

    protected function tearDown(): void
    {
        $this->repository = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWillReturnHandlerResultDtoWithOkStatus(): void
    {
        $active = 1;
        $limit = 10;
        $offset = 0;
        $sortBy = 'type';
        $sortDir = 1;

        $message = $this->createMessage($active, $limit, $offset, $sortBy, $sortDir);

        $mutator = self::createMock(PointsDoctrineMutator::class);

        $mutator->expects(self::once())
            ->method('withActive')
            ->with(true)
            ->willReturn($mutator);

        $mutator->expects(self::once())
            ->method('orderBy')
            ->with($sortBy, (bool) $sortDir)
            ->willReturn($mutator);

        $this->repository->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $paginator = self::createMock(DoctrinePaginator::class);

        $this->repository->expects(self::once())
            ->method('paginate')
            ->with($mutator, $offset, $limit)
            ->willReturn($paginator);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertEquals($paginator, $result->getObject());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenHandleExceptionWillReturnHandlerResultDtoWithSystemErrorStatus(): void
    {
        $active = null;
        $limit = 10;
        $offset = 0;
        $sortBy = 'type';
        $sortDir = 1;

        $message = $this->createMessage($active, $limit, $offset, $sortBy, $sortDir);

        $mutator = self::createMock(PointsDoctrineMutator::class);

        $mutator->method('withActive')
            ->willReturn($mutator);

        $mutator->method('orderBy')
            ->willReturn($mutator);

        $this->repository->method('buildMutator')
            ->willReturn($mutator);

        $this->repository->method('paginate')
            ->willThrowException(new \Exception());

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->getResultStatus());
        self::assertNull($result->getObject());
    }

    private function createHandler(): PointsListHandler
    {
        return new PointsListHandler(
            $this->repository
        );
    }

    private function createMessage(
        ?int $active,
        int $limit,
        int $offset,
        string $sortBy,
        int $sortDir,
    ): PointsGetListMessage {
        return PointsGetListMessage::create(
            $active,
            $limit,
            $offset,
            $sortBy,
            $sortDir
        );
    }
}
