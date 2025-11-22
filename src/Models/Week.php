<?php

namespace App\Models;

class Week
{
    public int $number;
    /** @var Task[] */
    public array $tasks;
    public string $focus;

    public function __construct(int $number, array $tasks = [], string $focus = '')
    {
        $this->number = $number;
        $this->tasks = $tasks;
        $this->focus = $focus;
    }

    public static function fromArray(array $data): self
    {
        $tasks = array_map(fn($taskData) => Task::fromArray($taskData), $data['tasks'] ?? []);
        return new self(
            (int)($data['number'] ?? 1),
            $tasks,
            $data['focus'] ?? ''
        );
    }

    public function toArray(): array
    {
        return [
            'number' => $this->number,
            'tasks' => array_map(fn(Task $task) => $task->toArray(), $this->tasks),
            'focus' => $this->focus,
        ];
    }
}
