<?php

declare(strict_types=1);

namespace App\Tests\Application\Webhook;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Repository\NextStep\NextStepCheckoutContentRepository;
use App\Repository\NextStep\NextStepCheckoutRepository;
use App\Service\NextStep\NextStepChargeContentService;
use App\Service\NextStep\NextStepChargeService;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusPendingAndCurrencyUsdFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndWithReturnUrlFixture;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class NextStepControllerTest extends FixtureAwareTestCase
{
    private ?NextStepChargeContentService $chargeContentService = null;
    private ?NextStepChargeService $nextStepChargeService = null;
    private ?NextStepCheckoutRepository $nextStepCheckoutRepository = null;
    private ?NextStepCheckoutContentRepository $nextStepCheckoutContentRepository = null;
    private ?\Redis $redis = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $container = static::getContainer();

        $this->chargeContentService = $container->get(NextStepChargeContentService::class);
        $this->nextStepChargeService = $container->get(NextStepChargeService::class);
        $this->nextStepCheckoutRepository = $container->get(NextStepCheckoutRepository::class);
        $this->nextStepCheckoutContentRepository = $container->get(NextStepCheckoutContentRepository::class);
        $this->redis = $container->get('snc_redis.default');
    }

    /**
     * @throws \RedisException
     */
    protected function tearDown(): void
    {
        $this->redis->flushAll(false);

        $this->redis = null;
        $this->chargeContentService = null;
        $this->nextStepChargeService = null;
        $this->nextStepCheckoutRepository = null;
        $this->nextStepCheckoutContentRepository = null;

        parent::tearDown();
    }

    #[Test]
    public function nextStepActionWhenContentNotExistWillReturnResponseCode404(): void
    {
        $contentId = Uuid::v4()->toRfc4122();

        $this->doRequest($contentId);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function nextStepActionWhenCheckoutContentExistAndAllChargesUsedWillReturnResponseCode302(): void
    {
        $this->addFixture(ChargeWithStatusPendingAndWithReturnUrlFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusPendingAndCurrencyUsdFixture::REFERENCE);
        $contentId = $this->nextStepCheckoutContentRepository->save($checkout->getId()->toRfc4122());
        $this->nextStepCheckoutRepository->save($checkout->getId()->toRfc4122(), $contentId);

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusPendingAndWithReturnUrlFixture::REFERENCE);

        $chargeContentId = $this->chargeContentService->save($charge->getId(), 'GET', 'some_content');
        $nextStepDto = $this->chargeContentService->find($chargeContentId);
        $this->chargeContentService->markUsed($nextStepDto);
        $this->nextStepChargeService->save($charge, $chargeContentId);

        $this->doRequest($contentId);

        self::assertResponseRedirects(
            \sprintf('%s?status=%s', $checkout->getReturnUrl(), $checkout->getStatus()->value),
            Response::HTTP_FOUND
        );
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function nextStepActionWhenCheckoutContentExistWillReturnResponseCode302(): void
    {
        $this->addFixture(ChargeWithStatusPendingAndWithReturnUrlFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusPendingAndCurrencyUsdFixture::REFERENCE);
        $contentId = $this->nextStepCheckoutContentRepository->save($checkout->getId()->toRfc4122());
        $this->nextStepCheckoutRepository->save($checkout->getId()->toRfc4122(), $contentId);

        $this->doRequest($contentId);

        self::assertResponseRedirects(
            \sprintf('%s?status=%s', $checkout->getReturnUrl(), $checkout->getStatus()->value),
            Response::HTTP_FOUND
        );
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function nextStepActionWhenCheckoutContentExistAndChargesNotUsedWillReturnResponseCode302(): void
    {
        $chargeRedirectUrl = 'https://www.business-class.xag';

        $this->addFixture(ChargeWithStatusPendingAndWithReturnUrlFixture::class);
        $this->executeFixtures();

        /** @var Checkout $checkout */
        $checkout = $this->getReference(CheckoutWithStatusPendingAndCurrencyUsdFixture::REFERENCE);
        $contentId = $this->nextStepCheckoutContentRepository->save($checkout->getId()->toRfc4122());
        $this->nextStepCheckoutRepository->save($checkout->getId()->toRfc4122(), $contentId);

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusPendingAndWithReturnUrlFixture::REFERENCE);

        $chargeContentId = $this->chargeContentService->save($charge->getId(), 'GET', $chargeRedirectUrl);
        $this->nextStepChargeService->save($charge, $chargeContentId);

        $this->doRequest($contentId);

        self::assertResponseRedirects(
            $chargeRedirectUrl,
            Response::HTTP_FOUND
        );
    }

    #[Test]
    public function nextStepActionWhenChargeContentExistAndChargesNotUsedWillReturnResponseCode302(): void
    {
        $chargeRedirectUrl = 'https://www.business-class.xbg';

        $this->addFixture(ChargeWithStatusPendingAndWithReturnUrlFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusPendingAndWithReturnUrlFixture::REFERENCE);

        $chargeContentId = $this->chargeContentService->save($charge->getId(), 'GET', $chargeRedirectUrl);
        $this->nextStepChargeService->save($charge, $chargeContentId);

        $this->doRequest($chargeContentId);

        self::assertResponseRedirects(
            $chargeRedirectUrl,
            Response::HTTP_FOUND
        );
    }

    #[Test]
    public function nextStepActionWhenChargeContentExistAndChargesUsedWillReturnResponseCode302(): void
    {
        $chargeRedirectUrl = 'https://www.business-class.xbg';

        $this->addFixture(ChargeWithStatusPendingAndWithReturnUrlFixture::class);
        $this->executeFixtures();

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusPendingAndWithReturnUrlFixture::REFERENCE);

        $chargeContentId = $this->chargeContentService->save($charge->getId(), 'GET', $chargeRedirectUrl);
        $nextStepDto = $this->chargeContentService->find($chargeContentId);
        $this->chargeContentService->markUsed($nextStepDto);
        $this->nextStepChargeService->save($charge, $chargeContentId);

        $this->doRequest($chargeContentId);

        self::assertResponseRedirects(
            \sprintf('%s?status=%s', $charge->getReturnUrl(), $charge->getStatus()->value),
            Response::HTTP_FOUND
        );
    }

    private function doRequest(string $contentId): void
    {
        $this->client->request(
            Request::METHOD_GET,
            \sprintf('/next-step/%s', $contentId)
        );
    }
}
