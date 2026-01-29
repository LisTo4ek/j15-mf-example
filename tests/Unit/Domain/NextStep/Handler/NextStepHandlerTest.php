<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\NextStep\Handler;

use App\Domain\Common\Dto\ResultStatus;
use App\Domain\NextStep\Dto\NextStepResultDto;
use App\Domain\NextStep\Handler\NextStepHandler;
use App\Domain\NextStep\Message\RequestNextStepMessage;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Repository\Checkout\CheckoutRepository;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\NextStep\NextStepCheckoutContentRepository;
use App\Repository\NextStep\NextStepCheckoutRepository;
use App\Service\NextStep\Dto\NextStepDto;
use App\Service\NextStep\NextStepChargeContentService;
use App\Service\NextStep\NextStepChargeService;
use App\Tests\Helpers\ReflectionPropertyHelper;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class NextStepHandlerTest extends TestCase
{
    private NextStepChargeContentService|MockObject|null $nextStepChargeContentService = null;
    private CheckoutChargeRepository|MockObject|null $chargeRepository = null;
    private NextStepCheckoutRepository|MockObject|null $nextStepCheckoutRepository = null;
    private NextStepChargeService|MockObject|null $nextStepChargeService = null;
    private NextStepCheckoutContentRepository|MockObject|null $nextStepCheckoutContentRepository = null;
    private CheckoutRepository|MockObject|null $checkoutRepository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->nextStepChargeContentService = self::createMock(NextStepChargeContentService::class);
        $this->chargeRepository = self::createMock(CheckoutChargeRepository::class);
        $this->nextStepCheckoutRepository = self::createMock(NextStepCheckoutRepository::class);
        $this->nextStepChargeService = self::createMock(NextStepChargeService::class);
        $this->nextStepCheckoutContentRepository = self::createMock(NextStepCheckoutContentRepository::class);
        $this->checkoutRepository = self::createMock(CheckoutRepository::class);
    }

    protected function tearDown(): void
    {
        $this->nextStepChargeContentService = null;
        $this->chargeRepository = null;
        $this->nextStepCheckoutRepository = null;
        $this->nextStepChargeService = null;
        $this->nextStepCheckoutContentRepository = null;
        $this->checkoutRepository = null;

        parent::tearDown();
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function invokeWhenNextStepContentNotExistWillReturnNextStepResultDtoWithSystemError(): void
    {
        $contentId = 'test_content_id';

        $message = $this->createMessage($contentId);

        $this->nextStepChargeContentService->expects(self::once())
            ->method('find')
            ->with($contentId)
            ->willReturn(null);

        $this->nextStepCheckoutContentRepository->expects(self::once())
            ->method('find')
            ->with($contentId)
            ->willReturn(null);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(NextStepResultDto::class, $result);
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->resultStatus);
    }

    /**
     * @throws \RedisException
     */
    #[Test]
    public function invokeWhenNextStepContentIsUnusedForChargeWillReturnChargeNextStepAndMarkAsUsed(): void
    {
        $contentId = 'test_content_id';
        $method = 'GET';
        $redirectUrl = 'test_content_url';

        $message = $this->createMessage($contentId);

        $nextStepDto = $this->createNextStepDto($contentId, 35, $method, $redirectUrl, 0);

        $this->nextStepChargeContentService->expects(self::once())
            ->method('find')
            ->with($contentId)
            ->willReturn($nextStepDto);

        $this->nextStepChargeContentService->expects(self::once())
            ->method('markUsed')
            ->with($nextStepDto);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(NextStepResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->resultStatus);
        self::assertEquals($method, $result->method);
        self::assertEquals($redirectUrl, $result->redirectUrl);
    }

    /**
     * @throws \RedisException
     * @throws Exception
     */
    #[Test]
    public function invokeWhenNextStepContentIsUsedForChargeAndCheckoutContentNotExistWillReturnChargeUrl(): void
    {
        $contentId = 'test_content_id';
        $chargeId = 35;
        $method = 'POST';
        $redirectUrl = 'test_content_url';
        $chargeRedirectUrl = 'test_charge_content_url';
        $chargeStatus = CheckoutChargeStatus::PENDING;

        $message = $this->createMessage($contentId);

        $nextStepDto = $this->createNextStepDto($contentId, $chargeId, $method, $redirectUrl, 1);

        $this->nextStepChargeContentService->expects(self::once())
            ->method('find')
            ->with($contentId)
            ->willReturn($nextStepDto);

        $checkoutId = Uuid::v4();
        $checkout = $this->createCheckout($checkoutId);

        $charge = $this->createCheckoutCharge($chargeId, $checkout, $chargeRedirectUrl, $chargeStatus);

        $this->chargeRepository->expects(self::once())
            ->method('find')
            ->with($chargeId)
            ->willReturn($charge);

        $this->nextStepCheckoutRepository->expects(self::once())
            ->method('find')
            ->with($checkoutId->toRfc4122())
            ->willReturn(null);

        $this->nextStepChargeService->expects(self::once())
            ->method('clear')
            ->with($charge);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(NextStepResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->resultStatus);
        self::assertEquals('GET', $result->method);
        self::assertEquals($chargeRedirectUrl, $result->redirectUrl);
        self::assertEquals($chargeStatus->value, $result->status);
    }

    /**
     * @throws \RedisException
     * @throws Exception
     */
    #[Test]
    public function invokeChargeContentWhenCheckoutContentExistAndAllChargesIsUsedWillReturnCheckoutUrl(): void
    {
        $contentId = 'test_content_id';
        $chargeId = 35;
        $method = 'POST';
        $redirectUrl = 'test_content_url';
        $chargeRedirectUrl = 'test_charge_content_url';
        $chargeStatus = CheckoutChargeStatus::PENDING;

        $checkoutStatus = CheckoutStatus::OK;
        $checkoutReturnUrl = 'test_checkout_return_url';

        $message = $this->createMessage($contentId);

        $nextStepDto = $this->createNextStepDto($contentId, $chargeId, $method, $redirectUrl, 1);

        $this->nextStepChargeContentService->expects(self::exactly(2))
            ->method('find')
            ->with($contentId)
            ->willReturn($nextStepDto);

        $checkoutId = Uuid::v4();
        $checkout = $this->createCheckout($checkoutId, $checkoutStatus, $checkoutReturnUrl);

        $charge = $this->createCheckoutCharge($chargeId, $checkout, $chargeRedirectUrl, $chargeStatus);

        $this->chargeRepository->expects(self::once())
            ->method('find')
            ->with($chargeId)
            ->willReturn($charge);

        $this->nextStepCheckoutRepository->expects(self::once())
            ->method('find')
            ->with($checkoutId->toRfc4122())
            ->willReturn('some_id');

        $this->nextStepChargeService->expects(self::once())
            ->method('find')
            ->with($charge)
            ->willReturn($contentId);

        $this->nextStepChargeService->expects(self::once())
            ->method('clear')
            ->with($charge);

        $this->nextStepCheckoutRepository->expects(self::once())
            ->method('clear')
            ->with($checkoutId->toRfc4122());

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(NextStepResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->resultStatus);
        self::assertEquals('GET', $result->method);
        self::assertEquals($checkoutReturnUrl, $result->redirectUrl);
        self::assertEquals($checkoutStatus->value, $result->status);
    }

    /**
     * @throws \RedisException
     * @throws Exception
     */
    #[Test]
    public function invokeCheckoutContentWhenAllChargesIsUsedWillReturnCheckoutUrl(): void
    {
        $contentId = 'test_content_id';
        $checkoutContentId = 'test_checkout_content_id';
        $chargeId = 35;
        $method = 'POST';
        $redirectUrl = 'test_content_url';
        $chargeRedirectUrl = 'test_charge_content_url';
        $chargeStatus = CheckoutChargeStatus::PENDING;

        $checkoutStatus = CheckoutStatus::OK;
        $checkoutReturnUrl = 'test_checkout_return_url';

        $message = $this->createMessage($checkoutContentId);

        $nextStepDto = $this->createNextStepDto($contentId, $chargeId, $method, $redirectUrl, 1);

        $this->nextStepChargeContentService->expects(self::exactly(2))
            ->method('find')
            ->willReturnCallback(static fn (string $value): ?NextStepDto => match ($value) {
                $contentId => $nextStepDto,
                default => null,
            });

        $checkoutId = Uuid::v4();
        $checkout = $this->createCheckout($checkoutId, $checkoutStatus, $checkoutReturnUrl);

        $charge = $this->createCheckoutCharge($chargeId, $checkout, $chargeRedirectUrl, $chargeStatus);

        $this->nextStepCheckoutContentRepository->expects(self::once())
            ->method('find')
            ->with($checkoutContentId)
            ->willReturn($checkoutId->toRfc4122());

        $this->checkoutRepository->expects(self::once())
            ->method('find')
            ->with($checkoutId->toRfc4122())
            ->willReturn($checkout);

        $this->nextStepChargeService->expects(self::once())
            ->method('find')
            ->with($charge)
            ->willReturn($contentId);

        $this->nextStepChargeService->expects(self::once())
            ->method('clear')
            ->with($charge);

        $this->nextStepCheckoutRepository->expects(self::once())
            ->method('clear')
            ->with($checkoutId->toRfc4122());

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(NextStepResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->resultStatus);
        self::assertEquals('GET', $result->method);
        self::assertEquals($checkoutReturnUrl, $result->redirectUrl);
        self::assertEquals($checkoutStatus->value, $result->status);
    }

    /**
     * @throws \RedisException
     * @throws Exception
     */
    #[Test]
    public function invokeCheckoutContentWhenAllChargesNotUsedWillReturnNextStepUrl(): void
    {
        $contentId = 'test_content_id';
        $checkoutContentId = 'test_checkout_content_id';
        $chargeId = 35;
        $method = 'GET';
        $redirectUrl = 'test_content_url';
        $chargeRedirectUrl = 'test_charge_content_url';
        $chargeStatus = CheckoutChargeStatus::PENDING;

        $checkoutStatus = CheckoutStatus::OK;
        $checkoutReturnUrl = 'test_checkout_return_url';

        $message = $this->createMessage($checkoutContentId);

        $nextStepDto = $this->createNextStepDto($contentId, $chargeId, $method, $redirectUrl, 0);

        $this->nextStepChargeContentService->expects(self::exactly(2))
            ->method('find')
            ->willReturnCallback(static fn (string $value): ?NextStepDto => match ($value) {
                $contentId => $nextStepDto,
                default => null,
            });

        $checkoutId = Uuid::v4();
        $checkout = $this->createCheckout($checkoutId, $checkoutStatus, $checkoutReturnUrl);

        $charge = $this->createCheckoutCharge($chargeId, $checkout, $chargeRedirectUrl, $chargeStatus);

        $this->nextStepCheckoutContentRepository->expects(self::once())
            ->method('find')
            ->with($checkoutContentId)
            ->willReturn($checkoutId->toRfc4122());

        $this->checkoutRepository->expects(self::once())
            ->method('find')
            ->with($checkoutId->toRfc4122())
            ->willReturn($checkout);

        $this->nextStepChargeService->expects(self::once())
            ->method('find')
            ->with($charge)
            ->willReturn($contentId);

        $this->nextStepChargeContentService->expects(self::once())
            ->method('markUsed')
            ->with($nextStepDto);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(NextStepResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->resultStatus);
        self::assertEquals('GET', $result->method);
        self::assertEquals($redirectUrl, $result->redirectUrl);
        self::assertNull($result->status);
    }

    private function createHandler(): NextStepHandler
    {
        return new NextStepHandler(
            $this->nextStepChargeContentService,
            $this->chargeRepository,
            $this->nextStepCheckoutRepository,
            $this->nextStepChargeService,
            $this->nextStepCheckoutContentRepository,
            $this->checkoutRepository
        );
    }

    private function createMessage(string $contentId): RequestNextStepMessage
    {
        return RequestNextStepMessage::create($contentId);
    }

    private function createNextStepDto(
        string $requestId,
        int $chargeId,
        string $method,
        string $content,
        int $used,
    ): NextStepDto {
        return NextStepDto::create(
            $requestId,
            $chargeId,
            $method,
            $content,
            $used
        );
    }

    /**
     * @throws Exception
     */
    private function createCheckout(Uuid $id, ?CheckoutStatus $status = null, ?string $returnUrl = null): Checkout
    {
        $checkout = $this->createMock(Checkout::class);

        $checkout->method('getId')
            ->willReturn($id);

        if ($status) {
            $checkout->method('getStatus')
                ->willReturn($status);
        }

        $checkout->method('getReturnUrl')
            ->willReturn($returnUrl);

        return $checkout;
    }

    private function createCheckoutCharge(
        int $id,
        Checkout|MockObject $checkout,
        ?string $returnUrl = null,
        ?CheckoutChargeStatus $status = null,
    ): CheckoutCharge {
        $amount = 555.0;

        $checkoutPayment = new CheckoutPayment($checkout, PaymentOption::CARD, $amount);

        $charge = new CheckoutCharge(
            $checkoutPayment,
            555.0,
            Provider::STRIPE
        );

        ReflectionPropertyHelper::rflSetProperty($charge, 'id', $id);

        $charge->setReturnUrl($returnUrl);

        if ($status) {
            $charge->setStatus($status);
        }

        $checkout->method('getCharges')
            ->willReturn(new ArrayCollection([$charge]));

        return $charge;
    }
}
