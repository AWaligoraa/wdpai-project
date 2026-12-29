<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

final class UserRepository
{
    public function __construct(private PDO $database)
    {
    }

    /** @return list<User> */
    public function findAll(): array
    {
        $statement = $this->database->query(
            'SELECT id, name, email, password_hash, role, created_at, updated_at
             FROM users
             ORDER BY created_at DESC'
        );

        $users = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $users[] = $this->mapRowToUser($row);
        }

        return $users;
    }

    public function find(int $id): ?User
    {
        $statement = $this->database->prepare(
            'SELECT id, name, email, password_hash, role, created_at, updated_at
             FROM users
             WHERE id = :id'
        );
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->mapRowToUser($row);
    }

    public function findByEmail(string $email): ?User
    {
        $statement = $this->database->prepare(
            'SELECT id, name, email, password_hash, role, created_at, updated_at
             FROM users
             WHERE LOWER(email) = LOWER(:email)
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->mapRowToUser($row);
    }

    public function create(string $name, string $email, string $passwordHash): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO users (name, email, password_hash, role)
             VALUES (:name, :email, :password_hash, :role)
             RETURNING id'
        );
        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => User::ROLE_USER,
        ]);

        return (int) $statement->fetchColumn();
    }

    public function save(User $user): void
    {
        $id = $this->create(
            $user->getName(),
            $user->getEmail(),
            $user->getPasswordHash(),
        );

        $user->setId($id);
    }

    public function update(User $user): void
    {
        if ($user->getId() === null) {
            throw new InvalidArgumentException('Nie można zaktualizować użytkownika bez id.');
        }

        $statement = $this->database->prepare(
            'UPDATE users
             SET name = :name,
                 email = :email,
                 password_hash = :password_hash,
                 role = :role,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $user->getId(),
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password_hash' => $user->getPasswordHash(),
            'role' => $user->getRole(),
        ]);
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare(
            'DELETE FROM users WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    /** @param array<string, mixed> $row */
    private function mapRowToUser(array $row): User
    {
        return new User(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['email'],
            (string) $row['password_hash'],
            (string) ($row['role'] ?? User::ROLE_USER),
            new DateTimeImmutable((string) $row['created_at']),
            new DateTimeImmutable((string) $row['updated_at']),
        );
    }
}
