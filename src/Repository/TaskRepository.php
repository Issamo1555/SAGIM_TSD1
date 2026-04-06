<?php

namespace App\Repository;

use App\Model\Task;

class TaskRepository
{
    private string $dataFile;

    public function __construct(string $dataFile)
    {
        $this->dataFile = $dataFile;
        if (!file_exists($this->dataFile)) {
            file_put_contents($this->dataFile, json_encode([]));
        }
    }

    public function findAll(): array
    {
        $content = file_get_contents($this->dataFile);
        $items = json_decode($content, true) ?: [];

        return array_map(function (array $item) {
            return new Task((int)$item['id'], $item['title'], (bool)$item['done']);
        }, $items);
    }

    public function save(Task $task): void
    {
        $tasks = $this->findAll();
        $tasks[] = $task;
        $this->writeAll($tasks);
    }

    public function delete(int $id): void
    {
        $tasks = array_filter($this->findAll(), function (Task $task) use ($id) {
            return $task->getId() !== $id;
        });

        $this->writeAll(array_values($tasks));
    }

    private function writeAll(array $tasks): void
    {
        $items = array_map(function (Task $task) {
            return $task->toArray();
        }, $tasks);

        file_put_contents($this->dataFile, json_encode($items, JSON_PRETTY_PRINT));
    }
}
