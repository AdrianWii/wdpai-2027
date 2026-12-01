<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Project;
use DateTimeImmutable;
use PDO;

final class ProjectRepository extends Repository
{
    /** @return list<Project> */
    public function findAllWithOwner(): array
    {
        $statement = $this->connection->prepare(
            'SELECT
                projects.id,
                projects.name,
                projects.description,
                projects.status,
                projects.created_at,
                users.id AS owner_id,
                users.full_name AS owner_name,
                users.email AS owner_email
            FROM projects
            INNER JOIN users ON users.id = projects.user_id
            ORDER BY projects.created_at DESC, projects.id DESC',
        );
        $statement->execute();

        // return $statement->fetchAll();
        return array_map(
            fn (array $row): Project => $this->mapProject($row),
            $statement->fetchAll(),
        );
    }

    public function insert(
        string $name,
        string $description,
        string $status,
        int $userId,
    ): int {
        $statement = $this->connection->prepare(
            'INSERT INTO projects (user_id, name, description, status)
            VALUES (:user_id, :name, :description, :status)
            RETURNING id',
        );
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->bindValue(':name', $name, PDO::PARAM_STR);
        $statement->bindValue(':description', $description, PDO::PARAM_STR);
        $statement->bindValue(':status', $status, PDO::PARAM_STR);
        $statement->execute();

        return (int) $statement->fetchColumn();
    }

    public function findByIdWithOwner(int $id): ?Project
    {
        $statement = $this->connection->prepare(
            'SELECT
                projects.id,
                projects.name,
                projects.description,
                projects.status,
                projects.created_at,
                users.id AS owner_id,
                users.full_name AS owner_name,
                users.email AS owner_email
            FROM projects
            INNER JOIN users ON users.id = projects.user_id
            WHERE projects.id = :id',
        );
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        $row = $statement->fetch();

        // return $project === false ? null : $project;
        return $row === false ? null : $this->mapProject($row);
    }

    private function mapProject(array $row): Project
    {
        return new Project(
            id: (int) $row['id'],
            name: (string) $row['name'],
            description: (string) $row['description'],
            status: (string) $row['status'],
            createdAt: new DateTimeImmutable((string) $row['created_at']),
            ownerId: (int) $row['owner_id'],
            ownerName: $row['owner_name'] !== null
                ? (string) $row['owner_name']
                : null,
            ownerEmail: (string) $row['owner_email'],
        );
    }
}
