<?php

declare(strict_types=1);

namespace App\Tests\Integration\Repository\ProviderRule;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;
use App\Repository\ProviderRule\ProviderRuleRepository;
use App\Repository\ProviderRule\Query\ProviderRuleDoctrineMutator;
use App\Tests\DataFixtures\ProviderRule\AffirmUsdAffirmPaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardAnyVisaStripePaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardEurAmexAmexPaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardTerminalUsdVisaAmexPaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardTokenUsdVisaAmexPaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardTokenUsdVisaAmexPaymentInactiveFixture;
use App\Tests\DataFixtures\ProviderRule\CardUsdMasterArcOfflinePaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardUsdMasterArcOnlinePaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardUsdVisaAmexPaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardUsdVisaAmexValidationFixture;
use App\Tests\DataFixtures\ProviderRule\CardUsdVisaStripeMaxAmountPaymentFixture;
use App\Tests\DataFixtures\ProviderRule\CardUsdVisaStripePaymentFixture;
use App\Tests\DataFixtures\ProviderRule\PointsUsdManualPaymentFixture;
use App\Tests\DataFixtures\ProviderRule\WireTransferEurNotRevenueManualPaymentFixture;
use App\Tests\DataFixtures\ProviderRule\WireTransferEurRevenueManualPaymentFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

class ProviderRuleRepositoryTest extends FixtureAwareTestCase
{
    private ?ProviderRuleRepository $repository = null;

    protected function setUp(): void
    {
        parent::setUp();
        /** @var ProviderRuleRepository $repository */
        $repository = $this->em->getRepository(ProviderRule::class);
        $this->repository = $repository;
    }

    protected function tearDown(): void
    {
        $this->repository = null;
        parent::tearDown();
    }

    #[Test]
    public function testBuildMutatorWillReturnProviderRuleDoctrineMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        self::assertInstanceOf(ProviderRuleDoctrineMutator::class, $mutator);
    }

    #[Test]
    public function testWithPaymentOptionMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        $this->addFixture(CardUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTerminalUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTokenUsdVisaAmexPaymentFixture::class);
        $this->addFixture(AffirmUsdAffirmPaymentFixture::class);
        $this->addFixture(PointsUsdManualPaymentFixture::class);
        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->addFixture(WireTransferEurRevenueManualPaymentFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule */
        $rule = $this->getReference(CardTerminalUsdVisaAmexPaymentFixture::REFERENCE);
        $mutator = $mutator->withPaymentOption(PaymentOption::CARD_TERMINAL);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertEquals($rule, $result[0]);
    }

    #[Test]
    public function testWithPaymentCurrencyMutator(): void
    {
        $this->addFixture(CardUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTerminalUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTokenUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardEurAmexAmexPaymentFixture::class);
        $this->addFixture(PointsUsdManualPaymentFixture::class);
        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->addFixture(CardAnyVisaStripePaymentFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule1 */
        $rule1 = $this->getReference(CardEurAmexAmexPaymentFixture::REFERENCE);
        /** @var ProviderRule $rule1 */
        $rule2 = $this->getReference(CardAnyVisaStripePaymentFixture::REFERENCE);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withPaymentCurrency(Currency::EUR, true);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule1, $result);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withPaymentCurrency(Currency::EUR);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(2, $result);
        self::assertContains($rule1, $result);
        self::assertContains($rule2, $result);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withPaymentCurrency(null);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule2, $result);
    }

    #[Test]
    public function testWithCardBrandMutator(): void
    {
        $this->addFixture(CardUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTerminalUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTokenUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardEurAmexAmexPaymentFixture::class);
        $this->addFixture(PointsUsdManualPaymentFixture::class);
        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule1 */
        $rule1 = $this->getReference(CardEurAmexAmexPaymentFixture::REFERENCE);
        /** @var ProviderRule $rule2 */
        $rule2 = $this->getReference(PointsUsdManualPaymentFixture::REFERENCE);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withCardBrand(CardBrand::AMEX, true);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule1, $result);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withCardBrand(CardBrand::AMEX);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(2, $result);
        self::assertContains($rule1, $result);
        self::assertContains($rule2, $result);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withCardBrand(null);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule2, $result);
    }

    #[Test]
    public function testWithCheckoutFlowTypeMutator(): void
    {
        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->addFixture(CardUsdMasterArcOfflinePaymentFixture::class);
        $this->addFixture(CardUsdMasterArcOnlinePaymentFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule1 */
        $rule1 = $this->getReference(CardUsdMasterArcOfflinePaymentFixture::REFERENCE);
        /** @var ProviderRule $rule2 */
        $rule2 = $this->getReference(CardUsdVisaStripePaymentFixture::REFERENCE);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withCheckoutFlowType(CheckoutFlowType::OFFLINE, true);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule1, $result);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withCheckoutFlowType(CheckoutFlowType::OFFLINE);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(2, $result);
        self::assertContains($rule1, $result);
        self::assertContains($rule2, $result);

        $mutator = $this->repository->buildMutator();
        $mutator = $mutator->withCheckoutFlowType(null);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule2, $result);
    }

    #[Test]
    public function testWithIsRevenueMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->addFixture(WireTransferEurRevenueManualPaymentFixture::class);
        $this->addFixture(WireTransferEurNotRevenueManualPaymentFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule1 */
        $rule1 = $this->getReference(CardUsdVisaStripePaymentFixture::REFERENCE);
        /** @var ProviderRule $rule2 */
        $rule2 = $this->getReference(WireTransferEurRevenueManualPaymentFixture::REFERENCE);

        $mutator = $mutator->withIsRevenue(true);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(2, $result);
        self::assertContains($rule1, $result);
        self::assertContains($rule2, $result);
    }

    #[Test]
    public function testWithAmountMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->addFixture(CardUsdVisaStripeMaxAmountPaymentFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule1 */
        $rule1 = $this->getReference(CardUsdVisaStripePaymentFixture::REFERENCE);
        /** @var ProviderRule $rule2 */
        $rule2 = $this->getReference(CardUsdVisaStripeMaxAmountPaymentFixture::REFERENCE);

        $mutator = $mutator->withAmount(CardUsdVisaStripeMaxAmountPaymentFixture::MAX_AMOUNT - 10.0);
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(2, $result);
        self::assertContains($rule1, $result);
        self::assertContains($rule2, $result);

        $mutator = $mutator->withAmount(CardUsdVisaStripeMaxAmountPaymentFixture::MAX_AMOUNT + 10.0);
        $result = $this->repository->fetch($mutator);

        self::assertCount(1, $result);
        self::assertContains($rule1, $result);
    }

    #[Test]
    public function testOnlyActiveMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->addFixture(CardTokenUsdVisaAmexPaymentInactiveFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule1 */
        $rule1 = $this->getReference(CardUsdVisaStripePaymentFixture::REFERENCE);

        $mutator = $mutator->onlyActive();
        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule1, $result);
    }

    #[Test]
    public function testWithProviderMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        $this->addFixture(CardUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTerminalUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTokenUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardEurAmexAmexPaymentFixture::class);
        $this->addFixture(PointsUsdManualPaymentFixture::class);
        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule1 */
        $rule1 = $this->getReference(CardUsdVisaStripePaymentFixture::REFERENCE);
        $mutator = $mutator->withProvider(Provider::STRIPE);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule1, $result);
    }

    #[Test]
    public function testWithChargeTypeMutator(): void
    {
        $mutator = $this->repository->buildMutator();

        $this->addFixture(CardUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardTerminalUsdVisaAmexPaymentFixture::class);
        $this->addFixture(CardUsdVisaAmexValidationFixture::class);
        $this->addFixture(CardEurAmexAmexPaymentFixture::class);
        $this->addFixture(PointsUsdManualPaymentFixture::class);
        $this->addFixture(CardUsdVisaStripePaymentFixture::class);
        $this->executeFixtures();

        /** @var ProviderRule $rule1 */
        $rule1 = $this->getReference(CardUsdVisaAmexValidationFixture::REFERENCE);
        $mutator = $mutator->withChargeType(CheckoutChargeType::CARD_VALIDATION);

        $result = $this->repository->fetch($mutator);

        self::assertContainsOnlyInstancesOf(ProviderRule::class, $result);
        self::assertCount(1, $result);
        self::assertContains($rule1, $result);
    }
}
