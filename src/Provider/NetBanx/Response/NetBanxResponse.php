<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Response;

use App\Provider\Common\Response\ProviderResponse;
use App\Provider\NetBanx\Response\Resource\DetailResource;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

abstract class NetBanxResponse extends ProviderResponse
{
    #[Assert\NotBlank]
    #[Assert\PositiveOrZero]
    protected int $code = -1;

    #[Assert\NotBlank]
    protected string $confirmationNumber = '';

    #[Assert\NotBlank]
    protected string $decision = '';

    protected string $actionCode = '';

    protected string $description = '';

    /** @var array<DetailResource> */
    #[JMS\Type('array<' . DetailResource::class . '>')]
    #[JMS\XmlList(entry: 'detail', inline: true)]
    protected array $details = [];

    #[JMS\Type("DateTimeImmutable<'Y-m-d\TH:i:s.uP'>")]
    #[Assert\NotBlank]
    protected ?\DateTimeImmutable $txnTime = null;

    public function getCode(): int
    {
        return $this->code;
    }

    public function getConfirmationNumber(): string
    {
        return $this->confirmationNumber;
    }

    public function getDecision(): string
    {
        return $this->decision;
    }

    public function getActionCode(): string
    {
        return $this->actionCode;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @return array<DetailResource>
     */
    public function getDetails(): array
    {
        return $this->details;
    }

    public function getTxnTime(): ?\DateTimeImmutable
    {
        return $this->txnTime;
    }
}
