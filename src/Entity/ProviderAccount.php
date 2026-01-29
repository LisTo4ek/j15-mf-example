<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\Provider;
use App\Repository\ProviderAccount\ProviderAccountRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'provider_account')]
#[ORM\Entity(repositoryClass: ProviderAccountRepository::class)]
#[ORM\UniqueConstraint(name: 'IDX_PROVIDER_ACCOUNT', columns: ['provider', 'account'])]
#[UniqueEntity(
    fields: ['provider', 'account'],
    errorPath: 'account',
)]
class ProviderAccount implements \Stringable
{
    #[ORM\Id]
    #[ORM\Column(
        type: Types::INTEGER,
        unique: true,
        options: ['unsigned' => true]
    )]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(type: Types::STRING, nullable: false, enumType: Provider::class)]
    private Provider $provider;

    #[Assert\NotBlank]
    #[ORM\Column(
        type: Types::STRING,
        length: 255
    )]
    private string $account;

    /** @var array<string, mixed>|null */
    #[Assert\NotBlank(message: 'This value must be valid json.')]
    #[ORM\Column(
        type: 'json',
        nullable: true
    )]
    private ?array $settings = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => true])]
    private bool $active = true;

    public function __toString(): string
    {
        return $this->provider->value . '.' . $this->account;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProvider(): Provider
    {
        return $this->provider;
    }

    public function setProvider(Provider $provider): void
    {
        $this->provider = $provider;
    }

    public function getAccount(): string
    {
        return $this->account;
    }

    public function setAccount(string $account): void
    {
        $this->account = $account;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getSettings(): ?array
    {
        return $this->settings;
    }

    /**
     * @param array<string, mixed>|null $settings
     */
    public function setSettings(?array $settings): void
    {
        $this->settings = $settings;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }
}
