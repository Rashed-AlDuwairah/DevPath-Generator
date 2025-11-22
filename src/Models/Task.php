<?php

namespace App\Models;

class Task
{
    public string $title;
    public string $description;
    public bool $done;
    public int $estimatedHours;

    public function __construct(string $title, string $description = '', bool $done = false, int $estimatedHours = 1)
    {
        $this->title = $title;
        $this->description = $description;
        $this->done = $done;
        $this->estimatedHours = $estimatedHours;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['title'] ?? 'Untitled Task',
            $data['description'] ?? '',
            (bool)($data['done'] ?? false),
            (int)($data['estimatedHours'] ?? 1)
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'done' => $this->done,
            'estimatedHours' => $this->estimatedHours,
        ];
    }
}
