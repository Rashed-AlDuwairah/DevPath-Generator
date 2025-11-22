<?php

namespace App\Models;

class Roadmap
{
    /** @var Week[] */
    public array $weeks;
    public string $generatedAt;

    public function __construct(array $weeks = [])
    {
        $this->weeks = $weeks;
        $this->generatedAt = date('Y-m-d H:i:s');
    }

    public static function fromArray(array $data): self
    {
        $weeks = array_map(fn($weekData) => Week::fromArray($weekData), $data['weeks'] ?? []);
        $roadmap = new self($weeks);
        $roadmap->generatedAt = $data['generatedAt'] ?? date('Y-m-d H:i:s');
        return $roadmap;
    }

    public function toArray(): array
    {
        return [
            'weeks' => array_map(fn(Week $week) => $week->toArray(), $this->weeks),
            'generatedAt' => $this->generatedAt,
        ];
    }
}
