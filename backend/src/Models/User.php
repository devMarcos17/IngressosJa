<?php

namespace Marcos\Models;

use DateTimeImmutable;
use InvalidArgumentException;
use RuntimeException;

class User
{
    public function __construct(
        //necessary
        private string $name,
        private string $email,
        private string $password,
        private string $telephone,
        private string $status = 'active',
        private string $role = 'user',

        //optional
        private ?DateTimeImmutable $createdAt = null,
        private ?int $id = null
    ) {
        $this->validateEmail();
        $this->validateLengthPassword();
        $this->validateStatus();
        $this->validateRole();
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getId()
    {
        return $this->id;
    }

    public function validateEmail(): void
    {
        if (!filter_var(trim($this->email), FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email address.');
        }
    }

    public function validateLengthPassword(): void
    {
        if (!mb_strlen($this->password) < 8) {
            throw new InvalidArgumentException('The password cannot less than 7 characteres');
        }
    }

    public function validateStatus(): void
    {
        if (!in_array($this->status, ['active', 'inactive'], true)) {
            throw new InvalidArgumentException('The status cannot different than active or inactive');
        }
    }

    public function validateRole(): void
    {
        if (!in_array($this->role, ['user', 'admin'], true)) {
            throw new InvalidArgumentException('The role cannot different than user or admin');
        }
    }
}
