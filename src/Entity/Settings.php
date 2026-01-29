<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Enum\SettingsType;
use App\Repository\Settings\SettingsRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'settings')]
#[ORM\Entity(repositoryClass: SettingsRepository::class)]
class Settings
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    #[ORM\Column(
        type: 'string',
    )]
    private readonly string $name;

    #[ORM\Column(
        type: 'string',
        enumType: SettingsType::class
    )]
    private readonly SettingsType $type;

    #[Assert\NotBlank]
    #[ORM\Column(
        type: 'string'
    )]
    private string $value;

    public function __construct(string $name, SettingsType $type, string $value)
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): SettingsType
    {
        return $this->type;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }
}
