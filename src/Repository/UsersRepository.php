<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class UsersRepository extends Repository
{
    public function findAll(): array
    {
        $statement = $this->connection->prepare(
            'SELECT
                users.id,
                users.full_name,
                users.email
            FROM users
            ORDER BY users.id DESC',
        );
        $statement->execute();
        $users = $statement->fetchAll();

        return $users;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT id, username, email, password_hash, full_name
            FROM users
            WHERE LOWER(email) = LOWER(:email)
            LIMIT 1',
        );
        $statement->bindValue(':email', $email, PDO::PARAM_STR);
        $statement->execute();

        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function create(
    string $username,
    string $email,
    string $passwordHash,
    ?string $fullName,
): int {
    $statement = $this->connection->prepare(
        'INSERT INTO users (username, email, password_hash, full_name)
        VALUES (:username, :email, :password_hash, :full_name)
        RETURNING id',
    );
    $statement->bindValue(':username', $username, PDO::PARAM_STR);
    $statement->bindValue(':email', $email, PDO::PARAM_STR);
    $statement->bindValue(':password_hash', $passwordHash, PDO::PARAM_STR);
    $statement->bindValue(
        ':full_name',
        $fullName,
        $fullName === null ? PDO::PARAM_NULL : PDO::PARAM_STR,
    );
    $statement->execute();

    return (int) $statement->fetchColumn();
}
}
