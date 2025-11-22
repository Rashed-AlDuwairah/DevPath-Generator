<?php

namespace App\Services;

class TopicRepository
{
    private JSONStorage $storage;

    public function __construct()
    {
        $this->storage = new JSONStorage();
    }

    public function getTopics(string $goal, string $level): array
    {
        $allTopics = $this->storage->read('topics.json');
        
        if (isset($allTopics[$goal][$level])) {
            return $allTopics[$goal][$level];
        }

        return [];
    }

    public function getAllGoals(): array
    {
        $allTopics = $this->storage->read('topics.json');
        return array_keys($allTopics);
    }

    public function getLevelsForGoal(string $goal): array
    {
        $allTopics = $this->storage->read('topics.json');
        return isset($allTopics[$goal]) ? array_keys($allTopics[$goal]) : [];
    }
}
