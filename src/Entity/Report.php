<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\ReportStatus;
use App\Entity\Enum\ReportType;
use App\Repository\Report\ReportRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: 'report')]
#[ORM\Entity(repositoryClass: ReportRepository::class)]
#[ORM\UniqueConstraint(name: 'IDX_CODE', fields: ['code'])]
#[ORM\Index(name: 'IDX_STATUS', fields: ['status'])]
class Report
{
    #[ORM\Id]
    #[ORM\Column(
        type: Types::INTEGER,
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\Column(
        type: Types::STRING,
        unique: true,
    )]
    private readonly string $code;

    #[ORM\Column(
        type: Types::STRING,
        length: 255,
        enumType: ReportType::class,
    )]
    private readonly ReportType $type;

    #[ORM\Embedded(class: ReportUser::class, columnPrefix: 'user')]
    private readonly ReportUser $user;

    /**
     * @var array<string, mixed>
     */
    #[ORM\Column(
        type: Types::JSON,
    )]
    private array $parameters;

    #[ORM\Column(
        type: Types::TEXT,
        nullable: true,
    )]
    private ?string $downloadLink = null;

    #[ORM\Column(
        type: Types::STRING,
        enumType: ReportStatus::class,
        options: ['default' => ReportStatus::SCHEDULED]
    )]
    private ReportStatus $status = ReportStatus::SCHEDULED;

    #[ORM\Column(
        type: Types::DATETIME_IMMUTABLE,
    )]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(
        type: Types::DATETIME_IMMUTABLE,
        nullable: true,
    )]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(
        type: Types::DATETIME_IMMUTABLE,
        nullable: true,
    )]
    private ?\DateTimeImmutable $processedAt = null;

    #[ORM\Column(
        type: Types::DATETIME_IMMUTABLE,
        nullable: true,
    )]
    private ?\DateTimeImmutable $linkSentAt = null;

    #[ORM\Column(
        type: Types::DATETIME_IMMUTABLE,
        nullable: true,
    )]
    private ?\DateTimeImmutable $downloadedAt = null;

    #[ORM\Column(
        type: Types::STRING,
        nullable: true,
    )]
    private ?string $description = null;

    /**
     * @param array<string, mixed> $parameters
     */
    public function __construct(
        string $code,
        ReportType $type,
        ReportUser $user,
        array $parameters,
        ?\DateTimeImmutable $createdAt = null
    ) {
        $this->code = $code;
        $this->type = $type;
        $this->user = $user;
        $this->parameters = $parameters;
        $this->createdAt = $createdAt ?? new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getType(): ReportType
    {
        return $this->type;
    }

    public function getUser(): ReportUser
    {
        return $this->user;
    }

    public function getStatus(): ReportStatus
    {
        return $this->status;
    }

    /**
     * @return array<string, mixed>
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function getDownloadLink(): ?string
    {
        return $this->downloadLink;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function getProcessedAt(): ?\DateTimeImmutable
    {
        return $this->processedAt;
    }

    public function getLinkSentAt(): ?\DateTimeImmutable
    {
        return $this->linkSentAt;
    }

    public function getDownloadedAt(): ?\DateTimeImmutable
    {
        return $this->downloadedAt;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function start(): void
    {
        $this->status = ReportStatus::IN_PROGRESS;
        $this->startedAt = new \DateTimeImmutable();
    }

    public function fail(?string $description): void
    {
        $this->status = ReportStatus::FAILURE;
        $this->description = $description;
        $this->processedAt = new \DateTimeImmutable();
    }

    public function generated(): void
    {
        $this->status = ReportStatus::GENERATED;
        $this->processedAt = new \DateTimeImmutable();
    }

    public function linkSent(string $downloadLink, ?\DateTimeImmutable $date = null): void
    {
        $this->status = ReportStatus::LINK_SENT;
        $this->downloadLink = $downloadLink;
        $this->linkSentAt = $date ?? new \DateTimeImmutable();
    }

    public function downloaded(): void
    {
        $this->status = ReportStatus::DOWNLOADED;
        $this->downloadLink = null;
        $this->downloadedAt = new \DateTimeImmutable();
    }
}
