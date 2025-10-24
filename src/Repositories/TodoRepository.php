<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

class TodoRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT id, title, completed, created_at FROM todos ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function create(string $title): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO todos (title, completed, created_at) VALUES (:title, 0, :created_at)');
        $stmt->execute([
            ':title' => $title,
            ':created_at' => date('c'),
        ]);
    }

    public function toggle(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE todos SET completed = 1 - completed WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM todos WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}
