<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
readonly class ReportUser
{
    #[ORM\Column(
        type: Types::STRING,
    )]
    private string $id;

    #[ORM\Column(
        type: Types::STRING,
    )]
    private string $name;

    #[ORM\Column(
        type: Types::STRING,
    )]
    private string $email;

    public function __construct(string $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
