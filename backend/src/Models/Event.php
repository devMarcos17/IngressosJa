<?php

namespace Marcos\Models;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

class Event
{
    public function __construct(
        //necessary
        private string $title,
        private string $description,
        private string $category,
        private string $location,
        private string $status,
        private int $capacity,
        private int $availableTickets,
        private int $ticketPrice,
        private DateTimeImmutable $startsAt,
        private DateTimeImmutable $endAt,

        //optional
        private ?int $id = null,
        private ?DateTimeImmutable $createdAt = null,
    ) {
        $this->validateLengthDescription();
        $this->validateTicketPrice();
        $this->validateCapacity();
        $this->validateStatus();
        $this->validateStartAt();
        $this->validateEventPeriod();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function getAvailableTickets(): int
    {
        return $this->availableTickets;
    }

    public function getTicketPrice(): int
    {
        return $this->ticketPrice;
    }

    public function getStartsAt(): DateTimeImmutable
    {
        return $this->startsAt;
    }

    public function getEndAt(): DateTimeImmutable
    {
        return $this->endAt;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getId()
    {
        return $this->id;
    }

    /*
    VERIRFY
    */
    public function validateLengthDescription(): void
    {
        if (mb_strlen($this->description) > 100) {
            throw new InvalidArgumentException(
                'Description cannot exceed 100 characters.'
            );
        }
    }

    public function validateTicketPrice(): void
    {
        if ($this->ticketPrice < 0) {
            throw new InvalidArgumentException('The price can not less than zero');
        }
    }

    public function validateCapacity(): void
    {
        if ($this->capacity <= 0) {
            throw new InvalidArgumentException('The capacity can not less  or equal than zero');
        }
    }

    public function validateAvailableTickets(): void
    {
        if (
            $this->availableTickets < 0 ||
            $this->availableTickets > $this->capacity
        ) {
            throw new InvalidArgumentException(
                'Available tickets must be between zero and event capacity.'
            );
        }
    }

    public function validateStatus(): void
    {
        if (!in_array($this->status, ['confirmed', 'cancelled', 'completed'], true)) {
            throw new InvalidArgumentException('Status invalidate for event');
        }
    }

    public function validateStartAt(): void
    {

        $timezone = new DateTimeZone('America/Sao_Paulo');

        $now = new DateTimeImmutable('now', $timezone);

        if ($this->startsAt < $now) {
            throw new InvalidArgumentException(
                'The event date cannot be in the past.'
            );
        }
    }

    public function validateEventPeriod(): void
    {
        if ($this->endAt <= $this->startsAt) {
            throw new InvalidArgumentException(
                'The event end date must be after its start date.'
            );
        }
    }
}
