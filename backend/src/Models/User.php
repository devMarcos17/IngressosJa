<?php

namespace Marcos\Models;

use DateTimeImmutable;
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
    )
    {}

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
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            throw new RuntimeException('The email need be validad');

        }
    }
}