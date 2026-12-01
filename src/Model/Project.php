<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Project
{
    public function __construct(
        private int $id,
        private string $name,
        private string $description,
        private string $status,
        private DateTimeImmutable $createdAt,
        private int $ownerId,
        private ?string $ownerName,
        private string $ownerEmail,
    ) {
    }

    public function id(): int
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function status(): string
    {
        return $this->status;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function ownerId(): int
    {
        return $this->ownerId;
    }

    public function ownerName(): ?string
    {
        return $this->ownerName;
    }

    public function ownerEmail(): string
    {
        return $this->ownerEmail;
    }

    public function ownerDisplayName(): string
    {
        return $this->ownerName ?: $this->ownerEmail;
    }
}