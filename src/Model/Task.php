<?php

namespace App\Model;

class Task
{
    private int $id;
    private string $title;
    private bool $done;

    public function __construct(int $id, string $title, bool $done = false)
    {
        $this->id = $id;
        $this->title = trim($title);
        $this->done = $done;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function isDone(): bool
    {
        return $this->done;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'done' => $this->done,
        ];
    }
}
