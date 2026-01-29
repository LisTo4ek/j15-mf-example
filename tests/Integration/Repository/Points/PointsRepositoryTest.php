<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\Points;

use App\Entity\Points;
use App\Repository\Points\PointsRepository;
use App\Repository\Points\Query\PointsDoctrineMutator;
use App\Tests\DataFixtures\Points\AmexNotActivePointsFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use Doctrine\ORM\NonUniqueResultException;
use PHPUnit\Framework\Attributes\Test;

final class PointsRepositoryTest extends FixtureAwareTestCase
{
    private ?PointsRepository $repository = null;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var PointsRepository $repository */
        $repository = $this->em->getRepository(Points::class);
        $this->repository = $repository;
    }

    protected function tearDown(): void
    {
        $this->repository = null;

        parent::tearDown();
    }

    #[Test]
    public function testBuildMutatorWillReturnPointsDoctrineMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        self::assertInstanceOf(PointsDoctrineMutator::class, $mutator);
    }

    #[Test]
    public function testFetchWithTypesFilterWhenTypesIsStringWillReturnMatchedPoints(): void
    {
        $type = 'amex';

        $mutator = $this->repository->buildMutator();

        $mutator = $mutator->withTypes($type);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Points::class, $result);
        self::assertEquals($type, $result[0]->getType());
    }

    #[Test]
    public function testFetchWithTypesFilterWhenTypesIsPointsTypeWillReturnMatchedPoints(): void
    {
        $type = 'capital_one';

        $mutator = $this->repository->buildMutator();

        $mutator = $mutator->withTypes($type);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Points::class, $result);
        self::assertEquals($type, $result[0]->getType());
    }

    #[Test]
    public function testFetchWithTypesFilterWhenTypesIsArrayWillReturnMatchedPoints(): void
    {
        $type = 'capital_one';

        $mutator = $this->repository->buildMutator();

        $mutator = $mutator->withTypes([$type]);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Points::class, $result);
        self::assertEquals($type, $result[0]->getType());
    }

    #[Test]
    public function testFetchWithOnlyActiveWhenTypesWillReturnMatchedPoints(): void
    {
        $this->addFixture(AmexNotActivePointsFixture::class);
        $this->executeFixtures();

        $mutator = $this->repository->buildMutator();

        $mutator = $mutator->withActive();

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(Points::class, $result);

        foreach ($result as $points) {
            self::assertTrue($points->isActive());
        }
    }

    /**
     * @throws NonUniqueResultException
     */
    #[Test]
    public function testFetchOneWithTypesFilterWhenTypesIsStringWillReturnMatchedPoints(): void
    {
        $type = 'amex';

        $mutator = $this->repository->buildMutator();

        $mutator = $mutator->withTypes($type);

        $result = $this->repository->fetchOne($mutator);

        self::assertInstanceOf(Points::class, $result);
        self::assertEquals($type, $result->getType());
    }
}
