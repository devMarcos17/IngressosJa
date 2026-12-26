<?php

namespace Marcos\Repository;

use Marcos\Models\Event;
use PDO;

class EventRepository
{
    public function __construct(
        private PDO $conn
    ) {}

    public function registerEvent(Event $event): bool
    {
        $query = "INSERT INTO events (
            title,
            description,
            category,
            location,
            capacity,
            available_tickets,
            ticket_price,
            status,
            starts_at,
            end_at,
            created_at
        ) VALUES (
            :title,
            :description,
            :category,
            :location,
            :capacity,
            :available_tickets,
            :ticket_price,
            :status,
            :starts_at,
            :end_at,
            :created_at
        )";

        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':title', $event->getTitle());
        $stmt->bindValue(':description', $event->getDescription());
        $stmt->bindValue(':category', $event->getCategory());
        $stmt->bindValue(':location', $event->getLocation());
        $stmt->bindValue(':capacity', $event->getCapacity(), PDO::PARAM_INT);
        $stmt->bindValue(':available_tickets', $event->getAvailableTickets(), PDO::PARAM_INT);
        $stmt->bindValue(':ticket_price', $event->getTicketPrice(), PDO::PARAM_INT);
        $stmt->bindValue(':status', $event->getStatus());
        $stmt->bindValue(':starts_at', $event->getStartsAt()->format('Y-m-d H:i:s'));
        $stmt->bindValue(':end_at', $event->getEndAt()->format('Y-m-d H:i:s'));

        $createdAt = $event->getCreatedAt();

        $stmt->bindValue(
            ':created_at',
            $createdAt?->format('Y-m-d H:i:s')
        );

        return $stmt->execute();
    }

    public function deleteEvent(int $id): bool
    {
        $query = "DELETE FROM events WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function updateEvent(Event $event): bool
    {
        $query = "UPDATE events SET
            title = :title,
            description = :description,
            category = :category,
            location = :location,
            capacity = :capacity,
            available_tickets = :available_tickets,
            ticket_price = :ticket_price,
            status = :status,
            starts_at = :starts_at,
            end_at = :end_at
        WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':title', $event->getTitle());
        $stmt->bindValue(':description', $event->getDescription());
        $stmt->bindValue(':category', $event->getCategory());
        $stmt->bindValue(':location', $event->getLocation());
        $stmt->bindValue(':capacity', $event->getCapacity(), PDO::PARAM_INT);
        $stmt->bindValue(':available_tickets', $event->getAvailableTickets(), PDO::PARAM_INT);
        $stmt->bindValue(':ticket_price', $event->getTicketPrice(), PDO::PARAM_INT);
        $stmt->bindValue(':status', $event->getStatus());
        $stmt->bindValue(':starts_at', $event->getStartsAt()->format('Y-m-d H:i:s'));
        $stmt->bindValue(':end_at', $event->getEndAt()->format('Y-m-d H:i:s'));
        $stmt->bindValue(':id', $event->getId(), PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function listEventAll(): array
    {
        $query = "SELECT
            id,
            title,
            description,
            category,
            location,
            capacity,
            available_tickets,
            ticket_price,
            status,
            starts_at,
            end_at,
            created_at
        FROM events
        ORDER BY created_at DESC
        LIMIT 15";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): bool
    {
        $query = "SELECT title WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            return true;
        }
        return false;
    }
}
