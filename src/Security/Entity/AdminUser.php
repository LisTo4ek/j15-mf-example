<?php

declare(strict_types=1);

namespace App\Security\Entity;

use App\Security\Repository\AdminUserRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\EquatableInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Table(name: 'admin_user')]
#[ORM\Entity(repositoryClass: AdminUserRepository::class)]
#[ORM\UniqueConstraint(fields: ['email'])]
#[UniqueEntity('email')]
class AdminUser implements UserInterface, PasswordAuthenticatedUserInterface, EquatableInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(
        type: Types::INTEGER,
        unique: true,
        options: ['unsigned' => true],
    )]
    private ?int $id = null;

    #[ORM\Column(
        type: Types::STRING,
        nullable: false,
    )]
    #[Assert\NotBlank]
    #[Assert\Email]
    private ?string $email = null;

    #[ORM\Column(
        type: Types::STRING,
        nullable: false,
    )]
    private ?string $password = null;

    #[ORM\Column(
        type: Types::BOOLEAN,
        options: ['default' => true],
    )]
    private bool $active = true;

    /**
     * @var array<string>
     * @see Role
     */
    #[ORM\Column(
        type: Types::SIMPLE_ARRAY,
        nullable: false,
    )]
    #[Assert\NotBlank]
    private array $roles = [
        Role::ROLE_USER,
    ];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): self
    {
        $this->active = $active;

        return $this;
    }

    /**
     * @return array<string>
     *
     * @see Role
     */
    public function getRoles(): array
    {
        return $this->roles;
    }

    /**
     * @param array<string> $roles
     *
     * @see Role
     */
    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    public function eraseCredentials(): void
    {
    }

    public function getUserIdentifier(): string
    {
        return $this->getEmail() ?? '';
    }

    public function isEqualTo(UserInterface $user): bool
    {
        return $user instanceof AdminUser
            && $this->getUserIdentifier() === $user->getUserIdentifier()
            && $this->getPassword() === $user->getPassword()
            && $this->isActive() && $user->isActive();
    }
}
