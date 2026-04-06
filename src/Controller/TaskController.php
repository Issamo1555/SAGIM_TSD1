<?php

namespace App\Controller;

use App\Model\Task;
use App\Repository\TaskRepository;
use App\View\View;

class TaskController
{
    private TaskRepository $repository;
    private View $view;

    public function __construct()
    {
        $this->repository = new TaskRepository(__DIR__ . '/../../data/tasks.json');
        $this->view = new View();
    }

    public function showTasks(): void
    {
        $tasks = $this->repository->findAll();
        $this->view->render('tasks.php', [
            'tasks' => $tasks,
        ]);
    }

    public function addTask(array $data): void
    {
        $title = trim($data['title'] ?? '');
        if ($title === '') {
            return;
        }

        $tasks = $this->repository->findAll();
        $nextId = count($tasks) > 0 ? max(array_map(fn($task) => $task->getId(), $tasks)) + 1 : 1;
        $task = new Task($nextId, $title);
        $this->repository->save($task);
    }

    public function deleteTask(array $data): void
    {
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        if ($id > 0) {
            $this->repository->delete($id);
        }
    }
}
