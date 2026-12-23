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
}
