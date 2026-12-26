<?php

namespace Marcos\Repository;

use DateTimeImmutable;
use DateTimeZone;
use Marcos\Models\User;
use PDO;
use PDOStatement;

class UserRepository
{
    public function __construct(private PDO $conn) {}

    public function registerUser(User $user): bool
    {
        $name = $user->getName();
        $email = $user->getName();
        $password = $user->getName();
        $telephone = $user->getName();
        $status = $user->getStatus();
        $role = $user->getRole();

        $createdAt = new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo'));

        $createdAt = $createdAt->format('d-m-y H:i:s');

        $query = "INSERT INTO users (name, email, password,telephone,status, role) VALUES (
        :name, :email, :password, :telephone, :status, :role, :created_at)";

        /** @var PDOStatement $stmt */
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':password', $password);
        $stmt->bindValue(':telephone', $telephone);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':role', $role);
        $stmt->bindValue(':created_at', $createdAt);

        return $stmt->execute();
    }

    public function verifyEmailExist(string $email): bool
    {
        $query = "SELECT email FROM users WHERE email = :email";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        if($stmt->fetch(PDO::FETCH_ASSOC)){
            return true;
        }
        return false;
    }

    public function deleteUser(int $id): bool
    {
        $query = "DELETE FROM users WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }

    public function findById(int $id): bool
    {
        $query = "SELECT name, email, telephone WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':id', $id);
        $stmt->execute();

         if($stmt->fetch(PDO::FETCH_ASSOC)){
            return true;
        }
        return false;
    }

    public function updateUser(User $user): bool
    {
        $name = $user->getName();
        $email = $user->getName();
        $password = $user->getName();
        $telephone = $user->getName();
        $id = $user->getId();

        $query = "UPDATE users SET name = :name, 
        email = :email, 
        password = :password, 
        telephone = :telephone 
        WHERE id = :id";
        
        /** @var PDOStatement $stmt */
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':password', $password);
        $stmt->bindValue(':telephone', $telephone);
        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }

    public function listUserAll(): array
    {
        $query = "SELECT id, name, email, telephone, status, role, created_at FROM users LIMIT 15";
        
        /** @var PDOStatement $stmt */
        $stmt = $this->conn->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(string $search): array
    {
        $query = "SELECT name, email, telephone, status, role, created_at 
        FROM users 
        WHERE id = :id 
        OR name LIKE :name 
        OR email LIKE :email";

        /** @var PDOStatement $stmt */
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindValue(':search', $search);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filterUserByStatus(string $status): bool
    {
        $query = "SELECT id, name, email, role, created_at WHERE status = :status";

        /** @var PDOStatement $stmt */
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':status', $status);
        
        return $stmt->execute();
    }
}
