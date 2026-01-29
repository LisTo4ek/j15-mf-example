<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\ProviderAccount;

use App\Entity\ProviderAccount;
use App\Repository\ProviderAccount\ProviderAccountRepository;
use App\Repository\ProviderAccount\Query\ProviderAccountDoctrineMutator;
use App\Tests\DataFixtures\ProviderAccount\ProviderAccountWithAffirmProviderFixture;
use App\Tests\DataFixtures\ProviderAccount\ProviderAccountWithAffirmProviderInactiveFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use Doctrine\ORM\NonUniqueResultException;
use PHPUnit\Framework\Attributes\Test;

final class ProviderAccountRepositoryTest extends FixtureAwareTestCase
{
    private ?ProviderAccountRepository $repository = null;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var ProviderAccountRepository $repository */
        $repository = $this->em->getRepository(ProviderAccount::class);
        $this->repository = $repository;
    }

    protected function tearDown(): void
    {
        $this->repository = null;

        parent::tearDown();
    }

    #[Test]
    public function testBuildMutatorWillReturnProviderAccountDoctrineMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        self::assertInstanceOf(ProviderAccountDoctrineMutator::class, $mutator);
    }

    /**
     * @throws NonUniqueResultException
     */
    #[Test]
    public function testGetByProviderAndAccountWillReturnProviderAccount(): void
    {
        $this->addFixture(ProviderAccountWithAffirmProviderFixture::class);
        $this->addFixture(ProviderAccountWithAffirmProviderInactiveFixture::class);
        $this->executeFixtures();

        $providerAccount = $this->repository->getByProviderAndAccount(
            ProviderAccountWithAffirmProviderFixture::PROVIDER,
            ProviderAccountWithAffirmProviderFixture::ACCOUNT
        );

        self::assertInstanceOf(ProviderAccount::class, $providerAccount);
        self::assertSame(ProviderAccountWithAffirmProviderFixture::PROVIDER, $providerAccount->getProvider());
        self::assertSame(ProviderAccountWithAffirmProviderFixture::ACCOUNT, $providerAccount->getAccount());
        self::assertTrue($providerAccount->isActive());
    }

    /**
     * @throws NonUniqueResultException
     */
    #[Test]
    public function testGetByProviderAndAccountWhenNotMatchResultWillReturnNull(): void
    {
        $this->addFixture(ProviderAccountWithAffirmProviderFixture::class);
        $this->addFixture(ProviderAccountWithAffirmProviderInactiveFixture::class);
        $this->executeFixtures();

        $providerAccount = $this->repository->getByProviderAndAccount(
            ProviderAccountWithAffirmProviderInactiveFixture::PROVIDER,
            ProviderAccountWithAffirmProviderInactiveFixture::ACCOUNT
        );

        self::assertNull($providerAccount);
    }
}
