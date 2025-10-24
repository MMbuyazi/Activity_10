<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\TodoRepository;

class TodoController
{
    public function __construct(private array $container)
    {
    }

    public function index(): void
    {
        $repo = new TodoRepository($this->container['pdo']);
        $todos = $repo->all();
        $csrf = $this->container['csrf'];
        require __DIR__ . '/../../views/todos/index.php';
    }

    public function store(): void
    {
        $title = trim($_POST['title'] ?? '');
        if ($title !== '') {
            $repo = new TodoRepository($this->container['pdo']);
            $repo->create($title);
        }
        header('Location: /');
    }

    public function toggle(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $repo = new TodoRepository($this->container['pdo']);
            $repo->toggle($id);
        }
        header('Location: /');
    }

    public function delete(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $repo = new TodoRepository($this->container['pdo']);
            $repo->delete($id);
        }
        header('Location: /');
    }
}
