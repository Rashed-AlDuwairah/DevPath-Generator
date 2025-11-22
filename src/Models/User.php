<?php

namespace App\Models;

class User
{
    public string $goal;
    public string $level;
    public int $hoursPerDay;
    public int $durationWeeks;

    public function __construct(string $goal, string $level, int $hoursPerDay, int $durationWeeks)
    {
        $this->goal = $goal;
        $this->level = $level;
        $this->hoursPerDay = $hoursPerDay;
        $this->durationWeeks = $durationWeeks;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['goal'] ?? '',
            $data['level'] ?? '',
            (int)($data['hoursPerDay'] ?? 1),
            (int)($data['durationWeeks'] ?? 4)
        );
    }

    public function toArray(): array
    {
        return [
            'goal' => $this->goal,
            'level' => $this->level,
            'hoursPerDay' => $this->hoursPerDay,
            'durationWeeks' => $this->durationWeeks,
        ];
    }
}
